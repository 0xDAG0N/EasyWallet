<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    
    $amount = (float) $_POST['amount'];
    $type = $_POST['type'];

    if ($amount > 0) {
        $date = date('Y-m-d H:i');
        
        if ($type == 'deposit') {
            $_SESSION['wallet']['balance'] += $amount;
            
            array_unshift($_SESSION['wallet']['transactions'], [
                'type' => 'إيداع',
                'amount' => $amount,
                'date' => $date,
                'status' => 'مكتمل'
            ]);
            
        } elseif ($type == 'withdraw') {
            if ($_SESSION['wallet']['balance'] >= $amount) {
                $_SESSION['wallet']['balance'] -= $amount;
                $status = 'مكتمل';
            } else {
                $status = 'مرفوض (رصيد غير كاف)';
            }

            array_unshift($_SESSION['wallet']['transactions'], [
                'type' => 'سحب',
                'amount' => $amount,
                'date' => $date,
                'status' => $status
            ]);
        }
    }
    
    header("Location: dash.php");
    exit;
}

$balance = $_SESSION['wallet']['balance'];
$transactions = $_SESSION['wallet']['transactions'];

$total_income = 0;
$total_expense = 0;

foreach ($transactions as $tx) {
    if ($tx['status'] == 'مكتمل') {
        if ($tx['type'] == 'إيداع') {
            $total_income += $tx['amount'];
        } elseif ($tx['type'] == 'سحب') {
            $total_expense += $tx['amount'];
        }
    }
}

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
                <form method="POST">
                    <input type="hidden" name="action" value="transaction">
                    <input type="hidden" name="type" value="deposit">
                    <div class="form-group">
                        <input type="number" name="amount" placeholder="أدخل المبلغ" step="0.01" required>
                    </div>
                    <button type="submit" class="btn-deposit">إيداع</button>
                </form>
            </div>
            
            <div class="form-card">
                <h3>سحب مبلغ</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="transaction">
                    <input type="hidden" name="type" value="withdraw">
                    <div class="form-group">
                        <input type="number" name="amount" placeholder="أدخل المبلغ" step="0.01" required>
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
                        <th>التاريخ والوقت</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $tx): ?>
                        <tr class="<?php echo $tx['type'] == 'إيداع' ? 'income' : 'expense'; ?>">
                            <td><?php echo htmlspecialchars($tx['type']); ?></td>
                            <td><?php echo number_format($tx['amount'], 2); ?> ر.س</td>
                            <td><?php echo htmlspecialchars($tx['date']); ?></td>
                            <td class="status <?php echo $tx['status'] == 'مكتمل' ? 'completed' : 'rejected'; ?>">
                                <?php echo htmlspecialchars($tx['status']); ?>
                            </td>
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
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    label: 'المبلغ',
                    data: <?php echo json_encode($chart_data); ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: { font: { family: "'Arial', sans-serif" } }
                    }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html>