<?php

// Database connection
$servername = "localhost";
$username   = "root";
$password   = "Anushka@0405";
$database   = "pet_adoption";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name  = $_POST['full_name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $pet        = $_POST['pet'];
    $reason     = $_POST['reason'];
    $experience = $_POST['experience'];

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO applications 
        (full_name, email, phone, pet, reason, experience) 
        VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssss", 
        $full_name, 
        $email, 
        $phone, 
        $pet, 
        $reason, 
        $experience
    );

    // Execute query
    if ($stmt->execute()) {
        echo "<script>alert('Application Submitted Successfully!'); window.location.href='index.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();

?>
