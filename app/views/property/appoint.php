<?php
require_once APP_ROOT . '/core/Database.php';

$db = new Database();
$error = '';
$success = '';

// Get property ID from URL
$property_id = $_GET['pts_id'] ?? null;

if (!$property_id) {
    $error = "Invalid property selected.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $property_id) {
    $name = trim($_POST['apt_u_name']);
    $phone = trim($_POST['apt_phone']);
    $message = trim($_POST['apt_message']);
    $time = trim($_POST['apt_time']);
    $date = trim($_POST['apt_date']);

    // Basic validation
    if (empty($name) || empty($phone) || empty($time) || empty($date)) {
        $error = "Please fill in all required fields.";
    } else {
        // Insert appointment - CORRECTED column order to match table structure
        $db->query("INSERT INTO appointment 
            (apt_pts_id, apt_u_name, apt_phone, apt_message, apt_time, apt_date, apt_status, apt_agent_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $db->execute([$property_id, $name, $phone, $message, $time, $date, "Pending", 0]);

        $success = "Your appointment has been submitted successfully!";
        header("Location: /properties");
        exit(); // Always add exit after header redirect
    }
}
?>

<style>
.appointment-container {
    max-width: 500px;
    margin: 50px auto;
    padding: 30px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
}

.appointment-container h1 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
    font-size: 24px;
}

.alert {
    padding: 10px 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    font-size: 14px;
}

.alert-error {
    background-color: #f8d7da;
    color: #721c24;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
}

.appointment-form .form-group {
    margin-bottom: 15px;
}

.appointment-form label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #555;
}

.appointment-form input[type="text"],
.appointment-form input[type="date"],
.appointment-form input[type="time"],
.appointment-form textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    box-sizing: border-box;
    transition: 0.3s border-color;
}

.appointment-form input:focus,
.appointment-form textarea:focus {
    border-color: #007bff;
    outline: none;
}

.appointment-form textarea {
    resize: vertical;
    min-height: 80px;
}

.appointment-form button.btn {
    width: 100%;
    padding: 12px;
    background-color: #007bff;
    color: white;
    border: none;
    font-size: 16px;
    font-weight: bold;
    border-radius: 5px;
    cursor: pointer;
}

.appointment-form button.btn:hover {
    background-color: #0056b3;
}
</style>

<div class="appointment-container">
    <h1>Book an Appointment</h1>

    <?php if(!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if(!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" class="appointment-form">
        <div class="form-group">
            <label>Name *</label>
            <input type="text" name="apt_u_name" required>
        </div>
        <div class="form-group">
            <label>Phone *</label>
            <input type="text" name="apt_phone" required>
        </div>
        <div class="form-group">
            <label>Message</label>
            <textarea name="apt_message"></textarea>
        </div>
        <div class="form-group">
            <label>Date *</label>
            <input type="date" name="apt_date" required>
        </div>
        <div class="form-group">
            <label>Time *</label>
            <input type="time" name="apt_time" required>
        </div>
        <button type="submit" class="btn">Submit Appointment</button>
    </form>
</div>