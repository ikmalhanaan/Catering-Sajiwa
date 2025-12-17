<?php 
ob_start(); // Start output buffering
include('partials/menu.php'); 

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql2 = "SELECT * FROM tbl_food WHERE id=$id";
    $res2 = mysqli_query($conn, $sql2);

    if ($res2) {
        $row = mysqli_fetch_assoc($res2);

        $title = $row['title'];
        $description = $row['description'];
        $price = $row['price'];
        $current_image = $row['image_name'];
        $current_category = $row['category_id'];
        $featured = $row['featured'];
        $active = $row['active'];
    } else {
        $_SESSION['error'] = "Failed to retrieve food item.";
        header('location:' . SITEURL . 'admin/Manage-food.php');
        exit();
    }
} else {
    header('location:' . SITEURL . 'admin/Manage-food.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Food</title>
    <style>
        /* Main Content Styling */
        .main-content {
            background-color: #f4f4f9;
            padding: 20px;
        }

        .wrapper {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .title {
            text-align: center;
            color: #333;
            font-size: 2em;
            margin-bottom: 20px;
        }

        /* Form Styling */
        .form-style {
            display: flex;
            flex-direction: column;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-size: 1.1em;
            color: #555;
        }

        .input-field {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1em;
            color: #333;
        }

        textarea.input-field {
            resize: vertical;
        }

        .form-submit {
            text-align: center;
            margin-top: 20px;
        }

        .btn-submit {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
        }

        .btn-submit:hover {
            background-color: #218838;
        }

        .image-preview img {
            width: 100px;
            height: auto;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="wrapper">
            <h1 class="title">Update Food</h1>

            <form action="" method="POST" enctype="multipart/form-data" class="form-style">
                <div class="form-group">
                    <label for="title">Title:</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>" required class="input-field">
                </div>

                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea name="description" cols="30" rows="5" required class="input-field"><?php echo htmlspecialchars($description); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="price">Price:</label>
                    <input type="number" name="price" value="<?php echo htmlspecialchars($price); ?>" required class="input-field">
                </div>

                <div class="form-group">
                    <label>Current Image:</label>
                    <div class="image-preview">
                        <?php
                        if ($current_image != "") {
                            echo "<img src='../images/food/$current_image' width='100px'>";
                        } else {
                            echo "Image not available.";
                        }
                        ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="image">New Image:</label>
                    <input type="file" name="image" class="input-field">
                </div>

                <div class="form-group">
                    <label for="category">Category:</label>
                    <select name="category" class="input-field">
                        <?php
                        $sql = "SELECT * FROM tbl_category";
                        $res = mysqli_query($conn, $sql);
                        if ($res) {
                            while ($row = mysqli_fetch_assoc($res)) {
                                $selected = ($row['id'] == $current_category) ? "selected" : "";
                                echo "<option value='{$row['id']}' $selected>{$row['title']}</option>";
                            }
                        } else {
                            echo "<option value=''>Failed to load categories</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Featured:</label>
                    <input type="radio" name="featured" value="Yes" <?php if ($featured == "Yes") { echo "checked"; } ?>> Yes
                    <input type="radio" name="featured" value="No" <?php if ($featured == "No") { echo "checked"; } ?>> No
                </div>

                <div class="form-group">
                    <label>Active:</label>
                    <input type="radio" name="active" value="Yes" <?php if ($active == "Yes") { echo "checked"; } ?>> Yes
                    <input type="radio" name="active" value="No" <?php if ($active == "No") { echo "checked"; } ?>> No
                </div>

                <div class="form-submit">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                    <input type="submit" name="submit" value="Update Food" class="btn-submit">
                </div>
            </form>

            <?php
            if (isset($_POST['submit'])) {
                $id = $_POST['id'];
                $title = mysqli_real_escape_string($conn, $_POST['title']);
                $description = mysqli_real_escape_string($conn, $_POST['description']);
                $price = $_POST['price'];
                $current_image = $_POST['current_image'];
                $category = $_POST['category'];
                $featured = $_POST['featured'];
                $active = $_POST['active'];

                if (isset($_FILES['image']['name'])) {
                    $image_name = $_FILES['image']['name'];
                    if ($image_name != "") {
                        $ext = pathinfo($image_name, PATHINFO_EXTENSION);
                        $image_name = "Food-Name-" . rand(0000, 9999) . '.' . $ext;

                        $src_path = $_FILES['image']['tmp_name'];
                        $dest_path = "../images/food/" . $image_name;

                        $upload = move_uploaded_file($src_path, $dest_path);

                        if ($upload == false) {
                            $_SESSION['upload'] = "<div class='error'>Failed to upload new Image</div>";
                            header('location:' . SITEURL . 'admin/Manage-food.php');
                            exit();
                        }

                        if ($current_image != "") {
                            $remove_path = "../images/food/" . $current_image;
                            $remove = unlink($remove_path);

                            if ($remove == false) {
                                $_SESSION['remove-failed'] = "<div class='error'>Failed to remove current Image.</div>";
                                header('location:' . SITEURL . 'admin/Manage-food.php');
                                exit();
                            }
                        }
                    }
                    else{
                        $image_name = $current_image;
                    }
                } else {
                    $image_name = $current_image;
                }

                $sql3 = "UPDATE tbl_food SET
                    title = '$title',
                    description = '$description',
                    price = '$price',
                    image_name = '$image_name',
                    category_id = '$category',
                    featured = '$featured',
                    active = '$active'
                    WHERE id = $id
                ";

                $res3 = mysqli_query($conn, $sql3);

                if ($res3 == true) {
                    $_SESSION['update'] = "<div class='success'>Food Updated Successfully.</div>";
                    header('location:' . SITEURL . 'admin/Manage-food.php');
                } else {
                    $_SESSION['update'] = "<div class='error'>Failed to update Food.</div>";
                    header('location:' . SITEURL . 'admin/Manage-food.php');
                }
            }
            ?>
        </div>
    </div>
</body>
</html>

<?php ob_end_flush(); // End output buffering ?>
