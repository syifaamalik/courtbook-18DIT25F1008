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

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle ?? 'CourtBook') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="index.php">CourtBook</a>

        <div class="d-flex gap-3">

            <?php if (!empty($_SESSION['user'])): ?>

                <a class="link-light" href="booking_form.php">Book</a>
                <a class="link-light" href="cart.php">Cart</a>
                <a class="link-light" href="logout.php">Log out</a>

            <?php else: ?>

                <a class="link-light" href="login.php">Log in</a>

            <?php endif; ?>

        </div>
    </div>
</nav>

<main class="container py-4">

    <h1 class="h3 mb-3">
        <?= htmlspecialchars($pageTitle ?? 'CourtBook') ?>
    </h1>
