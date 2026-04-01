<?php
// data.php
// Initializes and manages the in-session state of the banking application

session_start();

function initBankData() {
    if (!isset($_SESSION['bank_data'])) {
        // Initialize hardcoded data into the session so actions like transfers persist during the session
        $_SESSION['bank_data'] = [
            'users' => [
                'rohit' => ['id' => 1, 'name' => 'Rohit Kumar', 'password' => 'rohit'],
                'vishal' => ['id' => 2, 'name' => 'Vishal Malhotra', 'password' => 'vishal'],
                'smit' => ['id' => 3, 'name' => 'Smit Mhatre', 'password' => 'smit']
            ],
            'accounts' => [
                1 => ['id' => 1, 'user_id' => 1, 'name' => 'Rohit Kumar', 'account_number' => 'NB-10045612', 'balance' => 4500.00],
                2 => ['id' => 2, 'user_id' => 2, 'name' => 'Vishal Malhotra', 'account_number' => 'NB-20098734', 'balance' => 12500.50],
                3 => ['id' => 3, 'user_id' => 3, 'name' => 'Smit Mhatre', 'account_number' => 'NB-30011223', 'balance' => 950000.00]
            ],
            'transactions' => [
                1 => [
                    ['date' => '2023-10-01', 'description' => 'Initial Deposit', 'amount' => 5000.00, 'type' => 'credit'],
                    ['date' => '2023-10-05', 'description' => 'Groceries', 'amount' => -150.00, 'type' => 'debit'],
                    ['date' => '2023-10-10', 'description' => 'Electric Bill', 'amount' => -350.00, 'type' => 'debit']
                ],
                2 => [
                    ['date' => '2023-09-15', 'description' => 'Salary Credit', 'amount' => 8000.00, 'type' => 'credit'],
                    ['date' => '2023-09-20', 'description' => 'Rent Payment', 'amount' => -1500.00, 'type' => 'debit']
                ],
                3 => [
                    ['date' => '2023-01-01', 'description' => 'Wayne Ent Dividend', 'amount' => 1000000.00, 'type' => 'credit'],
                    ['date' => '2023-08-15', 'description' => 'Charity Donation', 'amount' => -50000.00, 'type' => 'debit']
                ]
            ]
        ];
    }
}

function getUserByUsername($username) {
    if (isset($_SESSION['bank_data']['users'][$username])) {
        return $_SESSION['bank_data']['users'][$username];
    }
    return null;
}

function getAccountsByUserId($user_id) {
    $user_accounts = [];
    foreach ($_SESSION['bank_data']['accounts'] as $acc) {
        if ($acc['user_id'] == $user_id) {
            $user_accounts[] = $acc;
        }
    }
    return $user_accounts;
}

function getAccountById($id) {
    if (isset($_SESSION['bank_data']['accounts'][$id])) {
        return $_SESSION['bank_data']['accounts'][$id];
    }
    return null;
}

function getAccountByNumber($number) {
    foreach ($_SESSION['bank_data']['accounts'] as $acc) {
        if ($acc['account_number'] === $number) {
            return $acc;
        }
    }
    return null;
}

function getTransactionsByAccountId($account_id) {
    if (isset($_SESSION['bank_data']['transactions'][$account_id])) {
        return array_reverse($_SESSION['bank_data']['transactions'][$account_id]); // Newest first
    }
    return [];
}

function executeTransfer($from_id, $to_account_number, $amount) {
    $from_acc = getAccountById($from_id);
    $to_acc = getAccountByNumber($to_account_number);
    
    if (!$from_acc) return "Source account not found.";
    if (!$to_acc) return "Destination account not found.";
    if ($amount <= 0) return "Transfer amount must be positive.";
    if ($from_acc['balance'] < $amount) return "Insufficient funds.";

    // Process from source
    $_SESSION['bank_data']['accounts'][$from_id]['balance'] -= $amount;
    $_SESSION['bank_data']['transactions'][$from_id][] = [
        'date' => date('Y-m-d'),
        'description' => 'Counterparty Transfer to ' . $to_account_number,
        'amount' => -$amount,
        'type' => 'debit'
    ];

    // Process to destination
    $to_id = $to_acc['id'];
    $_SESSION['bank_data']['accounts'][$to_id]['balance'] += $amount;
    $_SESSION['bank_data']['transactions'][$to_id][] = [
        'date' => date('Y-m-d'),
        'description' => 'Counterparty Transfer from ' . $from_acc['account_number'],
        'amount' => $amount,
        'type' => 'credit'
    ];

    return true; // Success
}

function isUserLoggedIn() {
    return isset($_SESSION['logged_in_user']);
}

function requireLogin() {
    if (!isUserLoggedIn()) {
        header("Location: index.php");
        exit;
    }
}

function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}
?>
