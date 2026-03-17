<?php

$conn = new mysqli("localhost","root","Anushka@0405","pet_adoption_db");

if($conn->connect_error){
die("Connection Failed: " . $conn->connect_error);
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$amount = $_POST['amount'];
$type = $_POST['type'];
$message = $_POST['message'];

$sql = "INSERT INTO donations(fullname,email,amount,type,message)
VALUES('$fullname','$email','$amount','$type','$message')";

if($conn->query($sql) === TRUE){

echo "<h2>❤️ Thank you for your donation!</h2>";
echo "<p>Dear <b>$fullname</b>, your support helps us care for animals.</p>";
echo "<br><a href='donate.html'>Back to Donation Page</a>";

}
else{

echo "Error: " . $conn->error;

}

}

$conn->close();

?>