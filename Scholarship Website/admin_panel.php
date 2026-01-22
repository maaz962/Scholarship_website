<?php
session_start();
include 'db_config.php';

// Check Admin Access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    die("Access Denied. Admins Only.");
}

// Handle Add Scholarship
if (isset($_POST['add_scholarship'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $institute = mysqli_real_escape_string($conn, $_POST['institute']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $benefits = mysqli_real_escape_string($conn, $_POST['benefits']);
    $min_percentage = floatval($_POST['min_percentage']);
    $target_degree = mysqli_real_escape_string($conn, $_POST['target_degree']);

    $query = "INSERT INTO scholarships (title, institute_name, country, benefits, min_percentage, target_degree) 
              VALUES ('$title', '$institute', '$country', '$benefits', '$min_percentage', '$target_degree')";
    
    if (mysqli_query($conn, $query)) {
        $msg = "Scholarship Added Successfully!";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}

// Fetch All Scholarships
$query = "SELECT * FROM scholarships ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Scholarship Portal</title>
</head>
<body>
    <div style="background-color: #333; color: white; padding: 10px;">
        <h2>Admin Panel</h2>
        <a href="logout.php" style="color: yellow;">Logout</a>
    </div>

    <?php if(isset($msg)) echo "<p style='color:green'>$msg</p>"; ?>

    <h3>Add New Scholarship</h3>
    <div style="border: 1px solid #ccc; padding: 15px; width: 400px; background: #f9f9f9;">
        <form method="POST" action="">
            <label>Scholarship Title:</label><br>
            <input type="text" name="title" required style="width:100%"><br><br>
            
            <label>Institute Name:</label><br>
            <input type="text" name="institute" required style="width:100%"><br><br>

            <label>Country:</label><br>
            <input type="text" name="country" required style="width:100%"><br><br>
            
            <label>Target Degree (e.g., Metric, Inter):</label><br>
            <select name="target_degree" style="width:100%">
                <option value="Metric">Metric</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Bachelor">Bachelor</option>
                <option value="Master">Master</option>
            </select><br><br>

            <label>Min Percentage Required:</label><br>
            <input type="number" step="0.01" name="min_percentage" required><br><br>

            <label>Benefits (Description):</label><br>
            <textarea name="benefits" rows="4" style="width:100%"></textarea><br><br>
            
            <button type="submit" name="add_scholarship">Post Scholarship</button>
        </form>
    </div>

    <h3>Manage Scholarships</h3>
    <table border="1" cellpadding="10" width="100%">
        <thead>
            <tr style="background: #ddd;">
                <th>ID</th>
                <th>Title</th>
                <th>Institute</th>
                <th>Degree</th>
                <th>Min %</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo htmlspecialchars($row['institute_name']); ?></td>
                <td><?php echo htmlspecialchars($row['target_degree']); ?></td>
                <td><?php echo $row['min_percentage']; ?>%</td>
                <td>
                    <a href="delete_scholarship.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this scholarship?');" style="color:red">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>
