<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    
    $amount = (float) $_POST['amount'];
    $type = $_POST['type'];
    $description = $_POST['description'];

    if ($amount > 0) {
        $conn->begin_transaction();
        try {
            if ($type == 'deposit') {
                $sql = "UPDATE users SET balance = balance + ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("di", $amount, $user_id);
                $stmt->execute();

                $sql = "INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'deposit', ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ids", $user_id, $amount, $description);
                $stmt->execute();
            } elseif ($type == 'withdraw') {
                $sql = "SELECT balance FROM users WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();

                if ($user['balance'] >= $amount) {
                    $sql = "UPDATE users SET balance = balance - ? WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("di", $amount, $user_id);
                    $stmt->execute();

                    $sql = "INSERT INTO transactions (user_id, type, amount, description) VALUES (?, 'withdrawal', ?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ids", $user_id, $amount, $description);
                    $stmt->execute();
                }
            }
            $conn->commit();
        } catch (mysqli_sql_exception $exception) {
            $conn->rollback();
            throw $exception;
        }
    }
    
    header("Location: dash.php");
    exit;
}

// Fetch user data and transactions
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$balance = $user['balance'];

$sql = "SELECT * FROM transactions WHERE user_id = ? ORDER BY date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$transactions = [];
while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

$sql = "SELECT type, SUM(amount) as total FROM transactions WHERE user_id = ? GROUP BY type";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$totals = [];
while ($row = $result->fetch_assoc()) {
    $totals[$row['type']] = $row['total'];
}

$total_income = $totals['deposit'] ?? 0;
$total_expense = $totals['withdrawal'] ?? 0;

$chart_labels = [];
$chart_data = [];
$recent_tx = array_slice($transactions, 0, 5);
foreach ($recent_tx as $tx) {
    $chart_labels[] = $tx['date'];
    $chart_data[] = $tx['amount'];
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1>محفظتي</h1>
            <div class="nav-user">
                <span>مرحبا، <?php echo htmlspecialchars($user['name']); ?></span>
                <a href="logout.php" class="btn-logout">تسجيل خروج</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Wallet Summary -->
        <div class="summary-section">
            <div class="card balance-card">
                <h3>الرصيد الحالي</h3>
                <p class="balance"><?php echo number_format($balance, 2); ?> ر.س</p>
            </div>
            
            <div class="card income-card">
                <h3>إجمالي الإيداعات</h3>
                <p class="amount"><?php echo number_format($total_income, 2); ?> ر.س</p>
            </div>
            
            <div class="card expense-card">
                <h3>إجمالي السحب</h3>
                <p class="amount"><?php echo number_format($total_expense, 2); ?> ر.س</p>
            </div>
        </div>

        <!-- Transaction Forms -->
        <div class="forms-section">
            <div class="form-card">
                <h3>إيداع مبلغ</h3>
                <form action="dash.php" method="POST">
                    <input type="hidden" name="action" value="transaction">
                    <input type="hidden" name="type" value="deposit">
                    <div class="form-group">
                        <label for="deposit-amount">المبلغ</label>
                        <input type="number" id="deposit-amount" name="amount" placeholder="أدخل المبلغ" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="deposit-description">الوصف</label>
                        <input type="text" id="deposit-description" name="description" placeholder="ادخل الوصف (اختياري)">
                    </div>
                    <button type="submit" class="btn-deposit">إيداع</button>
                </form>
            </div>
            
            <div class="form-card">
                <h3>سحب مبلغ</h3>
                <form action="dash.php" method="POST">
                    <input type="hidden" name="action" value="transaction">
                    <input type="hidden" name="type" value="withdraw">
                    <div class="form-group">
                        <label for="withdraw-amount">المبلغ</label>
                        <input type="number" id="withdraw-amount" name="amount" placeholder="أدخل المبلغ" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="withdraw-description">الوصف</label>
                        <input type="text" id="withdraw-description" name="description" placeholder="ادخل الوصف (اختياري)">
                    </div>
                    <button type="submit" class="btn-withdraw">سحب</button>
                </form>
            </div>
        </div>
        
        <!-- Chart -->
        <div class="chart-section">
            <div class="card">
                <h3>آخر المعاملات</h3>
                <canvas id="transactionChart"></canvas>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="transactions-section">
            <h2>سجل المعاملات</h2>
            <table class="transactions-table">
                <thead>
                    <tr>
                        <th>النوع</th>
                        <th>المبلغ</th>
                        <th>الوصف</th>
                        <th>التاريخ والوقت</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $tx): ?>
                        <tr class="<?php echo $tx['type'] == 'deposit' ? 'income' : 'expense'; ?>">
                            <td><?php echo $tx['type'] == 'deposit' ? 'إيداع' : 'سحب'; ?></td>
                            <td><?php echo number_format($tx['amount'], 2); ?> ر.س</td>
                            <td><?php echo htmlspecialchars($tx['description']); ?></td>
                            <td><?php echo htmlspecialchars($tx['date']); ?></td>
                            <td class="status completed">مكتمل</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        const ctx = document.getElementById('transactionChart').getContext('2d');
        const transactionChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($transactions, 'date')); ?>,
                datasets: [{
                    label: 'المبلغ',
                    data: <?php echo json_encode(array_column($transactions, 'amount')); ?>,
                    backgroundColor: 'rgba(32, 201, 151, 0.5)',
                    borderColor: 'rgba(32, 201, 151, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>