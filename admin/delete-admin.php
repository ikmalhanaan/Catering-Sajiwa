<?php

    include('../config/constants.php');
    $id = $_GET['id'];

    $sql = "DELETE FROM  tbl_admin WHERE id=$id";

    $res = mysqli_query($conn, $sql);

    if($res==TRUE)
    {
        $_SESSION['delete'] = "<div class='success'>Admin Deleted Successfully.<div>";
        header('location:'.SITEURL.'admin/Manage-admin.php');
    }
    else{
        $_SESSION['delete'] = "<div class='error'>Gagal Menghapus. Coba lagi nanti";
        header('location:'.SITEURL.'admin/Manage-admin.php');
    }
?>