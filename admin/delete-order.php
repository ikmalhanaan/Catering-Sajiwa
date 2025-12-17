<?php 
include('partials/menu.php'); 

// Mulai output buffering
ob_start(); 
?>

<div class="main-content">
    <div class="wrapper">
        <h1>Delete Order</h1>

        <br><br>
        <?php 
        if(isset($_GET['id'])) {
            $id = $_GET['id'];

            // SQL query to delete the order from the database
            $sql = "DELETE FROM tbl_order WHERE id=$id";
            $res = mysqli_query($conn, $sql);

            if($res == true) {
                $_SESSION['delete'] = "<div class='success'>Order Deleted Successfully.</div>";
            } else {
                $_SESSION['delete'] = "<div class='error'>Failed to Delete Order. Please Try Again.</div>";
            }

            // Redirect to Manage Order page after deletion
            header('location:'.SITEURL.'admin/Manage-order.php');
            exit();
        } else {
            // Redirect to Manage Order page if no ID is passed
            header('location:'.SITEURL.'admin/Manage-order.php');
            exit();
        }
        ?>
    </div>
</div>

<?php 
// Akhiri output buffering dan kirim output
ob_end_flush(); 
?>
