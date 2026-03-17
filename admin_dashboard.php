<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: admin_login.php");
exit();
}

$conn = new mysqli("localhost","root","Anushka@0405","Pet_adoption_db");

$pet_count = $conn->query("SELECT * FROM pets")->num_rows;
$user_count = $conn->query("SELECT * FROM users")->num_rows;
$adoption_count = $conn->query("SELECT * FROM adoption")->num_rows;
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>

body{
font-family: Arial;
margin:0;
background:#f4f6f9;
}

.header{
background:#333;
color:white;
padding:15px;
text-align:center;
font-size:22px;
}

.container{
width:90%;
margin:auto;
margin-top:30px;
}

.cards{
display:flex;
gap:20px;
flex-wrap:wrap;
}

.card{
flex:1;
min-width:200px;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
text-align:center;
}

.card h3{
margin:10px 0;
}

.card span{
font-size:28px;
color:#4CAF50;
}

.menu{
margin-top:30px;
display:flex;
gap:15px;
flex-wrap:wrap;
}

.menu a{
text-decoration:none;
background:#4CAF50;
color:white;
padding:12px 20px;
border-radius:6px;
}

.menu a:hover{
background:#43a047;
}

</style>

</head>

<body>

<div class="header">
🐾 Pet Adoption Admin Dashboard
</div>

<div class="container">

<div class="cards">

<div class="card">
<h3>Total Pets</h3>
<span><?php echo $pet_count; ?></span>
</div>

<div class="card">
<h3>Total Users</h3>
<span><?php echo $user_count; ?></span>
</div>

<div class="card">
<h3>Adoption Requests</h3>
<span><?php echo $adoption_count; ?></span>
</div>

</div>

<div class="menu">

<a href="insert_pet.php">🐶 Add Pets</a>

<a href="view_adoptions.php">📋 View Adoption Requests</a>

<a href="admin.php">👥 View Users</a>

<a href="delete_pet.php">🗑 Delete Pets</a>

<a href="logout.php">🚪 Logout</a>

</div>

</div>

</body>
</html>