<?php
session_start();
include("../config/db.php");

// Security check
if (!isset($_SESSION['email']) || $_SESSION['role'] != "admin") {
    header("Location: ../auth/login.php");
    exit;
}

// Handle Update
if (isset($_POST['update'])) {
    $id = $_POST['complaint_id'];
    $status = $_POST['status'];
    $admin_id = $_SESSION['id'];

    $stmt = $conn->prepare("UPDATE complaints 
        SET status=?, updated_by=?, updated_at=NOW() 
        WHERE complaint_id=?");

    $stmt->bind_param("sss", $status, $admin_id, $id);

    if (!$stmt->execute()) {
        echo "Error: " . $stmt->error;
    }
}

// Fetch complaints
$result = $conn->query("SELECT * FROM complaints ORDER BY date_submitted DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - View Complaints</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="../assets/script.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>

<?php include("../includes/admin_header.php"); ?>

<div class="main">
<div class="card">

<h2>All Complaints</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Category</th>
        <th>Date</th>
        <th>Status</th>
        <th>Updated By</th>
        <th>Updated At</th>
        <th>Action</th>
    </tr>

<?php while ($row = $result->fetch_assoc()) { ?>

    <tr>
        <td><?php echo htmlspecialchars($row['complaint_id']); ?></td>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo htmlspecialchars($row['category']); ?></td>
        <td><?php echo htmlspecialchars($row['date_submitted']); ?></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>

        <td><?php echo $row['updated_by'] ? htmlspecialchars($row['updated_by']) : 'N/A'; ?></td>
        <td><?php echo $row['updated_at'] ? htmlspecialchars($row['updated_at']) : 'N/A'; ?></td>

        <td>
            <form method="POST">
                <input type="hidden" name="complaint_id"
                       value="<?php echo htmlspecialchars($row['complaint_id']); ?>">

                <select name="status" class="status-dropdown">
                    <option value="Pending" <?php if ($row['status'] == "Pending") echo "selected"; ?>>Pending</option>
                    <option value="Assigned" <?php if ($row['status'] == "Assigned") echo "selected"; ?>>Assigned</option>
                    <option value="Resolved" <?php if ($row['status'] == "Resolved") echo "selected"; ?>>Resolved</option>
                </select>

                <button type="submit" name="update" class="btn">Update</button>
            </form>
        </td>
    </tr>

    
    <tr class="description-row">
        <td colspan="8">
            <strong>Description:</strong>
            <?php echo htmlspecialchars($row['description']); ?>
        </td>
    </tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>