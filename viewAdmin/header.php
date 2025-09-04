<?php
ob_start();
    session_start();
    include "../koneksi.php";
    if(empty($_SESSION['username'])){
            header("Location: ../auth/login.php");
    }
?>
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
    <!-- Bootstrap 5.0.2 Bundle JS (WAJIB untuk dropdown/collapse) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome (Ikon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #343a40;
            color: white;
            padding: 20px;
            position: fixed;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 10px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            margin-left: 250px;
            flex-grow: 1;
            padding: 20px;
        }
        
        .header {
        display: flex;
        align-items: center;
        background-color: rgb(237, 239, 244);
        padding: 15px;
        position: fixed;
        top: 0;
        left: 250px;
        right: 0;
        z-index: 1000;
        }

        .logout-button {
        display: flex;
        align-items: center;
        background-color: red;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        margin-top: 20px;
        font-size: 16px;
        transition: background-color 0.3s;
        }

        .logout-button i {
            margin-right: 8px;
            color: white;
        }

        .logout-button:hover {
            background-color: darkred;
        }

    </style>
</head>
<body>

    <?php include "sidebar.php";?>

