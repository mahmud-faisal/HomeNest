<?php
// Database connection
$host = "localhost";
$dbname = "real_estate";
$username = "root";   // change if needed
$password = ""; 
    // change if needed

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Sample data
    $name = "Agent 4";
    $email = "haha@agent4.com";
    $passwordHash = password_hash("agent4password", PASSWORD_DEFAULT);
    $phone = "1234567890";
    $role = "agent"; // can be 'admin','agent','user'
    $profileImage = "https://randomuser.me/api/portraits/women/30.jpg"; // image link

// Insert query
$sql = "INSERT INTO users (name, email, password, phone, role, profile_image) 
        VALUES (:name, :email, :password, :phone, :role, :profile_image)";
$stmt = $pdo->prepare($sql);

// Bind values
$stmt->bindParam(':name', $name);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':password', $passwordHash);
$stmt->bindParam(':phone', $phone);
$stmt->bindParam(':role', $role);
$stmt->bindParam(':profile_image', $profileImage);

// Execute
$stmt->execute();

    echo "User inserted successfully. ID: " . $pdo->lastInsertId();
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
