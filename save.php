<?php
$hostname = "127.0.0.1";
$username = "root";
$password = "Parth@0510";
$db_name  = "amb_book";
$conn     = mysqli_connect($hostname, $username, $password, $db_name);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Status</title>
    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #e0f7fa);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
            max-width: 600px;
            width: 90%;
            text-align: center;
        }
        .success {
            color: #2e7d32;
            font-size: 22px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .error {
            color: #c62828;
            font-size: 18px;
            margin-bottom: 20px;
        }
        .info {
            color: #1565c0;
            font-size: 16px;
            line-height: 1.6;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
<?php
if (!$conn) {
    echo "<div class='error'>❌ Failed to connect: " . mysqli_connect_error() . "</div>";
    exit;
} else {
    session_start();
    if (!isset($_SESSION['email'])) {
        die("<div class='error'>⚠️ User not logged in<br><a href='login.html'>Create Account</a></div>");
    } else {
        $id    = $_GET['id'];
        $email = $_SESSION['email'];
        $name  = $_SESSION['name'] ?? '';
        $place = $_SESSION['place'];

        $sql   = "SELECT * FROM price WHERE id = $id;";
        $sql1  = "SELECT * FROM driver WHERE booked = 'no' LIMIT 1;";

        $result  = mysqli_query($conn, $sql);
        $result1 = mysqli_query($conn, $sql1);

        if (!$result || !$result1) {
            echo "<div class='error'>❌ Query failed: " . mysqli_error($conn) . "</div>";
            exit;
        }

        $row  = mysqli_fetch_assoc($result);
        $row1 = mysqli_fetch_assoc($result1);

        if (!$row || !$row1) {
            echo "<div class='error'>⚠️ Rider not available. Please try again later.</div>";
            exit;
        } else {
            $sql3 = "INSERT INTO booking (email, name, place, location, destination, driver_id, driver_name)
                     VALUES ('$email', '$name', '$place', '{$row['location']}', '{$row['destination']}', '{$row1['driver_id']}', '{$row1['driver_name']}');";
            $result3 = mysqli_query($conn, $sql3);

            if (!$result3) {
                echo "<div class='error'>❌ Booking failed: " . mysqli_error($conn) . "</div>";
                exit;
            } else {
                echo "<div class='success'>✅ Ride booked successfully!</div>";
                echo "<div class='info'>
                        Driver: <strong>{$row1['driver_name']}</strong><br>
                        From: <strong>{$row['location']}</strong><br>
                        To: <strong>{$row['destination']}</strong>
                      </div>";

                $sql4 = "UPDATE driver SET booked = 'yes' WHERE driver_id = '{$row1['driver_id']}';";
                $result4 = mysqli_query($conn, $sql4);

                if (!$result4) {
                    echo "<div class='error'>⚠️ Driver update failed: " . mysqli_error($conn) . "</div>";
                    exit;
                }
            }
        }
    }
}
mysqli_close($conn);
?>
</div>

</body>
</html>
