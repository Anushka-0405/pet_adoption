<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve the form data using the $_POST superglobal
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);

        // Display the captured data
        echo "<h3>Submitted Data:</h3>";
        echo "Name: " . $email . "<br>";
        echo "Email: " . $password . "<br>";
        
        // Further processing can be done here (e.g., saving to a database)
    }
    ?>