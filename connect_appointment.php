print_r($_POST);
<?php
$conn = new mysqli("localhost","root","Anushka@0405","Pet_adoption_db");

if($conn->connect_error){
die("Connection Failed");
}

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$type = $_POST['type'];
$date = $_POST['date'];
$time = $_POST['time'];
$notes = $_POST['notes'];

$sql = "INSERT INTO appointments(fullname,email,phone,type,date,time,notes)
VALUES('$fullname','$email','$phone','$type','$date','$time','$notes')";

if($conn->query($sql) === TRUE){

echo "<h2>✅ Appointment Scheduled Successfully!</h2>";
echo "<p>Thank you <b>$fullname</b>. Your appointment has been booked.</p>";
echo "<p>Date: $date</p>";
echo "<p>Time: $time</p>";
echo "<a href='appointment.html'>Book Another Appointment</a>";

}
else{
echo "Error: ".$conn->error;
}

$conn->close();

?>