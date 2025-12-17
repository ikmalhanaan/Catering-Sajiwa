<?php
include('../config/constants.php');

if (isset($_GET['id']) && isset($_GET['image_name'])) {
    // Get the values from the URL
    $id = $_GET['id'];
    $image_name = $_GET['image_name'];

    // Check if the image name is not empty
    if ($image_name != "") {
        $path = "../images/category/" . $image_name;

        // Attempt to remove the image
        $remove = unlink($path);

        // Check if the image was removed successfully
        if ($remove == false) {
            $_SESSION['remove'] = "<div class='error'>Failed to Remove Category Image.</div>";
            header('location:' . SITEURL . 'admin/Manage-category.php');
            die();
        }
    }

    // SQL query to delete the category
    $sql = "DELETE FROM tbl_category WHERE id=$id";
    $res = mysqli_query($conn, $sql);

    // Check if the query was successful
    if ($res == true) {
        $_SESSION['delete'] = "<div class='success'>Category Deleted Successfully.</div>";
        header('location:' . SITEURL . 'admin/Manage-category.php');
    } else {
        $_SESSION['delete'] = "<div class='error'>Failed to Delete Category.</div>";
        header('location:' . SITEURL . 'admin/Manage-category.php');
    }
} else {
    // Redirect to manage category page if id or image_name is not set
    header('location:' . SITEURL . 'admin/Manage-category.php');
}
?>