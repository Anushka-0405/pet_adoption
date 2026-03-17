<?php
session_start();

if(isset($_SESSION['admin'])){
echo '<a href="admin_dashboard.php" class="dashboard-btn">Go to Dashboard</a>';
}


if(isset($_SESSION['admin'])){
echo '<a href="index.html" class="home-btn">Go to Home</a>';
}

$conn = new mysqli("localhost","root","Anushka@0405","Pet_adoption_db");

if($conn->connect_error){
die("Connection Failed: ".$conn->connect_error);
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

$username=$_POST['username'];
$password=$_POST['password'];

$sql="SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result=$conn->query($sql);

if($result->num_rows>0){

$_SESSION['admin']=$username;

header("Location: insert_pet.php");
exit();

}else{
$error="Invalid Username or Password";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>

body{
font-family: Arial, Helvetica, sans-serif;
margin:0;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background-image:url("https://wallpapers.com/images/hd/pets-pictures-mnv1zcv9ij7dq136.jpg");
background-size:cover;
background-position:center;
}

.login-box{
width:350px;
background:white;
padding:35px;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,0.3);
text-align:center;
}

h2{
margin-bottom:20px;
color:#333;
}

input{
width:100%;
padding:12px;
margin:10px 0;
border-radius:6px;
border:1px solid #ccc;
font-size:14px;
}

input:focus{
border-color:#4CAF50;
outline:none;
}

button{
width:100%;
padding:12px;
background:#4CAF50;
color:white;
border:none;
border-radius:6px;
font-size:16px;
cursor:pointer;
margin-top:10px;
}

button:hover{
background:#43a047;
}

.error{
color:red;
font-size:14px;
margin-bottom:10px;
}


.dashboard-btn{
position:fixed;
top:20px;
right:20px;
background:#2196F3;
color:white;
padding:10px 18px;
text-decoration:none;
border-radius:6px;
font-weight:bold;
box-shadow:0 4px 10px rgba(0,0,0,0.3);
z-index:1000;
}

.dashboard-btn:hover{
background:#1976D2;
}


.home-btn{
position:fixed;
top:70px;
right:20px;
background:#2196F3;
color:white;
padding:10px 18px;
text-decoration:none;
border-radius:6px;
font-weight:bold;
box-shadow:0 4px 10px rgba(0,0,0,0.3);
z-index:1000;
}

.home-btn:hover{
background:#1976D2;
}

</style>

</head>

<body>

<div class="login-box">

<h2>🐾 Admin Login</h2>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Login</button>

</form>

</div>

</body>
</html>