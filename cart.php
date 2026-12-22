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

$title = 'Troli Tempahan - CourtBook';
$courts = require __DIR__ . '/data/courts.php';

// Inisialisasi troli tempahan dalam sesi jika belum wujud
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$statusMessage = null;

// 1.Pengendalian penghapusan item dari troli
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $removeId = $_GET['id'];
    foreach ($_SESSION['cart'] as $index => $item) {
        if ($item['id'] === $removeId) {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
            $statusMessage = "Item tempahan berjaya dibuang daripada troli.";
            break;
        }
    }
}

if (isset($_GET['status']) && $_GET['status'] === 'added') {
    $statusMessage = "Tempatan baharu berjaya ditambah ke dalam troli.";
}

// 2. Baca Kuki Gelanggang Pilihan (Preferred Court Cookie)
$preferredCourtId = $_COOKIE['preferred_court'] ?? null;
$preferredCourtName = ($preferredCourtId && isset($courts[$preferredCourtId]))
    ? $courts[$preferredCourtId]['name']
    : null;


// 3. Pengiraan jumlah yuran keseluruhan dalam troli
$grandTotal = 0.0;
foreach ($_SESSION['cart'] as $item) {
    $grandTotal += (float)$item['fee'];
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h2 class="h3 fw-bold">Troli Tempahan Anda</h2>
        <p class="text-muted">Senarai gelanggang yang telah dipilih sebelum pembayaran</p>
    </div>
</div>

<!-- Notifikasi Mesej Status -->
<?php if ($statusMessage): ?> 
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($statusMessage) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Paparan Maklumat Kuki (Q1d) -->
<?php if ($preferredCourtName): ?>
    <div class="alert alert-info d-flex align-items-center">
        <span class="fs-5 me-2"></span>
        <div>
            <strong>Gelanggang Kegemaran Anda (Disimpan dalam kuki 30 Hari):</strong><br>
            <span class="badge bg-primary fs-6"><?= htmlspecialchars($preferredCourtName) ?></span>
            <small class="text-muted ms-2">(Gelanggang ini akan dipilih secara automatik pada borang tempahan seterusnya)</small>
    </div>
 </div> 
<?php endif; ?>

<?php if (empty($_SESSION['cart'])): ?>
    <div class="card text-center p-5 shadow-sm border-0">
        <div class="card-body">
            <h4 class="text-muted">Troli anda masih kosong.</h4>
            <p class="mb-3">Sila buat tempahan gelanggang terlebih dahulu.</p>
            <a href="booking_form.php" class="btn btn-primary">Ke Borang Tempahan</a>
        </div>
    </div>
<?php else: ?>
    <!--Jadual Troli Tempahan (Untuk SS Q1(D))-->
    <div class="card shadow-sm border-0" >
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Gelanggang</th>
                            <th>Kategori</th>
                            <th>Tarikh</th>
                            <th>Masa Mula</th>
                            <th>Tempoh</th>
                            <th class="text-end">Yuran (RM)</th>
                            <th class="text-center">Tindakan</th>
                        </tr>
                    </thead>
                </tbody>

                    <?php foreach ($_SESSION['cart'] as $idx => $item): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($item['court_name']) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($item['court_type']) ?></span></td>
                            <td><?= htmlspecialchars($item['booking_date']) ?></td>
                            <td><?= htmlspecialchars($item['start_time']) ?></td>
                            <td><?= htmlspecialchars($item['hours']) ?> Jam</td>
                            <td class="text-end font-monospace fw-bold">RM <?= number_format($item['fee'], 2) ?></td>
                            <td class="text-center">
                                <a href="cart.php?action=remove&id=<?= urlencode($item['id']) ?>"
                                    class="btn btn-sm btn-outline-danger"
                                    onClick="return confirm('Adakah anda pasti mahu memadam tempahan ini ?');">Padam</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="6" class="text-end fw-bold fs-5">Jumlah Keseluruhan (Grand Total):</td>
                            <td class="text-end font-monospace fw-bold fs-5 text-success">RM <?= number_format($grandTotal, 2) ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div> 
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="booking_form.php" class="btn btn-outline-primary">+ Tambah Tempahan Lain</a>
        <a href="#" class="btn btn-success btn-lg px-4 fw-bold">Teruskan ke Pembayaran</a>
    </div>
<?php endif; ?>

<?php
require_once __DIR__ .'/includes/footer.php';