<?php
// 1. DATABASE CONFIGURATION
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$pass = "";
$db_name = "daily_expense_tracker_db";

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. INITIALIZATION (DB & Table)
$conn->query("CREATE DATABASE IF NOT EXISTS $db_name");
$conn->select_db($db_name);

$table_query = "CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expense_date DATE,
    category VARCHAR(100),
    sub_category VARCHAR(100),
    amount DECIMAL(15,2),
    payment_method VARCHAR(50),
    paid_to VARCHAR(100),
    bill_no VARCHAR(50),
    gst_no VARCHAR(50),
    tax_amount DECIMAL(15,2),
    project_name VARCHAR(100),
    recurring VARCHAR(10),
    recurrence_period VARCHAR(50),
    approval_status VARCHAR(50),
    approved_by VARCHAR(100),
    entry_by VARCHAR(100),
    tags VARCHAR(255),
    description TEXT,
    receipt_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($table_query);

// 3. CAPTURE DATA FROM POST (If form is submitted)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['amount'])) {
    
    // Sanitize and collect data
    $expense_date = $conn->real_escape_string($_POST['expense_date']);
    $category = $conn->real_escape_string($_POST['category']);
    $sub_category = $conn->real_escape_string($_POST['sub_category']);
    $amount = floatval($_POST['amount']);
    $payment_method = $conn->real_escape_string($_POST['payment_method']);
    $paid_to = $conn->real_escape_string($_POST['paid_to']);
    $bill_no = $conn->real_escape_string($_POST['bill_no']);
    $gst_no = $conn->real_escape_string($_POST['gst_no']);
    $tax_amount = floatval($_POST['tax_amount'] ?? 0);
    $project_name = $conn->real_escape_string($_POST['project_name']);
    $recurring = $conn->real_escape_string($_POST['recurring']);
    $recurrence_period = $conn->real_escape_string($_POST['recurrence_period']);
    $approval_status = $conn->real_escape_string($_POST['approval_status']);
    $approved_by = $conn->real_escape_string($_POST['approved_by']);
    $entry_by = $conn->real_escape_string($_POST['entry_by']);
    $tags = $conn->real_escape_string($_POST['tags']);
    $description = $conn->real_escape_string($_POST['description']);
    $receipt_path = $conn->real_escape_string($_POST['receipt_path']); // Or handle file upload here

    $insert_sql = "INSERT INTO expenses (expense_date, category, sub_category, amount, payment_method, paid_to, bill_no, gst_no, tax_amount, project_name, recurring, recurrence_period, approval_status, approved_by, entry_by, tags, description, receipt_path) 
                   VALUES ('$expense_date', '$category', '$sub_category', '$amount', '$payment_method', '$paid_to', '$bill_no', '$gst_no', '$tax_amount', '$project_name', '$recurring', '$recurrence_period', '$approval_status', '$approved_by', '$entry_by', '$tags', '$description', '$receipt_path')";

    if ($conn->query($insert_sql)) {
        echo "<script>alert('New Expense Added Successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// 4. AUTO-INSERT SAMPLE DATA (Only if table is totally empty)
$check = $conn->query("SELECT id FROM expenses LIMIT 1");
if ($check->num_rows == 0) {
    $sample_sql = "INSERT INTO expenses (expense_date, category, sub_category, amount, payment_method, paid_to, bill_no, gst_no, tax_amount, project_name, recurring, recurrence_period, approval_status, approved_by, entry_by, tags, description, receipt_path) VALUES 
    ('2026-01-01', 'Office', 'Rent', 5000.00, 'Bank Transfer', 'City Plaza', 'B-101', 'GST12345', 0.00, 'Internal', 'yes', 'Monthly', 'Approved', 'Manager_A', 'Admin', 'fixed,rent', 'Monthly office rent payment', 'uploads/rent_jan.pdf'),
    ('2026-01-20', 'Health', 'Medicine', 45.00, 'Debit Card', 'Pharma Plus', 'M-22', 'N/A', 3.00, 'Internal', 'no', 'None', 'Approved', 'Self', 'User_1', 'safety', 'First aid kit refills', 'uploads/med_20.jpg')";
    $conn->query($sample_sql);
}

// Fetch all data for the table
$result = $conn->query("SELECT * FROM expenses ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Ledger</title>
    <style>
        :root {
            --bg-color: #0d0d0d;
            --card-bg: #1a1a1a;
            --accent: #00f2ff;
            --text-main: #e0e0e0;
            --border: #333;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 20px;
        }

        h2 { text-align: center; color: var(--accent); letter-spacing: 2px; }

        .table-container {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--card-bg);
            min-width: 1600px; 
        }

        th {
            background-color: #252525;
            color: var(--accent);
            text-align: left;
            padding: 15px;
            font-size: 11px;
            text-transform: uppercase;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        tr:hover { background-color: #222; }

        .status-pill { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .Approved { color: #00ff88; border: 1px solid #00ff88; }
        .Pending { color: #ffbb00; border: 1px solid #ffbb00; }
        .amount { color: #ffde59; font-weight: bold; font-family: monospace; }
        .tag { background: #333; padding: 2px 6px; border-radius: 4px; font-size: 10px; margin-right: 3px; }
        .nav-btn { display: inline-block; margin-bottom: 10px; color: var(--accent); text-decoration: none; border: 1px solid var(--accent); padding: 5px 15px; border-radius: 5px; }

        ::-webkit-scrollbar { height: 8px; }
        ::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
    </style>
</head>
<body>

    <h2>Financial Expense Ledger</h2>
    <a href="form.html" class="nav-btn">← Add New Expense</a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Date</th><th>Category</th><th>Sub-Category</th>
                    <th>Amount</th><th>Method</th><th>Paid To</th><th>Bill No</th>
                    <th>GST No</th><th>Tax</th><th>Project</th><th>Recur</th>
                    <th>Period</th><th>Status</th><th>Approved By</th><th>Entry By</th>
                    <th>Tags</th><th>Description</th><th>Receipt</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['expense_date']; ?></td>
                    <td style="color:var(--accent)"><?php echo $row['category']; ?></td>
                    <td><?php echo $row['sub_category']; ?></td>
                    <td class="amount"><?php echo number_format($row['amount'], 2); ?></td>
                    <td><?php echo $row['payment_method']; ?></td>
                    <td><?php echo $row['paid_to']; ?></td>
                    <td><?php echo $row['bill_no']; ?></td>
                    <td><?php echo $row['gst_no']; ?></td>
                    <td><?php echo $row['tax_amount']; ?></td>
                    <td><?php echo $row['project_name']; ?></td>
                    <td><?php echo $row['recurring']; ?></td>
                    <td><?php echo $row['recurrence_period']; ?></td>
                    <td>
                        <span class="status-pill <?php echo $row['approval_status']; ?>">
                            <?php echo $row['approval_status']; ?>
                        </span>
                    </td>
                    <td><?php echo $row['approved_by']; ?></td>
                    <td><?php echo $row['entry_by']; ?></td>
                    <td>
                        <?php 
                        $tags = explode(',', $row['tags']);
                        foreach($tags as $t) if($t) echo "<span class='tag'>$t</span>";
                        ?>
                    </td>
                    <td title="<?php echo $row['description']; ?>">
                        <?php echo (strlen($row['description']) > 20) ? substr($row['description'],0,20).'...' : $row['description']; ?>
                    </td>
                    <td><a href="<?php echo $row['receipt_path']; ?>" target="_blank" style="color:var(--accent)">📄 View</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>