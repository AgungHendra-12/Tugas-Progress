<?php
    session_start();
    if (!isset($_SESSION['auth']) || $_SESSION['auth'] !== true) {
        header('Location: index.php?auth=forbidden');
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body class="Admin-body">
    <div class="container shadow">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark mt-5">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Admin</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link menu-home" href="home.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link menu-kategori" href="kategori.php">Kategori</a></li>
                        <li class="nav-item"><a class="nav-link menu-brand" href="brand.php">Brand</a></li>
                    </ul>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </nav>
    </div>