<?php
// dashboard.php
require_once 'data.php';

requireLogin();

$user = $_SESSION['logged_in_user'];
$accounts = getAccountsByUserId($user['id']);

$total_balance = 0;
foreach ($accounts as $acc) {
    $total_balance += $acc['balance'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - NewBank</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray">
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <span class="logo-icon">🏦</span>
                <span>NewBank</span>
            </div>
            <div class="nav-links">
                <a href="dashboard.php" class="active">Overview</a>
                <a href="logout.php" class="btn btn-outline">Sign Out</a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <header class="dashboard-header">
            <h1>Welcome back, <?= htmlspecialchars($user['name']) ?></h1>
            <p>Your last sign in was today. Here is your account overview.</p>
        </header>

        <section class="summary-section">
            <div class="card summary-card primary-card">
                <h3>Total Available Balance</h3>
                <h2 class="hero-balance"><?= formatCurrency($total_balance) ?></h2>
                <div class="card-footer">All accounts in USD</div>
            </div>
        </section>

        <section class="accounts-section">
            <h2 class="section-title">Your Accounts</h2>
            <div class="accounts-grid">
                <?php foreach ($accounts as $acc): ?>
                    <div class="card account-card">
                        <div class="account-header">
                            <div>
                                <h3>Checking Account</h3>
                                <span class="account-number"><?= htmlspecialchars($acc['account_number']) ?></span>
                            </div>
                            <span class="badge">Active</span>
                        </div>
                        <div class="account-balance">
                            <h2><?= formatCurrency($acc['balance']) ?></h2>
                            <p>Available Balance</p>
                        </div>
                        <div class="account-actions">
                            <a href="account.php?id=<?= $acc['id'] ?>" class="btn btn-secondary">View Details</a>
                            <a href="transfer.php?id=<?= $acc['id'] ?>" class="btn btn-primary">Transfer Funds</a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if(empty($accounts)): ?>
                    <p>No accounts found.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
</body>
</html>
