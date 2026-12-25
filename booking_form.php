<?php
/*
 * Full Name: [NURUL SYIFAA SYAZWANI BINTI ABD MALIK]
 * Student Reg. Number: [18DIT25F1008]
 * Class: [DIT4C]
 * Track & Group: [SOFTWARE & GROUP 2 (SW4_G2)]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

$courts = require __DIR__ . '/data/courts.php';

$calculator = new App\Booking\FeeCalculator($courts);

$errors = [];

$selectedCourt = (string) (
    $_POST['courtId']
    ?? $_GET['court']
    ?? $_COOKIE['preferred_court']
    ?? ''
);

$bookingDate = (string) ($_POST['bookingDate'] ?? date('Y-m-d'));

$startTime = (string) ($_POST['startTime'] ?? '08:00');

$hoursValue = (string) ($_POST['hours'] ?? '1');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courtId = filter_var(
        $selectedCourt,
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    $validDate = filter_var(
        $bookingDate,
        FILTER_VALIDATE_REGEXP,
        ['options' => ['regexp' => '/^\d{4}-\d{2}-\d{2}$/']]
    );

    $validHours = filter_var(
        $hoursValue,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 4]]
    );

    if (!isset($courts[$courtId])) {
        $errors[] = 'Please select a valid court.';
    }

    if (
        $validDate === false ||
        !checkdate(
            (int) substr($bookingDate, 5, 2),
            (int) substr($bookingDate, 8, 2),
            (int) substr($bookingDate, 0, 4)
        )
    ) {
        $errors[] = 'Please enter a valid booking date.';
    } elseif ($bookingDate < date('Y-m-d')) {
        $errors[] = 'The booking date cannot be in the past.';
    }

    if (!preg_match('/^(?:[01]\d|2[0-3]):00$/', $startTime)) {
        $errors[] = 'Start time must be a full hour.';
    }

    if ($validHours === false) {
        $errors[] = 'Booking duration must be from 1 to 4 hours.';
    }

    if (!$errors) {

        try {

            $fee = $calculator->calculateBookingFee(
                $courtId,
                $startTime,
                (int) $validHours
            );

            $startHour = (int) substr($startTime, 0, 2);
                $subtotal = 0.0;

                for (
                    $hour = $startHour;
                      $hour < $startHour + (int) $validHours;
                        $hour++
                    ) {
        
                    if ($hour >= 17) {
                    $subtotal += $courts[$courtId]['peakRate'];
                    } else {
        
                    $subtotal += $courts[$courtId]['normalRate'];
                 }
                }

                    $discount = (int) $validHours >= 3
                     ? round($subtotal * 0.10, 2)
                     : 0.00;

            $_SESSION['cart'] = $_SESSION['cart'] ?? [];

            $_SESSION['cart'][] = [
                'courtId' => $courtId,
                'courtName' => $courts[$courtId]['name'],
                'bookingDate' => $bookingDate,
                'startTime' => $startTime,
                'hours' => (int) $validHours,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'fee' => $fee
            ];

            setcookie('preferred_court', $courtId, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            header('Location: cart.php?added=1');
            exit;

        } catch (InvalidArgumentException $exception) {

            $errors[] = $exception->getMessage();

            error_log(
                date('[Y-m-d H:i:s] ') .
                $exception->getMessage() .
                PHP_EOL,
                3,
                __DIR__ . '/logs/app.log'
            );
        }
    }
}

$pageTitle = 'Book a Court';

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($errors): ?>

    <div class="alert alert-danger">

        <strong>Please correct the following:</strong>

        <ul class="mb-0">

            <?php foreach ($errors as $message): ?>

                <li><?= htmlspecialchars($message) ?></li>

            <?php endforeach; ?>

        </ul>
    </div>

<?php endif; ?>

<div class="row">

    <div class="col-md-7">

        <form method="post" action="booking_form.php" class="card card-body">

            <div class="mb-3">

                <label class="form-label" for="courtId">
                    Court
                </label>

                <select class="form-select" id="courtId" name="courtId" required>

                    <option value="">Choose a court</option>

                    <?php foreach ($courts as $court): ?>

                        <option
                            value="<?= htmlspecialchars($court['id']) ?>"
                            <?= $selectedCourt === $court['id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($court['name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label" for="bookingDate">
                    Date
                </label>

                <input
                    class="form-control"
                    type="date"
                    id="bookingDate"
                    name="bookingDate"
                    min="<?= date('Y-m-d') ?>"
                    value="<?= htmlspecialchars($bookingDate) ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label" for="startTime">
                    Start time
                </label>

                <select class="form-select" id="startTime" name="startTime" required>

                    <?php for ($hour = 8; $hour <= 21; $hour++): ?>

                        <?php $time = sprintf('%02d:00', $hour); ?>

                        <option
                            value="<?= $time ?>"
                            <?= $startTime === $time ? 'selected' : '' ?>
                        >
                            <?= $time ?>
                        </option>

                    <?php endfor; ?>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label" for="hours">
                    Number of hours
                </label>

                <select class="form-select" id="hours" name="hours" required>

                    <?php for ($count = 1; $count <= 4; $count++): ?>

                        <option
                            value="<?= $count ?>"
                            <?= $hoursValue === (string) $count ? 'selected' : '' ?>
                        >
                            <?= $count ?>
                        </option>

                    <?php endfor; ?>

                </select>

            </div>

            <p class="text-muted small">
                Bookings must start from 08:00 and finish by 22:00.
                Peak rate applies from 17:00.
            </p>

            <button class="btn btn-primary" type="submit">
                Add booking to cart
            </button>

        </form>

    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
