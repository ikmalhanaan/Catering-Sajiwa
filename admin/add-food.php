<?php 
ob_start(); // Mulai buffer output
include('partials/menu.php'); 
?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Food</h1>
        <br><br>

        <?php
            if (isset($_SESSION['upload'])) {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
        ?>

        <form action="" method="POST" enctype="multipart/form-data" class="food-form">
            <table class="tbl-30">
                <tr>
                    <td><label for="title">Title:</label></td>
                    <td><input type="text" name="title" id="title" placeholder="Title of the Food" required></td>
                </tr>
                <tr>
                    <td><label for="description">Description:</label></td>
                    <td><textarea name="description" id="description" cols="30" rows="5" placeholder="Description of the food" required></textarea></td>
                </tr>
                <tr>
                    <td><label for="price">Price:</label></td>
                    <td><input type="number" name="price" id="price" required></td>
                </tr>
                <tr>
                    <td><label for="image">Select Image:</label></td>
                    <td><input type="file" name="image" id="image" required></td>
                </tr>
                <tr>
                    <td><label for="category">Category:</label></td>
                    <td>
                        <select name="category" id="category" required>
                            <?php
                                $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                                $res = mysqli_query($conn, $sql);
                                $count = mysqli_num_rows($res);

                                if ($count > 0) {
                                    while ($row = mysqli_fetch_assoc($res)) {
                                        $id = $row['id'];
                                        $title = $row['title'];
                                        echo "<option value='$id'>$title</option>";
                                    }
                                } else {
                                    echo "<option value='0'>No Category Found</option>";
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label>Featured:</label></td>
                    <td>
                        <input type="radio" name="featured" value="Yes" required> Yes
                        <input type="radio" name="featured" value="No"> No
                    </td>
                </tr>
                <tr>
                    <td><label>Active:</label></td>
                    <td>
                        <input type="radio" name="active" value="Yes" required> Yes
                        <input type="radio" name="active" value="No"> No
                    </td>
                </tr>
                <tr>
                    <td colspan="2"> 
                        <input type="submit" name="submit" value="Add Food" class="btn-submit">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php
if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    $featured = isset($_POST['featured']) ? $_POST['featured'] : "No";
    $active = isset($_POST['active']) ? $_POST['active'] : "No";

    // Handle file upload
    $image_name = "";
    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
        $image_name = $_FILES['image']['name'];
        $ext = pathinfo($image_name, PATHINFO_EXTENSION);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array(strtolower($ext), $allowed_extensions)) {
            $target_dir = "../images/food/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $image_name = "Food-Name-" . rand(0000, 9999) . "." . $ext;
            $src = $_FILES['image']['tmp_name'];
            $dst = $target_dir . $image_name;

            if (!move_uploaded_file($src, $dst)) {
                $_SESSION['upload'] = "<div class='error'>Failed to upload image.</div>";
                header('location:' . SITEURL . 'admin/add-food.php');
                die();
            }
        } else {
            $_SESSION['upload'] = "<div class='error'>Invalid file type. Please upload a valid image.</div>";
            header('location:' . SITEURL . 'admin/add-food.php');
            die();
        }
    }

    // Insert into database
    $sql2 = "INSERT INTO tbl_food SET 
        title = '$title',
        description = '$description',
        price = $price,
        image_name = '$image_name',
        category_id = $category,
        featured = '$featured',
        active = '$active'
    ";

    $res2 = mysqli_query($conn, $sql2);

    if ($res2 == TRUE) {
        $_SESSION['add'] = "<div class='success'>Food Added Successfully.</div>";
        header('location:' . SITEURL . 'admin/Manage-food.php');
    } else {
        $_SESSION['add'] = "<div class='error'>Failed to Add Food.</div>";
        header('location:' . SITEURL . 'admin/Manage-food.php');
    }
}
?>

<?php ob_end_flush(); // Akhiri buffer output ?>

<style>
    .food-form {
        margin-top: 20px;
        font-family: Arial, sans-serif;
    }

    .food-form table {
        width: 100%;
        border-collapse: collapse;
    }

    .food-form td {
        padding: 12px;
        font-size: 16px;
    }

    .food-form td input[type="text"],
    .food-form td input[type="number"],
    .food-form td textarea,
    .food-form td select {
        width: 100%;
        padding: 8px;
        font-size: 14px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }

    .food-form td input[type="radio"] {
        width: auto;
        display: inline-block;
        margin-right: 10px;
    }

    .food-form input[type="submit"] {
        background-color: #28a745;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        width: 100%;
    }

    .food-form input[type="submit"]:hover {
        background-color: #218838;
    }

    .food-form label {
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
