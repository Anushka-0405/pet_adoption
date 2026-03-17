<?php
$conn = new mysqli("localhost","root","Anushka@0405","Pet_adoption_db");

if($conn->connect_error){
die("Connection Failed: ".$conn->connect_error);
}

$sql="SELECT * FROM adoption";
$result=$conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Adoption Requests</title>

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

</style>
</head>

<body>

<h2>Adoption Requests</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Pet</th>
<th>Reason</th>
<th>Experience</th>
</tr>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

echo "<tr>
<td>".$row['id']."</td>
<td>".$row['full_name']."</td>
<td>".$row['email']."</td>
<td>".$row['phone']."</td>
<td>".$row['pet']."</td>
<td>".$row['reason']."</td>
<td>".$row['experience']."</td>
</tr>";

}

}
?>

</table>

</body>
</html>