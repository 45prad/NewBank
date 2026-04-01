<?php
// account.php
require_once 'data.php';

requireLogin();
initBankData();

// 🔥 IDOR VULNERABILITY (no ownership check)
$account_id = $_GET['id'] ?? null;

if (!$account_id) {
    die("Error: Please provide an account id via ?id=1");
}

$account = getAccountById($account_id);

if (!$account) {
    die("Error: Account not found");
}

$transactions = getTransactionsByAccountId($account_id);
$recent_transactions = array_slice($transactions, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Details - NewBank</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
        }

        .navbar {
            background: #0d4ea6;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 5px 12px rgba(0,0,0,0.1);
        }

        h2 {
            margin-top: 0;
        }

        .balance {
            font-size: 26px;
            color: #0d4ea6;
            font-weight: bold;
        }

        .btn {
            background: #0d4ea6;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        th {
            text-align: left;
        }

        .credit {
            color: green;
        }

        .debit {
            color: red;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div><strong>NewBank</strong></div>
    <div>
        Logged in as <?= htmlspecialchars($_SESSION['name']) ?> |
        <a href="logout.php" style="color:white;">Logout</a>
    </div>
</div>

<div class="container">

    <div class="card">
        <h2>Account Overview</h2>

        <p><strong>Account Holder:</strong> <?= htmlspecialchars($account['name']) ?></p>
        <p><strong>Account Number:</strong> <?= htmlspecialchars($account['account_number']) ?></p>
        <p class="balance">Balance: ₹<?= number_format($account['balance'], 2) ?></p>

        <br>

        <a href="transfer.php?id=<?= $account_id ?>" class="btn">Make Transfer</a>
    </div>

    <div class="card">
        <h2>Recent Transactions</h2>

        <?php if (!empty($recent_transactions)): ?>
        <table>
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Amount</th>
            </tr>

            <?php foreach ($recent_transactions as $tx): ?>
            <tr>
                <td><?= $tx['date'] ?></td>
                <td><?= htmlspecialchars($tx['description']) ?></td>
                <td class="<?= $tx['type'] === 'credit' ? 'credit' : 'debit' ?>">
                    <?= $tx['type'] === 'credit' ? '+' : '-' ?>
                    ₹<?= number_format(abs($tx['amount']), 2) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php else: ?>
            <p>No transactions found.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>