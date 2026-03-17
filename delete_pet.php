<?php
$conn = new mysqli("localhost","root","Anushka@0405","Pet_adoption_db");

if($conn->connect_error){
die("Connection Failed: ".$conn->connect_error);
}

if(isset($_GET['delete'])){

$id=$_GET['delete'];

$conn->query("DELETE FROM pets WHERE id=$id");

header("Location: delete_pet.php");

}

$result=$conn->query("SELECT * FROM pets");
?>

<!DOCTYPE html>
<html>
<head>
<title>Delete Pets</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
margin:0;
}

h2{
text-align:center;
padding:20px;
}

table{
width:90%;
margin:auto;
border-collapse:collapse;
background:white;
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

th,td{
padding:12px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#4CAF50;
color:white;
}

.delete-btn{
background:red;
color:white;
padding:6px 12px;
text-decoration:none;
border-radius:4px;
}

.delete-btn:hover{
background:darkred;
}

</style>
</head>

<body>

<h2>Delete Pets</h2>

<table>

<tr>
<th>ID</th>
<th>Pet Name</th>
<th>Type</th>
<th>Age</th>
<th>Breed</th>
<th>Action</th>
</tr>

<?php

while($row=$result->fetch_assoc()){

echo "<tr>
<td>".$row['id']."</td>
<td>".$row['pet_name']."</td>
<td>".$row['pet_type']."</td>
<td>".$row['age']."</td>
<td>".$row['breed']."</td>
<td><a class='delete-btn' href='delete_pet.php?delete=".$row['id']."'>Delete</a></td>
</tr>";

}

?>

</table>

</body>
</html>