<?php
// transfer.php
require_once 'data.php';

requireLogin();

$account_id = $_GET['id'] ?? null;
if (!$account_id) {
    die("Error: Please provide a source account id via the 'id' parameter (e.g., ?id=1)");
}

$source_account = getAccountById($account_id);
if (!$source_account) {
    die("Error: Source account not found with ID " . htmlspecialchars($account_id));
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $destination_number = trim($_POST['destination'] ?? '');
    
    // Process float cleanly
    $amount_str = str_replace(',', '', $_POST['amount'] ?? '0');
    $amount = (float)$amount_str;

    $result = executeTransfer($account_id, $destination_number, $amount);
    
    if ($result === true) {
        $message = "Your transfer of \$" . number_format($amount, 2) . " has been completed successfully.";
        $message_type = "success";
        
        // Refresh account details to reflect new balance
        $source_account = getAccountById($account_id);
    } else {
        $message = "Transfer failed: " . $result;
        $message_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internal Transfer - NewBank</title>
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
            <a href="account.php?id=<?= $account_id ?>"><?= htmlspecialchars($source_account['account_number']) ?></a> &gt; 
            <span>Transfer Funds</span>
        </div>

        <section class="transfer-section">
            <div class="transfer-grid">
                
                <div class="transfer-form-area">
                    <h2>Transfer Funds</h2>
                    <p class="subtitle">Instantly transfer money to other NewBank customers.</p>
                    
                    <div class="card form-card">
                        <?php if ($message): ?>
                            <div class="alert alert-<?= $message_type ?>">
                                <?= htmlspecialchars($message) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="transfer.php?id=<?= $account_id ?>">
                            <div class="form-group flex-group">
                                <label>From Account:</label>
                                <div class="read-only-field">
                                    <strong><?= htmlspecialchars($source_account['name']) ?></strong><br>
                                    <span class="text-muted"><?= htmlspecialchars($source_account['account_number']) ?></span><br>
                                    <span class="text-primary mt-1 inline-block">Available: <?= formatCurrency($source_account['balance']) ?></span>
                                </div>
                            </div>
                            
                            <hr class="divider">

                            <div class="form-group">
                                <label for="destination">Recipient Account Number <span class="required">*</span></label>
                                <input type="text" id="destination" name="destination" placeholder="e.g. NB-20098734" required>
                                <small class="help-text">Must be a valid NewBank account number.</small>
                            </div>

                            <div class="form-group">
                                <label for="amount">Transfer Amount (USD) <span class="required">*</span></label>
                                <div class="input-with-icon">
                                    <span class="currency-symbol">$</span>
                                    <input type="number" step="0.01" min="0.01" id="amount" name="amount" placeholder="0.00" required>
                                </div>
                            </div>

                            <div class="form-actions mt-3">
                                <a href="account.php?id=<?= $account_id ?>" class="btn btn-outline">Cancel</a>
                                <button type="submit" class="btn btn-primary">Authorize Transfer</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="transfer-info-area">
                    <div class="card info-card">
                        <h3>Transfer Information</h3>
                        <ul class="info-list">
                            <li><i class="icon">⚡</i> Transfers between NewBank accounts process instantly.</li>
                            <li><i class="icon">🛡️</i> Secure 256-bit encryption for all internal traffic.</li>
                            <li><i class="icon">🏦</i> Zero fees for standard internal transfers.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </section>
    </div>
</body>
</html>
