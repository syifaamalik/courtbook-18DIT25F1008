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

$users = require __DIR__ . '/data/users.php';

$error = '';
$now = time();

if (isset($_GET['status']) && $_GET['status'] === 'timeout') {
    $error = 'Your session expired after 10 minutes of inactivity. Please log in again.';
}

$lockedUntil = (int) ($_SESSION['loginLockedUntil'] ?? 0);
$remaining = max(0, $lockedUntil - $now);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $remaining === 0) {

    $email = filter_var(
        trim((string) ($_POST['email'] ?? '')),
        FILTER_VALIDATE_EMAIL
    );

    $password = (string) ($_POST['password'] ?? '');

    $user = $email !== false
        ? ($users[strtolower($email)] ?? null)
        : null;

    if ($user !== null && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'name' => $user['name'],
            'email' => $user['email']
        ];

        $_SESSION['lastActivity'] = time();

        unset(
            $_SESSION['loginFailures'],
            $_SESSION['loginLockedUntil']
        );

        header('Location: index.php');
        exit;
    }

    $_SESSION['loginFailures'] =
        (int) ($_SESSION['loginFailures'] ?? 0) + 1;

    $error = 'Invalid email or password.';

    if ($_SESSION['loginFailures'] >= 3) {

        $_SESSION['loginLockedUntil'] = time() + 300;

        $_SESSION['loginFailures'] = 0;

        $remaining = 300;
    }
}

if ($remaining > 0) {
    $error = 'Login is temporarily blocked. Please wait ' . $remaining . ' seconds.';
}

$pageTitle = 'Log in';

require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">

    <div class="col-md-6 col-lg-5">

        <?php if ($error !== ''): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <div class="card">

            <div class="card-body">

                <form method="post" action="login.php">

                    <div class="mb-3">

                        <label class="form-label" for="email">
                            Email
                        </label>

                        <input
                            class="form-control"
                            type="email"
                            id="email"
                            name="email"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label" for="password">
                            Password
                        </label>

                        <input
                            class="form-control"
                            type="password"
                            id="password"
                            name="password"
                            required
                        >

                    </div>

                    <button
                        class="btn btn-primary"
                        type="submit"
                        <?= $remaining > 0 ? 'disabled' : '' ?>
                    >
                        Log in
                    </button>

                </form>

            </div>
        </div>

        <p class="text-muted small mt-3">
            Test accounts are listed in README.md.
        </p>

    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
