<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Management System</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php if(isset($_SESSION['user_id'])): ?>
<nav class="navbar">
    <div class="container">
        <a href="index.php?page=dashboard" class="navbar-brand">PMS</a>
        <ul class="nav-links">
            <li><a href="index.php?page=dashboard" class="nav-link">Dashboard</a></li>
            <li><a href="index.php?page=inventory" class="nav-link">Inventory</a></li>
            <li><a href="index.php?page=pos" class="nav-link">POS</a></li>
            <li><a href="index.php?action=logout" class="nav-link" style="color: var(--error-color);">Logout</a></li>
        </ul>
    </div>
</nav>
<?php endif; ?>

<main class="container">
