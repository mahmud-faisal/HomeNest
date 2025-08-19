<?php
require_once APP_ROOT . '/core/Database.php';
$db = new Database();

if (!isset($_GET['id'])) {
    die("Property ID missing");
}
$id = intval($_GET['id']);

// Fetch property
$db->query("SELECT * FROM properties WHERE pts_id = :id");
$db->bind(':id', $id);
$property = $db->single();

if (!$property) {
    die("Property not found.");
}

// Handle delete request
if (isset($_POST['delete'])) {
    $db->query("DELETE FROM properties WHERE pts_id = :id");
    $db->bind(':id', $id);
    $db->execute();

    header("Location: /admin/dashboard");
    exit;
}

// Handle update request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete'])) {
    $db->query("UPDATE properties SET
        pts_name=:name, pts_address=:address, pts_type=:type,
        pts_bed=:bed, pts_bath=:bath, pts_size=:size, pts_price=:price,
        last_visited=:lastVisited, pts_image=:image, ag_id=:agId, ag_name=:agName,
        cur_status=:status
        WHERE pts_id=:id");

    $db->bind(':name', $_POST['pts_name']);
    $db->bind(':address', $_POST['pts_address']);
    $db->bind(':type', $_POST['pts_type']);
    $db->bind(':bed', intval($_POST['pts_bed']));
    $db->bind(':bath', intval($_POST['pts_bath']));
    $db->bind(':size', $_POST['pts_size']);
    $db->bind(':price', $_POST['pts_price']);
    $db->bind(':lastVisited', $_POST['last_visited']);
    $db->bind(':image', $_POST['pts_image']);
    $db->bind(':agId', intval($_POST['ag_id']));
    $db->bind(':agName', $_POST['ag_name']);
    $db->bind(':status', $_POST['cur_status']);
    $db->bind(':id', $id);

    $db->execute();
    header("Location: /admin/dashboard");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Property</title>
<style>
    body { font-family: 'Segoe UI', sans-serif; background:#f5f7fa; display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0;}
    .card { background:#fff; padding:30px; border-radius:15px; box-shadow:0 4px 12px rgba(0,0,0,0.1); width:500px; }
    .card h1 { margin:0 0 20px; font-size:22px; text-align:center; color:#333; }
    .form-group { margin-bottom:15px; }
    label { display:block; font-weight:600; margin-bottom:5px; color:#555; }
    input, select { width:100%; padding:10px; border:1px solid #ccc; border-radius:8px; font-size:14px; }
    .btn { width:100%; padding:12px; background:#007bff; color:#fff; font-size:16px; font-weight:600; border:none; border-radius:8px; cursor:pointer; margin-bottom:10px; }
    .btn:hover { background:#0056b3; }
    .btn-delete { background:#dc3545; }
    .btn-delete:hover { background:#a71d2a; }
    .back-link { display:block; text-align:center; margin-top:10px; font-size:14px; color:#007bff; text-decoration:none; }
</style>
</head>
<body>
<div class="card">
    <h1>Edit Property</h1>
    <form method="POST">
        <input type="hidden" name="pts_id" value="<?= $property->pts_id ?>">
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="pts_name" value="<?= htmlspecialchars($property->pts_name) ?>" required>
        </div>
        <div class="form-group">
            <label>Address:</label>
            <input type="text" name="pts_address" value="<?= htmlspecialchars($property->pts_address) ?>" required>
        </div>
        <div class="form-group">
            <label>Type:</label>
            <input type="text" name="pts_type" value="<?= htmlspecialchars($property->pts_type) ?>">
        </div>
        <div class="form-group">
            <label>Beds:</label>
            <input type="number" name="pts_bed" value="<?= $property->pts_bed ?>">
        </div>
        <div class="form-group">
            <label>Baths:</label>
            <input type="number" name="pts_bath" value="<?= $property->pts_bath ?>">
        </div>
        <div class="form-group">
            <label>Size:</label>
            <input type="text" name="pts_size" value="<?= htmlspecialchars($property->pts_size) ?>">
        </div>
        <div class="form-group">
            <label>Price:</label>
            <input type="text" name="pts_price" value="<?= htmlspecialchars($property->pts_price) ?>">
        </div>
        <div class="form-group">
            <label>Last Visited:</label>
            <input type="text" name="last_visited" value="<?= htmlspecialchars($property->last_visited) ?>">
        </div>
        <div class="form-group">
            <label>Image Link:</label>
            <input type="text" name="pts_image" value="<?= htmlspecialchars($property->pts_image) ?>">
        </div>
        <div class="form-group">
            <label>Agent ID:</label>
            <input type="number" name="ag_id" value="<?= $property->ag_id ?>">
        </div>
        <div class="form-group">
            <label>Agent Name:</label>
            <input type="text" name="ag_name" value="<?= htmlspecialchars($property->ag_name) ?>">
        </div>
        <div class="form-group">
            <label>Status:</label>
            <select name="cur_status">
                <option value="active" <?= $property->cur_status=='active'?'selected':'' ?>>Active</option>
                <option value="pending" <?= $property->cur_status=='pending'?'selected':'' ?>>Pending</option>
                <option value="sold" <?= $property->cur_status=='sold'?'selected':'' ?>>Sold</option>
            </select>
        </div>
        <button type="submit" class="btn">Update Property</button>
    </form>
    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this property?');">
        <input type="hidden" name="pts_id" value="<?= $property->pts_id ?>">
        <button type="submit" name="delete" class="btn btn-delete">Delete Property</button>
    </form>
    <a href="/admin/dashboard" class="back-link">Back to Dashboard</a>
</div>
</body>
</html>
