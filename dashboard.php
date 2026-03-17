<?php
session_start();

if(!isset($_SESSION['user_name'])){
    header("Location: login.html");
}

?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>

<style>

body{
font-family: Arial;
background:#f4f4f4;
text-align:center;
}

.dashboard{
margin-top:100px;
}

button{
padding:10px 20px;
background:#6ec1e4;
border:none;
color:white;
font-size:16px;
cursor:pointer;
}

</style>

</head>

<body>

<div class="dashboard">

<h1>Welcome <?php echo $_SESSION['user_name']; ?> 🐾</h1>

<p>You are successfully logged in.</p>

<a href="adoption_form.php">
<button>Adopt a Pet</button>
</a>

<br><br>

<a href="logout.php">
<button>Logout</button>
</a>

</div>

</body>
</html>