<?php
require_once APP_ROOT . '/core/Database.php';
$db = new Database();

if (!isset($_GET['id'])) {
    die("User ID missing");
}
$id = intval($_GET['id']);

// Fetch user
$db->query("SELECT * FROM users WHERE id = :id");
$db->bind(':id', $id);
$user = $db->single();

if (!$user) {
    die("User not found.");
}

// Handle POST update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role  = $_POST['role'];
    $phone = trim($_POST['phone']);
    $profile_image = trim($_POST['profile_image']); // URL input

    // Update user
    $db->query("UPDATE users 
                SET name = :name, email = :email, role = :role, phone = :phone, profile_image = :profile_image 
                WHERE id = :id");
    $db->bind(':name', $name);
    $db->bind(':email', $email);
    $db->bind(':role', $role);
    $db->bind(':phone', $phone);
    $db->bind(':profile_image', $profile_image);
    $db->bind(':id', $id);
    $db->execute();

    // Redirect to admin dashboard
    header("Location: /admin/dashboard");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f5f7fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 400px; }
        .card h1 { margin: 0 0 20px; font-size: 22px; text-align: center; color: #333; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; color: #555; }
        input, select { width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px; }
        input:focus, select:focus { border-color: #007bff; outline: none; }
        .btn { width: 100%; padding: 12px; background: #007bff; color: #fff; font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        .back-link { display: block; text-align: center; margin-top: 15px; font-size: 14px; color: #007bff; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h1><i class="fas fa-user-edit"></i> Edit User</h1>
        <form method="POST">
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user->name) ?>" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user->email) ?>" required>
            </div>
            <div class="form-group">
                <label>Phone:</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($user->phone) ?>">
            </div>
            <div class="form-group">
                <label>Profile Image URL:</label>
                <input type="text" name="profile_image" value="<?= htmlspecialchars($user->profile_image) ?>">
                <?php if(!empty($user->profile_image)): ?>
                    <img src="<?= htmlspecialchars($user->profile_image) ?>" alt="Profile Image" style="width:80px; margin-top:5px;">
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Role:</label>
                <select name="role">
                    <option value="admin" <?= $user->role == 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="agent" <?= $user->role == 'agent' ? 'selected' : '' ?>>Agent</option>
                    <option value="user" <?= $user->role == 'user' ? 'selected' : '' ?>>User</option>
                </select>
            </div>
            <button type="submit" class="btn">Update</button>
        </form>
        <a href="/admin/dashboard" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
</body>
</html>
