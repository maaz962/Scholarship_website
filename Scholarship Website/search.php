<?php
session_start();
include 'db_config.php';

// If not logged in, they can still search? Let's allow it, or redirect. 
// Usually search is public, but let's keep consistency.
if (!isset($_SESSION['user_id'])) {
    echo "<a href='index.php'>Please Login to Search</a>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Scholarships</title>
</head>
<body>
    <div style="background-color: #f0f0f0; padding: 10px;">
        <a href="dashboard.php">Back to Dashboard</a>
    </div>

    <h1>Search Scholarships</h1>
    
    <form method="POST" action="">
        <input type="text" name="search_box" placeholder="Search by name, country, or degree..." style="width: 300px; padding: 5px;">
        <button type="submit" name="search">Search</button>
    </form>
    
    <hr>

    <?php
    if (isset($_POST['search'])) {
        $search_term = mysqli_real_escape_string($conn, $_POST['search_box']);
        
        $query = "SELECT * FROM scholarships WHERE 
                  title LIKE '%$search_term%' OR 
                  country LIKE '%$search_term%' OR 
                  target_degree LIKE '%$search_term%' OR 
                  institute_name LIKE '%$search_term%'";
        
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            echo "<h3>Results:</h3>";
            echo "<table border='1' cellpadding='10'>";
            echo "<thead><tr><th>Title</th><th>Institute</th><th>Country</th><th>Degree Req</th><th>Min %</th><th>Benefits</th></tr></thead>";
            echo "<tbody>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                echo "<td>" . htmlspecialchars($row['institute_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['country']) . "</td>";
                echo "<td>" . htmlspecialchars($row['target_degree']) . "</td>";
                echo "<td>" . $row['min_percentage'] . "%</td>";
                echo "<td>" . htmlspecialchars($row['benefits']) . "</td>";
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p>No results found for '<strong>" . htmlspecialchars($search_term) . "</strong>'</p>";
        }
    }
    ?>

</body>
</html>
