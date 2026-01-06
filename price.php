<?php
$hostname = "127.0.0.1";
$username = "root";
$password = "Parth@0510";
$db_name  = "amb_book";

$conn = mysqli_connect($hostname, $username, $password, $db_name);
if (!$conn) {
    echo "<div style='color:red; font-family:sans-serif;'>❌ Failed to connect: " . mysqli_connect_error() . "</div>";
    exit;
} else {
    $location    = $_POST['location'];
    $destination = $_POST['destination'];

    $sql = "SELECT * FROM price WHERE location='$location' AND destination='$destination';";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "<div style='color:red; font-family:sans-serif;'>⚠️ Query failed: " . mysqli_error($conn) . "</div>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ride Fare</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding-top: 50px;
        }
        .ride-box {
            background-color: #fff;
            border-radius: 12px;
            padding: 20px;
            margin: auto;
            width: 300px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .fare {
            font-size: 24px;
            color: #2e7d32;
            margin-bottom: 20px;
        }
        .confirm-btn {
            background-color: #1976d2;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        .confirm-btn:hover {
            background-color: #1565c0;
        }
    </style>
</head>
<body>

<?php
while ($row = mysqli_fetch_assoc($result)) {
    $fare = $row['distance'] * 14;
    echo "
    <div class='ride-box'>
        <div class='fare'>Fare: ₹{$fare}</div>
        <form action='save.php?id={$row['id']}' method='POST'>
            <button type='submit' class='confirm-btn'>Confirm Ride</button>
        </form>
    </div>
    ";
}

mysqli_close($conn);
?>

</body>
</html>
