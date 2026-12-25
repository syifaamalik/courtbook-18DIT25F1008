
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

$courts = require __DIR__ . '/data/courts.php';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['removeIndex'])
) {
    $removeIndex = filter_var(
        $_POST['removeIndex'],
        FILTER_VALIDATE_INT
    );

    if (
        $removeIndex !== false &&
        isset($_SESSION['cart'][$removeIndex])
    ) {
        array_splice($_SESSION['cart'], $removeIndex, 1);
    }

    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];

$totalFee = array_sum(array_column($cart, 'fee'));

$pageTitle = 'My Booking Cart';

require_once __DIR__ . '/includes/header.php';
?>

<?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success">
        Booking added successfully.
    </div>
<?php endif; ?>

<?php if (!$cart): ?>

    <div class="alert alert-info">
        Your cart is empty.
        <a href="booking_form.php">Make a booking</a>.
    </div>

<?php else: ?>

    <h4 class="mb-3">My Booking Cart</h4>

    <?php foreach ($cart as $index => $booking): ?>

        <?php
        $courtId = $booking['courtId'];
        $court = $courts[$courtId];

        $startHour = (int) substr($booking['startTime'], 0, 2);
        $hours = (int) $booking['hours'];
        $hourlySubtotal = 0;
        ?>

        <div class="card mb-4 shadow-sm">

            <div class="card-header bg-primary text-white">
                <strong>
                    Booking <?= $index + 1 ?>:
                    <?= htmlspecialchars($booking['courtName']) ?>
                </strong>
            </div>

            <div class="card-body">

                <p>
                    <strong>Date:</strong>
                    <?= htmlspecialchars($booking['bookingDate']) ?>
                </p>

                <p>
                    <strong>Start Time:</strong>
                    <?= htmlspecialchars($booking['startTime']) ?>
                </p>

                <p>
                    <strong>Duration:</strong>
                    <?= $hours ?> hours
                </p>

                <h6 class="mt-3">Hourly Fee Breakdown</h6>

                <table class="table table-sm table-bordered">

                    <thead class="table-light">
                        <tr>
                            <th>Time</th>
                            <th>Rate Type</th>
                            <th>Fee</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php for ($hour = $startHour; $hour < $startHour + $hours; $hour++): ?>

                            <?php
                            $isPeak = $hour >= 17;
                            $rate = $isPeak
                                ? $court['peakRate']
                                : $court['normalRate'];

                            $hourlySubtotal += $rate;
                            ?>

                            <tr>
                                <td>
                                    <?= sprintf('%02d:00 - %02d:00', $hour, $hour + 1) ?>
                                </td>

                                <td>
                                    <?= $isPeak ? 'Peak Rate' : 'Normal Rate' ?>
                                </td>

                                <td>
                                    RM<?= number_format($rate, 2) ?>
                                </td>
                            </tr>

                        <?php endfor; ?>

                    </tbody>
                </table>

                <?php
                $discount = (float) ($booking['discount'] ?? 0);
                $subtotal = (float) ($booking['subtotal'] ?? $hourlySubtotal);
                $fee = (float) $booking['fee'];
                ?>

                <div class="border rounded p-3 bg-light">

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong>
                            RM<?= number_format($subtotal, 2) ?>
                        </strong>
                    </div>

                    <?php if ($discount > 0): ?>

                        <div class="d-flex justify-content-between text-success mb-2">
                            <span>Long Booking Discount (10%):</span>
                            <strong>
                                -RM<?= number_format($discount, 2) ?>
                            </strong>
                        </div>

                        <div class="alert alert-success py-2">
                            You saved RM<?= number_format($discount, 2) ?>!
                            A 10% discount has been applied for bookings of 3 hours or more.
                        </div>

                    <?php endif; ?>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <strong>Total Fee:</strong>
                        <strong class="text-primary fs-5">
                            RM<?= number_format($fee, 2) ?>
                        </strong>
                    </div>

                </div>

                <form method="post" class="mt-3">

                    <input
                        type="hidden"
                        name="removeIndex"
                        value="<?= $index ?>"
                    >

                    <button
                        class="btn btn-outline-danger btn-sm"
                        type="submit"
                    >
                        Remove Booking
                    </button>

                </form>

            </div>
        </div>

    <?php endforeach; ?>

    <div class="card bg-dark text-white mb-3">

        <div class="card-body d-flex justify-content-between">

            <strong>Grand Total:</strong>

            <strong class="fs-4">
                RM<?= number_format((float) $totalFee, 2) ?>
            </strong>

        </div>
    </div>

<?php endif; ?>

<a class="btn btn-primary mb-3" href="booking_form.php">
    Add Another Booking
</a>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

