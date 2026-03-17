<?php

// MySQL connection
$conn = new mysqli("localhost", "root", "Anushka@0405", "Pet_adoption_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture POST data
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];

// Insert data
$sql = "INSERT INTO users (name,email,phone,password)
VALUES ('$name','$email','$phone','$password')";

if ($conn->query($sql) === TRUE) {

    // redirect to login page
    header("Location: login.html");
    exit();

} else {

    echo "Error: " . $conn->error;

}

$conn->close();

?>