<?php
session_start();

// 1. SECURITY CHECK: Must be logged in
if (!isset($_SESSION['loggedin'])) { 
    header("Location: login.php"); 
    exit; 
}

// 2. DATABASE CONNECTION: Run this BEFORE the HTML starts
// Replace 'your_db_username' and 'your_db_password' with your actual XAMPP details (usually 'root' and '')
$conn = new mysqli("localhost", "root", "", "vfc_doctor_portfolio");

// Check if connection failed
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. RUN THE QUERY: This creates the $result variable
$result = $conn->query("SELECT * FROM patients ORDER BY reg_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard | VFC Technologies</title>
    <link rel="stylesheet" href="https://cloudflare.com">
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; margin: 0; background: #f4f7f6; }
        nav { background: #0A2540; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
        .container { padding: 40px 5%; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #1E5EFF; color: white; }
        .btn-export { background: #2e7d32; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-weight: bold; }
        .btn-delete { color: #d32f2f; text-decoration: none; border: 1px solid #d32f2f; padding: 5px 10px; border-radius: 4px; font-size: 0.9rem; }
        .logout { color: white; text-decoration: none; background: #d32f2f; padding: 8px 15px; border-radius: 5px; }
    </style>
</head>
<body>

<nav>
    <h2 style="margin:0;">Doctor Panel</h2>
    <a href="logout.php" class="logout">Logout</a>
</nav>

<div class="container">
    
    <!-- Success message after deletion -->
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div style="background: #ffcdd2; color: #b71c1c; padding: 15px; margin-bottom: 20px; border-radius: 5px; text-align: center;">
            Patient record removed successfully.
        </div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="margin:0;">Registered Patients (<?php echo $result->num_rows; ?>)</h3>
        <a href="export_excel.php" class="btn-export">
            <i class="fas fa-file-excel"></i> Export to Excel
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Name</th>
                <th>Age/Gender</th>
                <th>Phone</th>
                <th>Message</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo date('d M, Y', strtotime($row['reg_date'])); ?></td>
                    <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['age']) . " / " . htmlspecialchars($row['gender']); ?></td>
                    <td><a href="tel:<?php echo $row['phone']; ?>"><?php echo htmlspecialchars($row['phone']); ?></a></td>
                    <td><?php echo htmlspecialchars($row['message']); ?></td>
                    <td><?php if($row['signature_data']): ?>
                            <img src="<?php echo $row['signature_data']; ?>" width="100" style="background:#eee; border-radius:4px;">
                        <?php else: ?>
                            No Signature
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="delete_patient.php?id=<?php echo $row['id']; ?>" 
                           onclick="return confirm('Delete this patient?');" 
                           class="btn-delete">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding:30px;">No patients registered yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
