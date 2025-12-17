<?php 
ob_start(); // Start output buffering
include('partials/menu.php'); 
?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Category</h1>

        <br><br>

        <?php 
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $sql = "SELECT * FROM tbl_category WHERE id=$id";

            $res = mysqli_query($conn, $sql);
            $count = mysqli_num_rows($res);

            if ($count == 1) {
                $row = mysqli_fetch_assoc($res);
                $title = $row['title'];
                $current_image = $row['image_name'];
                $featured = $row['featured'];
                $active = $row['active'];
            } else {
                $_SESSION['no-category-found'] = "<div class='error'>Category not found.</div>";
                header('location:' . SITEURL . 'admin/Manage-category.php');
                exit; // Ensure to exit after redirection
            }
        } else {
            header('location:' . SITEURL . 'admin/Manage-category.php');
            exit; // Ensure to exit after redirection
        }
        ?>

        <form action="" method="POST" enctype="multipart/form-data" class="category-form">
            <table class="tbl-30">
                <tr>
                    <td><label for="title">Title:</label></td>
                    <td><input type="text" name="title" id="title" value="<?php echo $title; ?>" required></td>
                </tr>

                <tr>
                    <td><label for="current-image">Current Image:</label></td>
                    <td>
                        <?php
                        if ($current_image != "") {
                            ?>
                            <img src="<?php echo SITEURL; ?>images/category/<?php echo $current_image; ?>" width="150px">
                            <?php
                        } else {
                            echo "<div class='error'>Image Not Added.</div>";
                        }
                        ?>
                    </td>
                </tr>

                <tr>
                    <td><label for="new-image">New Image:</label></td>
                    <td><input type="file" name="image" id="new-image"></td>
                </tr>

                <tr>
                    <td><label>Featured:</label></td>
                    <td>
                        <input <?php if ($featured == "Yes") { echo "checked"; } ?> type="radio" name="featured" value="Yes"> Yes
                        <input <?php if ($featured == "No") { echo "checked"; } ?> type="radio" name="featured" value="No"> No
                    </td>
                </tr>

                <tr>
                    <td><label>Active:</label></td>
                    <td>
                        <input <?php if ($active == "Yes") { echo "checked"; } ?> type="radio" name="active" value="Yes"> Yes
                        <input <?php if ($active == "No") { echo "checked"; } ?> type="radio" name="active" value="No"> No
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="current-image" value="<?php echo $current_image; ?>">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="submit" name="submit" value="Update Category" class="btn-submit">
                    </td>
                </tr>
            </table>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $id = $_POST['id'];
            $title = $_POST['title'];
            $current_image = $_POST['current-image'];
            $featured = $_POST['featured'];
            $active = $_POST['active'];

            // Check if a new image is uploaded
            if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
                // New image is uploaded
                $current_image = $_FILES['image']['name']; // Get the new image name
                $source_path = $_FILES['image']['tmp_name'];
                $destination_path = "../images/category/" . $current_image;

                // Upload the new image
                if (move_uploaded_file($source_path, $destination_path)) {
                    // Image uploaded successfully
                } else {
                    $_SESSION['upload'] = "<div class='error'>Failed to upload new image.</div>";
                    header('location:' . SITEURL . 'admin/Manage-category.php');
                    exit; // Ensure to exit after redirection
                }
            }

            // Update the category in the database
            $sql = "UPDATE tbl_category SET 
                title = '$title',
                image_name = '$current_image',
                featured = '$featured',
                active = '$active'
                WHERE id = $id
            ";

            $res2 = mysqli_query($conn, $sql);

            if ($res2 == TRUE) {
                $_SESSION['update'] = "<div class='success'>Category Updated Successfully</div>";
                header('location:' . SITEURL . 'admin/Manage-category.php');
            } else {
                $_SESSION['update'] = "<div class='error'>Failed to Update Category</div>";
                header('location:' . SITEURL . 'admin/Manage-category.php');
            }
        }
        ?>
    </div>
</div>

<?php 
ob_end_flush(); // End output buffering and flush output
?>

<style>
    .category-form {
        margin-top: 20px;
        font-family: Arial, sans-serif;
    }

    .category-form table {
        width: 100%;
        border-collapse: collapse;
    }

    .category-form td {
        padding: 12px;
        font-size: 16px;
    }

    .category-form td input[type="text"],
    .category-form td input[type="file"] {
        width: 100%;
        padding: 8px;
        font-size: 14px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }

    .category-form td input[type="radio"] {
        margin-right: 10px;
    }

    .category-form input[type="submit"] {
        background-color: #28a745;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }

    .category-form input[type="submit"]:hover {
        background-color: #218838;
    }

    .category-form label {
        font-weight: bold;
        font-size: 16px;
    }

    .btn-submit {
        background-color: #007bff;
        color: white;
    }

    .btn-submit:hover {
        background-color: #0056b3;
    }

    img {
        border-radius: 8px;
    }

    .error, .success {
        padding: 10px;
        margin-bottom: 20px;
        border-radius: 5px;
        font-weight: bold;
        text-align: center;
    }

    .error {
        background-color: #f8d7da;
        color: #721c24;
    }

    .success {
        background-color: #d4edda;
        color: #155724;
    }
</style>
