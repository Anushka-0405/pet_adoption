<?php
// header("Location: success.html");
$conn = new mysqli("localhost","root","Anushka@0405","Pet_adoption_db");

if($conn->connect_error){
die("Connection Failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contact_messages(name,email,message)
VALUES('$name','$email','$message')";

if($conn->query($sql) === TRUE){

echo "<h2>✅ Message Saved Successfully!</h2>";
echo "<p>Thank you <b>$name</b>. Your message has been received.</p>";
echo "<a href='contact.html'>Send Another Message</a>";

}
else{
echo "Error: " . $conn->error;
}

$conn->close();

?>