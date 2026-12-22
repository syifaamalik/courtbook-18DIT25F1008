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

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

$title = 'Borang Tempahan - CourtBook';
$courts = require __DIR__ . '/data/courts.php';
$feeCalculator = new \App\Booking\FeeCalculator($courts);

$errors = [];
$successMessage = null;

// Semak kuki pilihan gelanggang (Q1d) atau parameter GET
$selectedCourt = $_GET['court_id'] ?? $_COOKIE['preferred_court'] ?? '';

// Pembolehubah untuk kekalkan nilai input borang jika berlaku ralat (Repopulate)
$formData = [
    'court_id'    => $selectedCourt,
    'booking_date' => date('Y-m-d'),
    'start_time'   => '09:00',
    'hours'        => '1',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Ambil dan bersihkan input (Sanitization)
    $formData['court_id'] = trim($_POST['court_id'] ?? '');
    $formData['booking_date'] = trim($_POST['booking_date'] ?? '');
    $formData['start_time'] = trim($_POST['start_time'] ?? '');
    $formData['hours'] = trim($_POST['hours'] ?? '');

    // 2. Validasi Gelanggang
if (empty($formData['court_id']) || !isset($courts[$formData['court_id']])) {
    $errors[] = "Sila pilih gelanggang yang sah daripada senarai.";
}

// 3. Validasi Tarikh (Tidak boleh tarikh lalu)
$today = date('Y-m-d');
if (empty($formData['booking_date'])) {
    $errors[] = "Tarikh tempahan adalah wajib.";
} elseif ($formData['booking_date'] < $today) {
    $errors[] = "Tarikh tempahan tidak boleh pada masa lalu (harus hari ini atau akan datang).";
}

// 4. Validasi Masa dan Jam Tempahan
$hoursInt = filter_var($formData['hours'], FILTER_VALIDATE_INT);
if ($hoursInt === false || $hoursInt < 1 || $hoursInt > 4) {
    $errors[] = "Bilangan jam tempahan mestilah antara 1 hingga 4 jam sahaja.";
}

if (empty($formData['start_time'])) {
    $errors[] = "Masa mula tempahan adalah wajib.";
} else {
    $timeParts = explode(':', $formData['start_time']);
    $startHour = (int) $timeParts[0]; // ambil elemen pertama [0] iaitu jam
    
    if ($startHour < 8 || ($startHour + ($hoursInt ?: 0)) > 22) {
        $errors[] = "Tempahan hanya dibenarkan antara jam 08:00 hingga 22:00.";
    }
}

// 5. Jika TIADA ralat validasi, kira yuran & simpan ke Troli / Sesi
if (empty($errors)) {
    try {
        $calculatedFee = $feeCalculator->calculateBookingFee(
            $formData['court_id'],
            $formData['start_time'],
            (int)$formData['hours']
        );

        // Simpan Kuki Preferred Court selama 30 Hari (HttpOnly, SameSite=Lax)
        setcookie('preferred_court', $formData['court_id'], [
            'expires' => time() + (30 * 24 * 60 * 60),
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        // Simpan item tempahan ke dalam Sesi Troli ($_SESSION['cart'])
        $_SESSION['cart'][] = [
            'id' => uniqid('bk_'),
            'court_id' => $formData['court_id'],
            'court_name' => $courts[$formData['court_id']]['name'],
            'court_type' => $courts[$formData['court_id']]['type'],
            'booking_date' => $formData['booking_date'],
            'start_time' => $formData['start_time'],
            'hours' => (int)$formData['hours'],
            'fee' => $calculatedFee
        ];

        header('Location: cart.php?status=added');
        exit;

    } catch (\InvalidArgumentException $e) {
        $errors[] = "Ralat Pengiraan: " . $e->getMessage();
        error_log("[PW1 Form Error] " . $e->getMessage() . "\n", 3, __DIR__ . '/logs/app.log');

    }

    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h4 class="card-title mb-0">Borang Tempahan Gelanggang</h4>
            </div>
            <div class="card-body p-4">

                <!-- Paparan Ralat Validasi (Untuk Tangkapan Skrin Q1c) -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <h6 class="alert-heading fw-bold">Ralat Validasi Borang:</h6>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="booking_form.php" method="POST" novalidate>
                    <!-- Medan 1: Pilih Gelanggang -->
                    <div class="mb-3">
                        <label for="court_id" class="form-label fw-bold">Pilih Gelanggang</label>
                        <select name="court_id" id="court_id" class="form-select">
                        <option value="">-- Pilih Gelanggang --</option>
                             <?php foreach ($courts as $court): ?>
                         <option value="<?= htmlspecialchars($court['id']) ?>"
                             <?= ($formData['court_id'] === $court['id']) ? 'selected' : '' ?>>
                             <?= htmlspecialchars($court['name']) ?> (RM <?= number_format($court['normalRate'], 2) ?>/jam)
                         </option>
                 <?php endforeach; ?>
            </select>
        </div>

        <!-- Medan 2: Tarikh Tempahan -->
        <div class="mb-3">
            <label for="booking_date" class="form-label fw-bold">Tarikh Tempahan</label>
            <input type="date" name="booking_date" id="booking_date" class="form-control"
                   value="<?= htmlspecialchars($formData['booking_date']) ?>">
            <small class="text-muted">Tarikh tidak boleh pada masa lalu.</small>
        </div>

        <!-- Medan 3: Masa Mula Tempahan -->
        <div class="mb-3">
            <label for="start_time" class="form-label fw-bold">Masa Mula</label>
            <select name="start_time" id="start_time" class="form-select">
                <?php
                 for ($hour = 8; $hour <= 21; $hour++) {
                   $timeStr = sprintf('%02d:00', $hour);
                   $selected = ($formData['start_time'] === $timeStr) ? 'selected' : '';
                   $rateLabel = ($hour >= 17 ) ? '(Kadar Kemuncak)' : '(Kadar Biasa)';
                     echo "<option value=\"{$timeStr}\" {$selected}>{$timeStr} {$rateLabel}</option>";
                 }
                 ?>
            </select>
        </div>

        <!-- Medan 4: Bilangan Jam Tempahan -->
        <div class="mb-3">
            <label for="hours" class="form-label fw-bold">Bilangan Jam (1 - 4 Jam)</label>
            <input type="number" name="hours" id="hours" class="form-control"
                   min="1" max="4" value="<?= htmlspecialchars($formData['hours']) ?>">
            <small class="text-muted">Tempahan >= 3 jam automotik dapat diskaun 10%.</small>
        </div>

        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">Tambah ke Troli Tempahan</button>
    </form>
</div>
</div>
</div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';