<?php
$conn = new mysqli("localhost", "root", "", "daily_expense_tracker_db");

// Safe capture of GET variables
$search = $_GET['search_query'] ?? '';
$date_filter = $_GET['search_date'] ?? '';

// Build Query
$sql = "SELECT * FROM expenses WHERE 1=1";
if (!empty($search)) {
    $safe_search = $conn->real_escape_string($search);
    $sql .= " AND (category LIKE '%$safe_search%' OR project_name LIKE '%$safe_search%')";
}
if (!empty($date_filter)) {
    $safe_date = $conn->real_escape_string($date_filter);
    $sql .= " AND expense_date = '$safe_date'";
}
$sql .= " ORDER BY expense_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expense History | Dark Mode</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #0f1115 !important; color: #e5e5e5; padding: 30px; min-height: 100vh; }
        .dashboard-container { max-width: 1200px; margin: auto; }
        .main-header {
            background: linear-gradient(135deg, #1a1c22, #111318);
            padding: 25px; border-radius: 14px; margin-bottom: 25px;
            border: 1px solid #2a2d35; display: flex; justify-content: space-between; align-items: center;
        }
        .search-card { background: #16181d; padding: 20px; border-radius: 12px; border: 1px solid #2a2d35; margin-bottom: 25px; }
        .search-group { display: flex; gap: 15px; }
        input, .btn-secondary, .btn-outline { background: #0f1115; border: 1px solid #2a2d35; padding: 12px; border-radius: 8px; color: #fff; }
        .table-wrapper { background: #16181d; border-radius: 16px; border: 1px solid #2a2d35; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { background: rgba(255,255,255,0.03); padding: 15px; text-align: left; color: #888; font-size: 12px; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #1f2127; font-size: 14px; }
        .amt { color: #fff; font-weight: 600; }
        
        /* Base Status Style */
        .status-pill { 
            padding: 4px 12px; 
            border-radius: 20px; 
            font-size: 11px; 
            font-weight: 600; 
            display: inline-block;
            text-transform: capitalize;
        }
        
        /* Green for Approved */
        .status-approved { 
            background: rgba(0, 200, 81, 0.1); 
            color: #00c851; 
            border: 1px solid rgba(0, 200, 81, 0.2); 
        }
        
        /* Yellow for Pending */
        .status-pending { 
            background: rgba(255, 187, 0, 0.1); 
            color: #ffbb00; 
            border: 1px solid rgba(255, 187, 0, 0.3); 
        }

        .btn-primary { background: #e5e5e5; color: #000; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; }
        .btn-outline { text-decoration: none; text-align: center; cursor: pointer; }
        .btn-outline:hover { background: #2a2d35; }
    </style>
</head>
<body>

<div class="dashboard-container">
    <header class="main-header">
        <h1>Expense History</h1>
        <a href="form.html" class="btn-primary">+ New Search</a>
    </header>

    <section class="search-card">
        <form action="view_page.php" method="GET" class="search-group">
            <input type="text" name="search_query" placeholder="Search by category..." value="<?= htmlspecialchars($search) ?>" style="flex:1">
            <input type="date" name="search_date" value="<?= htmlspecialchars($date_filter) ?>">
            <button type="submit" class="btn-secondary" style="cursor:pointer">Apply Filter</button>
            <a href="view_page.php" class="btn-outline" style="padding:12px 20px;">Reset All</a>
        </form>
    </section>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Amount (PKR)</th>
                    <th>Project</th>
                    <th>Status</th>
                    <th>Author</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): 
                        // Determine class based on status
                        $statusClass = (strtolower($row['approval_status']) == 'approved') ? 'status-approved' : 'status-pending';
                    ?>
                    <tr>
                        <td style="color: #888;"><?= $row['expense_date'] ?></td>
                        <td><strong><?= htmlspecialchars($row['category']) ?></strong></td>
                        <td class="amt"><?= number_format($row['amount'], 2) ?></td>
                        <td><?= htmlspecialchars($row['project_name']) ?></td>
                        <td>
                            <span class="status-pill <?= $statusClass ?>">
                                <?= htmlspecialchars($row['approval_status']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($row['entry_by']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center; padding:40px;">No records found matching your search.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>