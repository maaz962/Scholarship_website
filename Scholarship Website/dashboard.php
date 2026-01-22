<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

// Fetch Education
$query = "SELECT * FROM education WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
</head>
<body>
    <div style="background-color: #f0f0f0; padding: 10px;">
        <h2>Welcome, <?php echo htmlspecialchars($user_name); ?> (Student)</h2>
        <a href="dashboard.php">Home</a> | 
        <a href="assistant.php">Scholarship Assistant</a> | 
        <a href="search.php">Search Scholarships</a> | 
        <a href="logout.php">Logout</a>
    </div>

    <h3>My Educational Profile</h3>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Degree</th>
                <th>Institute</th>
                <th>Percentage (%)</th>
                <th>Passing Year</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['degree_name']); ?></td>
                <td><?php echo htmlspecialchars($row['institute']); ?></td>
                <td><?php echo $row['percentage']; ?>%</td>
                <td><?php echo $row['passing_year']; ?></td>
                <td>
                    <a href="delete_edu.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <br>
    <hr>

    <h3>Add New Education</h3>
    <form action="add_education.php" method="POST">
        <label>Degree Level:</label>
        <select name="degree_name" required>
            <option value="Metric">Metric</option>
            <option value="Intermediate">Intermediate</option>
            <option value="Bachelor">Bachelor</option>
            <option value="Master">Master</option>
        </select>
        <br><br>

        <label>Institute Name:</label>
        <input type="text" name="institute" required>
        <br><br>

        <label>Percentage:</label>
        <input type="number" step="0.01" name="percentage" required>
        <br><br>

        <label>Passing Year:</label>
        <input type="number" name="passing_year" required>
        <br><br>

        <button type="submit" name="add_education">Add Education</button>
    </form>

</body>
</html>
