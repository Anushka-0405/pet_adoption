<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: admin_login.php");
exit();
}

$conn = new mysqli("localhost","root","Anushka@0405","Pet_adoption_db");

if($conn->connect_error){
die("Connection Failed: ".$conn->connect_error);
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

$pet_name = $_POST['pet_name'];
$pet_type = $_POST['pet_type'];
$age = $_POST['age'];
$breed = $_POST['breed'];
$description = $_POST['description'];

$image = $_FILES['image']['name'];
$temp = $_FILES['image']['tmp_name'];

move_uploaded_file($temp,"pet_images/".$image);

$sql="INSERT INTO pets(pet_name,pet_type,age,breed,description,image)
VALUES('$pet_name','$pet_type','$age','$breed','$description','$image')";

if($conn->query($sql)==TRUE){
$message="🐾 Pet Added Successfully!";
}else{
$message="Error: ".$conn->error;
}

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Add Pet</title>

<style>

body{
font-family: Arial;
margin:0;
background-image:url("https://wallpapers.com/images/hd/pets-pictures-mnv1zcv9ij7dq136.jpg");
background-size:cover;
background-position:center;
}

.container{
width:500px;
margin:60px auto;
background:white;
padding:35px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

h2{
text-align:center;
margin-bottom:20px;
}

label{
font-weight:bold;
display:block;
margin-top:12px;
}

input,select,textarea{
width:100%;
padding:10px;
margin-top:5px;
border-radius:6px;
border:1px solid #ccc;
}

textarea{
height:80px;
}

button{
width:100%;
padding:12px;
margin-top:20px;
background:#4CAF50;
color:white;
border:none;
border-radius:6px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#43a047;
}

.success{
text-align:center;
color:green;
font-weight:bold;
margin-bottom:10px;
}

.top-menu{
position:absolute;
top:20px;
right:20px;
}

.top-menu a{
text-decoration:none;
background:#333;
color:white;
padding:10px 15px;
border-radius:5px;
margin-left:10px;
}

</style>

</head>

<body>

<div class="top-menu">
<a href="admin_dashboard.php">Dashboard</a>
<a href="logout.php">Logout</a>
</div>

<div class="container">

<h2>🐶 Add New Pet</h2>

<?php
if(isset($message)){
echo "<p class='success'>$message</p>";
}
?>

<form method="POST" enctype="multipart/form-data">

<label>Pet Name</label>
<input type="text" name="pet_name" required>

<label>Pet Type</label>
<select name="pet_type">
<option>Dog</option>
<option>Cat</option>
<option>Rabbit</option>
<option>Bird</option>
</select>

<label>Age</label>
<input type="number" name="age">

<label>Breed</label>
<input type="text" name="breed">

<label>Description</label>
<textarea name="description"></textarea>

<label>Pet Image</label>
<input type="file" name="image" required>

<button type="submit">Add Pet</button>

</form>

</div>

</body>
</html>