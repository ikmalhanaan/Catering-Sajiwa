<?php 
    include('../config/constants.php'); 
    include('login-check.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin.css"> <!-- Link ke file CSS -->
    <style>
        /* Gaya CSS untuk memperbesar tampilan jam */
        #current-time {
            font-size: 2em; /* Ukuran font jam */
            font-weight: bold; /* Membuat font menjadi tebal */
            color: #333; /* Warna teks */
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Menu Section -->
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a class="clickable" href="index.php"><i class="fas fa-home"></i>Home</a></li>
                <li><a class="clickable" href="Manage-admin.php"><i class="fas fa-user-shield"></i>Admin</a></li>
                <li><a class="clickable" href="Manage-category.php"><i class="fas fa-th-list"></i>Category</a></li>
                <li><a class="clickable" href="Manage-food.php"><i class="fas fa-utensils"></i>Food</a></li>
                <li><a class="clickable" href="Manage-order.php"><i class="fas fa-shopping-cart"></i>Order</a></li>
                <li><a class="clickable" href="admin-chat.php"><i class="fas fa-comments"></i> Admin Chat</a></li>  
                <li><a class="clickable" href="login.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
                
            </ul>
        </div>
        
        <script>
    // Ambil semua elemen item menu
    const menuItems = document.querySelectorAll('.sidebar ul li');

    // Fungsi untuk mengatur item aktif
    function setActiveItem() {
        const activeItem = localStorage.getItem('activeMenuItem');
        if (activeItem) {
            menuItems.forEach(item => {
                const link = item.querySelector('a');
                if (link.href === activeItem) {
                    item.classList.add('active');
                }
            });
        }
    }

    // Set item aktif saat halaman dimuat
    setActiveItem();

    // Tambahkan event listener untuk setiap item
    menuItems.forEach(item => {
        const link = item.querySelector('a');

        item.addEventListener('click', function(event) {
            // Menghapus kelas 'active' dari semua item
            menuItems.forEach(i => i.classList.remove('active'));
            // Menambahkan kelas 'active' ke item yang diklik
            item.classList.add('active');

            // Simpan URL item aktif di localStorage
            localStorage.setItem('activeMenuItem', link.href);

            // Mengalihkan ke URL yang dituju
            window.location.href = link.href; // Mengalihkan ke URL yang dituju
        });
    });
</script>