<?php
session_start();

// Redirect to login if not logged in
if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

// Database connection
$host = "localhost"; 
$user = "root"; 
$pass = ""; 
$db   = "nasa_project"; // Use the same DB as registration

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch missions
$result = $conn->query("SELECT * FROM missions");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard - NASA Missions</title>
    <style>
        body { font-family: Arial, sans-serif; background: #000; color: #00FFFF; }
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #00FFFF; padding: 8px; text-align: center; }
        th { background: #111; }
        a { color: #7fff7f; }
    </style>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <a href="logout.php">Logout</a>

    <h3>NASA Missions</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Mission Name</th>
            <th>Launch Date</th>
            <th>Duration (days)</th>
            <th>Status</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>".htmlspecialchars($row['id'])."</td>
                    <td>".htmlspecialchars($row['mission_name'])."</td>
                    <td>".htmlspecialchars($row['launch_date'])."</td>
                    <td>".htmlspecialchars($row['duration'])."</td>
                    <td>".htmlspecialchars($row['status'])."</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No missions found.</td></tr>";
        }
        $conn->close();
