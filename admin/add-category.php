<?php
ob_start(); // Start output buffering
include ('partials/menu.php');
?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Category</h1>

        <br><br>

        <?php
            if (isset($_SESSION['add'])) {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }

            if (isset($_SESSION['upload'])) {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
        ?>

        <br><br>

        <form action="" method="POST" enctype="multipart/form-data" class="category-form">
            <table class="tbl-30">
                <tr>
                    <td><label for="title">Title:</label></td>
                    <td><input type="text" name="title" id="title" placeholder="Category Title" required></td>
                </tr>

                <tr>
                    <td><label for="image">Select Image:</label></td>
                    <td><input type="file" name="image" id="image" required></td>
                </tr>

                <tr>
                    <td><label>Featured:</label></td>
                    <td>
                        <input type="radio" name="featured" value="Yes"> Yes
                        <input type="radio" name="featured" value="No"> No
                    </td>
                </tr>

                <tr>
                    <td><label>Active:</label></td>
                    <td>
                        <input type="radio" name="active" value="Yes"> Yes
                        <input type="radio" name="active" value="No"> No
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Category" class="btn-submit">
                    </td>
                </tr>
            </table>
        </form>

        <?php
            if (isset($_POST['submit'])) {
                $title = $_POST['title'];
                $featured = isset($_POST['featured']) ? $_POST['featured'] : "No";
                $active = isset($_POST['active']) ? $_POST['active'] : "No";

                // Check if the file is uploaded
                if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
                    $image_name = $_FILES['image']['name'];

                    $ext = end(explode('.', $image_name));
                    $image_name = "Food_Category_".rand(000, 999).'.'.$ext;
                    
                    $source_path = $_FILES['image']['tmp_name'];
                    $destination_path = "../images/category/" . $image_name;

                    // Move the uploaded file
                    $upload = move_uploaded_file($source_path, $destination_path);

                    if ($upload == false) {
                        $_SESSION['upload'] = "<div class='error'>Failed to upload image. </div>";
                        header('location: ' . SITEURL . 'admin/add-category.php');
                        die();
                    }
                } else {
                    $image_name = ""; // No image uploaded
                }

                // SQL query to insert category
                $sql = "INSERT INTO tbl_category SET
                    title='$title',
                    image_name='$image_name',
                    featured='$featured',
                    active='$active'";

                $res = mysqli_query($conn, $sql);

                if ($res == TRUE) {
                    $_SESSION['add'] = "<div class='success'>Category Added Successfully.</div>";
                    header('location:' . SITEURL . 'admin/Manage-category.php');
                    exit;
                } else {
                    $_SESSION['add'] = "<div class='error'>Failed to add Category.</div>";
                    header('location:' . SITEURL . 'admin/add-category.php');
                    exit;
                }
            }
        ?>
    </div>
</div>

<?php
ob_end_flush(); // Flush the output buffer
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
    .category-form td input[type="file"],
    .category-form td input[type="radio"] {
        width: 100%;
        padding: 8px;
        font-size: 14px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }

    .category-form td input[type="radio"] {
        width: auto;
        display: inline-block;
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
        width: 100%;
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
