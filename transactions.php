<?php
// transactions.php
require_once 'data.php';

requireLogin();

$account_id = $_GET['id'] ?? null;
if (!$account_id) {
    die("Error: Please provide an account id via the 'id' parameter (e.g., ?id=1)");
}

$account = getAccountById($account_id);
if (!$account) {
    die("Error: Account not found with ID " . htmlspecialchars($account_id));
}

$transactions = getTransactionsByAccountId($account_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - NewBank</title>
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
                <a href="dashboard.php">Overview</a>
                <a href="logout.php" class="btn btn-outline">Sign Out</a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="breadcrumbs">
            <a href="dashboard.php">Accounts</a> &gt; 
            <a href="account.php?id=<?= $account_id ?>"><?= htmlspecialchars($account['account_number']) ?></a> &gt; 
            <span>Transactions</span>
        </div>

        <section class="historic-transactions">
            <h2>Transaction History</h2>
            <p class="subtitle">Complete statement for account ending in <?= substr($account['account_number'], -4) ?></p>

            <div class="card table-card full-history-card">
                <?php if(count($transactions) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($transactions as $tx): ?>
                        <tr>
                            <td><?= $tx['date'] ?></td>
                            <td><?= htmlspecialchars($tx['description']) ?></td>
                            <td>
                                <span class="badge badge-<?= $tx['type'] ?>"><?= ucfirst($tx['type']) ?></span>
                            </td>
                            <td class="text-right <?= $tx['type'] === 'credit' ? 'text-success' : 'text-main' ?>">
                                <strong><?= $tx['type'] === 'credit' ? '+' : '' ?><?= formatCurrency($tx['amount']) ?></strong>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p class="empty-state">No transactions recorded for this account.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
</body>
</html>
