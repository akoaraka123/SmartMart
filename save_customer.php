<?php
require 'vendor/autoload.php'; // Load MongoDB library

use MongoDB\Client;

// Create MongoDB client
$client = new Client("mongodb://localhost:27017");

// Connect to SMARTMART database and Costumers collection
$database = $client->SMARTMART;
$collection = $database->Costumers;

// Receive form data safely
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';
$membership = $_POST['membership'] ?? '';
$points = $_POST['loyaltyPoints'] ?? 0;

// Convert empty points to 0
if ($points === "" || $points === null) {
    $points = 0;
}

// Insert into MongoDB
$collection->insertOne([
    "name" => $name,
    "email" => $email,
    "address" => $address,
    "membership" => $membership,
    "loyaltyPoints" => intval($points)
]);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Registration Success</title>
<style>
body {
    font-family: Arial;
    background-color: #f5f5f5;
    margin: 0;
    padding: 20px;
}

.container {
    width: 600px;
    margin: 50px auto;
    background-color: white;
    padding: 30px;
    border: 2px solid #4CAF50;
    text-align: center;
}

h2 {
    color: #4CAF50;
    margin-bottom: 25px;
}

.info {
    text-align: left;
    margin: 15px 0;
    padding: 10px;
    background-color: #f9f9f9;
    border-left: 3px solid #4CAF50;
}

.info strong {
    color: #333;
}

a {
    display: inline-block;
    margin-top: 25px;
    padding: 10px 20px;
    background-color: #2196F3;
    color: white;
    text-decoration: none;
    border: 1px solid #1976D2;
}

a:hover {
    background-color: #1976D2;
}
</style>
</head>
<body>
<div class="container">
    <h2>Registration Successful!</h2>
    
    <div class="info">
        <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
    </div>
    
    <div class="info">
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    </div>
    
    <div class="info">
        <p><strong>Address:</strong> <?php echo htmlspecialchars($address); ?></p>
    </div>
    
    <div class="info">
        <p><strong>Membership:</strong> <?php echo htmlspecialchars($membership); ?></p>
    </div>
    
    <div class="info">
        <p><strong>Loyalty Points:</strong> <?php echo htmlspecialchars($points); ?></p>
    </div>

    <a href="register.php">Back to Registration</a>
</div>
</body>
</html>
