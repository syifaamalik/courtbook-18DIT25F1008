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

    <div class="table-responsive">

        <table class="table table-bordered align-middle">

            <thead class="table-light">

                <tr>
                    <th>#</th>
                    <th>Court</th>
                    <th>Date</th>
                    <th>Start</th>
                    <th>Hours</th>
                    <th>Fee</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($cart as $index => $booking): ?>

                    <tr>

                        <td><?= $index + 1 ?></td>

                        <td>
                            <?= htmlspecialchars($booking['courtName']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking['bookingDate']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($booking['startTime']) ?>
                        </td>

                        <td>
                            <?= (int) $booking['hours'] ?>
                        </td>

                        <td>
                            RM<?= number_format((float) $booking['fee'], 2) ?>
                        </td>

                        <td>

                            <form method="post">

                                <input
                                    type="hidden"
                                    name="removeIndex"
                                    value="<?= $index ?>"
                                >

                                <button
                                    class="btn btn-sm btn-outline-danger"
                                    type="submit"
                                >
                                    Remove
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

            <tfoot>

                <tr>

                    <th colspan="5" class="text-end">
                        Total fee
                    </th>

                    <th colspan="2">
                        RM<?= number_format((float) $totalFee, 2) ?>
                    </th>

                </tr>

            </tfoot>

        </table>

    </div>

<?php endif; ?>

<a class="btn btn-primary" href="booking_form.php">
    Add another booking
</a>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
