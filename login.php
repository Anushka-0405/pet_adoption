 <!-- <?php

$conn = new mysqli("localhost", "root", "Anushka@0405", "Pet_adoption_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {

    header("Location: index.html");

} else {

    echo "Invalid login";

}

$conn->close();

?> -->


<?php
session_start();

$conn = new mysqli("localhost","root","Anushka@0405","Pet_adoption_db");

if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if($result->num_rows > 0){

    $row = $result->fetch_assoc();

    $_SESSION['user_name'] = $row['name'];

    header("Location: dashboard.php");
}
else{
    echo "Invalid Login";
}
?> -->
<?php
session_start();

$conn = new mysqli("localhost","root","Anushka@0405","Pet_adoption_db");

if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if($result->num_rows > 0){

    $row = $result->fetch_assoc();

    $_SESSION['user_name'] = $row['name'];

    header("Location: index.php");   // go to home page dashboard
    exit();

}
else{
    echo "Invalid Login";
}

$conn->close();
?>