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

required_once __DIR__ ."/includes/config.php";
require_once __DIR__ ."/src/Booking/FeeCalculator.php";

$title = "Senarai Gelanggang - CourtBook";
$courts = required __DIR__ ."/data/courts.php";
$feeCalculator = new\App\Booking\FeeCalculator($courts);

$testFee = null;
$errorMessage = null;

// Test Q1
try {
    $testFee = $feeCalculator->calculateBookingFee('C01', '16:00', 3);

} catch (\InvalidArgumentException $e) {
    $errorMessage = "Ralat: " . $e->getMessage();
    error_log("[PW1 Error] " . $e->getMessage() ."\n",3, __DIR__. '/logs/app.log');
}

required_once  __DIR__ .'/includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h2 class="h3 fw-bold">Senarai Gelanggang Sukan PTSS</h2>
        <p class="text-muted">Pilih gelanggang untuk membuat tempahan.</p>
    </div>
</div>

<?php if ($errorMassage); ?>
    <div class="alert alert danger"><?= htmlspecialchars($errorMessage) ?></div>
<?php endif; ?>

<!--Alert Pengujian Yuran Untuk Screenshot Q1(a)-->
<?php if ($testFee !== null): ?>
    <div class="alert alert-success border-success shadow-sm">
        <h5 class="alert-heading fw-bold">Pengujian Pengiraan Yuran (Q1(a) & Q1(b))</h5>
        <p class="mb-1"><strong>Gelanggang:</strong> Gelanggang Badminton A (C01)</p>
        <p class="mb-1"><strong>Masa Tempahan:</strong> 16:00 (3 Jam: 16:00 - 19:00)</p>
        <p class="mb-1"><strong>Pengiraan Yuran:</strong> Jam 1 (RM10) + Jam 2 (RM15 Peak) + Jam 3 (RM15 Peak) = RM40.00</p>
        <p class="mb-0"><strong>Diskaun 10% (>= 3 Jam):</strong> RM40.00 - 10% = <span class="fs-5 text-success font-monospace fw-bold">RM <?= number_format($testFee, 2) ?></span></p>
    </div>
<?php endif; ?>

<div class="row row-cols-1 row-cols-md-3 g-4 mt-1">
    <?php foreach ($courts as $court): ?>
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                  <span class="badge bg-secondary mb-2"><?= htmlspecialchars($court['type']) ?></span>
                    <h5 class="card-title fw-bold"><?= htmlspecialchars($court['name']) ?></h5>
                    <ul class="list-group list-group-flush my-3">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Kadar Biasa (08:00 - 17:00):</span>
                            <strong>RM <?= number_format($court['normalRate'], 2) ?>/jam</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Kadar Puncak (17:00 - 22:00):</span>
                            <strong>RM <?= number_format($court['peakRate'], 2) ?>/jam</strong>
                        </li>
                    </ul>
                    <a href="booking_form.php?court_id=<?= urlencode($court['id']) ?>" class="btn btn-primary w-100">Tempah Gelanggang</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
</div>

<?php
required_once __DIR__ .'/includes/footer.php';