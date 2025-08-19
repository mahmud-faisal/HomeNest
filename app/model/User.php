<?php
class User {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    // Register user
    public function register($data) {
        $this->db->query('INSERT INTO users (name, email, phone, password, role) VALUES (:name, :email, :phone, :password, :role)');
        
        // Bind values
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':role', 'user');
        
        // Execute
        return $this->db->execute();
    }
    
    // Find user by email
    public function getUserByEmail($email) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);
        
        return $this->db->single();
    }
    //Get all user
    // In your User model (app/models/User.php)
public function getAllUsers() {
    $this->db->query('SELECT * FROM users');
    return $this->db->resultSet(); // Assuming your Database class has resultSet() method
}


    //
     public function updateRememberToken($userId, $token, $expires) {
        $this->db->query('UPDATE users SET remember_token = :token, remember_expires = :expires WHERE id = :id');
        $this->db->bind(':token', $token);
        $this->db->bind(':expires', $expires);
        $this->db->bind(':id', $userId);
        return $this->db->execute();
    }
    
    public function setResetToken($userId, $token, $expires) {
        $this->db->query('UPDATE users SET reset_token = :token, reset_expires = :expires WHERE id = :id');
        $this->db->bind(':token', $token);
        $this->db->bind(':expires', $expires);
        $this->db->bind(':id', $userId);
        return $this->db->execute();
    }
    
    public function clearResetToken($userId) {
        $this->db->query('UPDATE users SET reset_token = NULL, reset_expires = NULL WHERE id = :id');
        $this->db->bind(':id', $userId);
        return $this->db->execute();
    }
}