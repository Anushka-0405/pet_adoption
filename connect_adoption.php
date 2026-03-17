<?php

$conn = new mysqli("localhost","root","Anushka@0405","Pet_adoption_db");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$pet = $_POST['pet'];
$reason = $_POST['reason'];
$experience = $_POST['experience'];

$sql = "INSERT INTO adoption (full_name,email,phone,pet,reason,experience)
VALUES ('$full_name','$email','$phone','$pet','$reason','$experience')";

if($conn->query($sql)==TRUE){
    echo "Application Submitted Successfully";
}
else{
    echo "Error: " . $conn->error;
}

$conn->close();
?>