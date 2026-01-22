<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1. Get Student's Highest degree and percentage
// Note: Logic assumes we match against *any* of the student's degrees.
// But prompt simplified it: "Min_Percentage <= Student's highest percentage AND Required_Degree match"
// Let's fetch all degrees for the student to iterate or join. 
// A better simple engine: Find which degree has the MAX percentage first? Or just match ANY qualified degree.
// Let's follow prompt logic: "Student's highest percentage AND Required_Degree matches student's current degree"
// "Current degree" is ambiguous, let's assume it means "The degree they HAVE" matches the "Target Degree" of scholarship? 
// No, usually "Target Degree" for a scholarship meant for "Masters" requires you to HAVE a "Bachelor". 
// But let's stick to simple direct match: Scholarship wants "Intermediate", Student HAS "Intermediate" with good %.

$query_student = "SELECT degree_name, percentage FROM education WHERE user_id = '$user_id'";
$res_student = mysqli_query($conn, $query_student);

$my_qualifications = [];
while ($row = mysqli_fetch_assoc($res_student)) {
    $my_qualifications[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Scholarship Assistant</title>
</head>
<body>
    <div style="background-color: #f0f0f0; padding: 10px;">
        <a href="dashboard.php">Back to Dashboard</a>
    </div>

    <h1>Scholarship Assistant</h1>
    <p>Based on your education history, here are the scholarships you are eligible for:</p>

    <ul>
        <?php
        $found_any = false;
        
        // Strategy: Iterate through each of student's degrees and find matching scholarships
        foreach ($my_qualifications as $edu) {
            $my_degree = $edu['degree_name'];
            $my_percentage = $edu['percentage'];

            // Find scholarships where:
            // 1. Target Degree matches (meaning this scholarship is FOR this degree holder)
            // 2. Min Percentage is <= Student's Percentage
            
            $query_match = "SELECT * FROM scholarships WHERE target_degree = '$my_degree' AND min_percentage <= '$my_percentage'";
            $res_match = mysqli_query($conn, $query_match);

            while ($scholarship = mysqli_fetch_assoc($res_match)) {
                $found_any = true;
                echo "<li>";
                echo "<strong>" . htmlspecialchars($scholarship['title']) . "</strong> at " . htmlspecialchars($scholarship['institute_name']);
                echo "<br>Country: " . htmlspecialchars($scholarship['country']);
                echo "<br>Benefits: " . htmlspecialchars($scholarship['benefits']);
                echo "<br><em>(Matched with your " . htmlspecialchars($my_degree) . " score of " . $my_percentage . "%)</em>";
                echo "</li><br>";
            }
        }

        if (!$found_any) {
            echo "<p>No matching scholarships found yet. Try adding more education details or improving your percentages!</p>";
        }
        ?>
    </ul>

</body>
</html>
