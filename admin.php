<?php

// MySQL connection
$conn = new mysqli("localhost", "root", "Anushka@0405", "Pet_adoption_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch users
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel - Registered Users</title>

<style>
body{
font-family: Arial;
background:#f4f4f4;
}

table{
width:80%;
margin:auto;
border-collapse:collapse;
background:white;
}

th,td{
padding:10px;
border:1px solid #ccc;
text-align:center;
}

th{
background:#6ec1e4;
color:white;
}

h2{
text-align:center;
margin:20px;
}

</style>

</head>

<body>

<h2>Registered Users - Pet Adoption System</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Password</th>
</tr>

<?php

if ($result->num_rows > 0) {

while($row = $result->fetch_assoc()) {

echo "<tr>";
echo "<td>".$row["id"]."</td>";
echo "<td>".$row["name"]."</td>";
echo "<td>".$row["email"]."</td>";
echo "<td>".$row["phone"]."</td>";
echo "<td>".$row["password"]."</td>";
echo "</tr>";

}

} else {

echo "<tr><td colspan='5'>No users found</td></tr>";

}

$conn->close();

?>

</table>

</body>
</html>