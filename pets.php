<?php
$conn = new mysqli("localhost","root","Anushka@0405","Pet_adoption_db");

if($conn->connect_error){
die("Connection Failed: ".$conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pets - Pet Adoption</title>
<link rel="stylesheet" href="pets-style.css">
</head>

<body>

<!-- Header -->
<header class="topbar">
<div class="logo">🐾 Pet Adoption</div>
<nav>
<a href="index.html">Home</a>
<a href="about.html">About</a>
<a href="pets.php" class="active">Pets</a>
<a href="contact.html">Contact</a>
</nav>
</header>

<!-- Pets Section -->
<section class="pets-section">

<div class="section-title">
<h1>Available Pets for Adoption</h1>
<p>Choose a friend who needs a loving home.</p>
</div>

<div class="pet-grid">

<?php

$sql = "SELECT * FROM pets";
$result = $conn->query($sql);

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){
?>

<div class="pet-card">

<img src="pet_images/<?php echo $row['image']; ?>" alt="pet">

<h3><?php echo $row['pet_name']; ?></h3>

<p>Type: <?php echo $row['pet_type']; ?></p>

<p>Age: <?php echo $row['age']; ?> years</p>

<p>Breed: <?php echo $row['breed']; ?></p>

<p><?php echo $row['description']; ?></p>

<a class="btn" href="adoption.html">Adopt Now</a>

</div>

<?php
}

}
else{
echo "<p>No pets available right now.</p>";
}

$conn->close();

?>

</div>

</section>

</body>
</html>