<?php
// Database Connection Details
$servername = "localhost";
$username = "root"; 
$password = "";
$dbname = "vfc_doctor_portfolio";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input
    $name = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    $signature = mysqli_real_escape_string($conn, $_POST['signature_data']);

    $sql = "INSERT INTO patients (name, age, gender, phone, message, signature_data) 
            VALUES ('$name', '$age', '$gender', '$phone', '$msg', '$signature')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration Successful! Our assistant will call you.'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
