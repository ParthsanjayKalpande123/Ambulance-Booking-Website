<?php
$hostname = "127.0.0.1";
$username = "root";
$password = "Parth@0510";
$db_name  = "amb_book";

$conn = mysqli_connect($hostname, $username, $password, $db_name);
if (!$conn) {
    echo "<div style='color:red; font-family:sans-serif; font-size:18px;'>❌ Failed to connect: " . mysqli_connect_error() . "</div>";
    exit;
} else {
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $name     = $_POST['name'];
    $place    = $_POST['place'];

    $sql = "INSERT INTO signin (Email, password, Name, place) VALUES ('$email', '$password', '$name', '$place');";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "<div style='color:red; font-family:sans-serif; font-size:18px;'>⚠️ Query failed: " . mysqli_error($conn) . "</div>";
        exit;
    } else {
        echo "<div style='color:green; font-family:sans-serif; font-size:20px;'>✅ Successfully created account!</div>";
        session_start();
        $_SESSION['email'] = $email;
        $_SESSION['name']  = $name;
        $_SESSION['place'] = $place;
    }
}
mysqli_close($conn);
?>
