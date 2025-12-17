<?php
require 'config.php';

// Fetch data safely
$residents = $conn->query("SELECT * FROM residents ORDER BY id ASC");
$announcements = $conn->query("SELECT * FROM announcements ORDER BY id DESC");

// Count summaries
$residentCount = $conn->query("SELECT COUNT(*) AS total FROM residents")->fetch_assoc()['total'];
$seniorCount = $conn->query("SELECT COUNT(*) AS total FROM residents WHERE age >= 60")->fetch_assoc()['total'];
$announcementCount = $conn->query("SELECT COUNT(*) AS total FROM announcements")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Barangay Portal Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; background:#f4f6f8; margin:0; padding:20px; }
        h1 { text-align:center; }
        .stats { display:flex; gap:20px; justify-content:center; margin-bottom:30px; }
        .card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.1); min-width:200px; text-align:center; }
        table { width:100%; border-collapse:collapse; margin-top:10px; background:#fff; }
        th, td { padding:10px; border:1px solid #ddd; text-align:left; }
        th { background:#2c3e50; color:#fff; }
        tr:nth-child(even) { background:#f9f9f9; }
        tr.senior { background:#ffe5e5 !important; }
        a.button { display:inline-block; margin:10px 0; padding:8px 12px; background:#3498db; color:#fff; text-decoration:none; border-radius:4px; }
        a.button:hover { background:#2980b9; }
        .actions a { margin-right:8px; color:#3498db; text-decoration:none; }
        .actions a.delete { color:#e74c3c; }
        .section { margin-bottom:40px; }
    </style>
</head>
<body>

<h1>Barangay Portal Dashboard</h1>

<!-- Summary Cards -->
<div class="stats">
    <div class="card">
        <h3>Total Residents</h3>
        <h2><?= $residentCount ?></h2>
    </div>
    <div class="card">
        <h3>Senior Citizens</h3>
        <h2><?= $seniorCount ?></h2>
    </div>
    <div class="card">
        <h3>Announcements</h3>
        <h2><?= $announcementCount ?></h2>
    </div>
</div>

<!-- Residents Section -->
<div class="section">
    <h2>Residents</h2>
    <a class="button" href="add_resident.php">+ Add New Resident</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Barangay</th>
            <th>Actions</th>
        </tr>
        <?php while($r = $residents->fetch_assoc()): ?>
        <tr class="<?= ($r['age'] >= 60) ? 'senior' : '' ?>">
            <td><?= htmlspecialchars($r['id']) ?></td>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><?= htmlspecialchars($r['age']) ?></td>
            <td><?= htmlspecialchars($r['barangay']) ?></td>
            <td class="actions">
                <a href="edit_resident.php?id=<?= $r['id'] ?>">Edit</a>
                <a class="delete" href="delete_resident.php?id=<?= $r['id'] ?>" onclick="return confirm('Delete this resident?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- Announcements Section -->
<div class="section">
    <h2>Announcements / Events</h2>
    <a class="button" href="add_announcement.php">+ Add New Announcement</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        <?php while($a = $announcements->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($a['id']) ?></td>
            <td><?= htmlspecialchars($a['title']) ?></td>
            <td><?= htmlspecialchars($a['description']) ?></td>
            <td><?= htmlspecialchars($a['date']) ?></td>
            <td class="actions">
                <a href="edit_announcement.php?id=<?= $a['id'] ?>">Edit</a>
                <a class="delete" href="delete_announcement.php?id=<?= $a['id'] ?>" onclick="return confirm('Delete this announcement?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>