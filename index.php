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

$courts = require __DIR__ . '/data/courts.php';

$pageTitle = 'Available Courts';

require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-3">

    <?php foreach ($courts as $court): ?>

        <div class="col-md-6 col-lg-4">

            <div class="card h-100 shadow-sm">

                <div class="card-body">

                    <h2 class="h5">
                        <?= htmlspecialchars($court['name']) ?>
                    </h2>

                    <p>
                        Type: <?= htmlspecialchars($court['type']) ?>
                    </p>

                    <p>
                        Normal rate:
                        RM<?= number_format($court['normalRate'], 2) ?>/hour
                    </p>

                    <p>
                        Peak rate:
                        RM<?= number_format($court['peakRate'], 2) ?>/hour
                    </p>

                    <?php if (!empty($_SESSION['user'])): ?>

                        <a class="btn btn-primary"
                           href="booking_form.php?court=<?= urlencode($court['id']) ?>">
                            Book this court
                        </a>

                    <?php else: ?>

                        <a class="btn btn-outline-primary" href="login.php">
                            Log in to book
                        </a>

                    <?php endif; ?>

                </div>
            </div>
        </div>

    <?php endforeach; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
