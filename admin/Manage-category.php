<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="header">
        <div class="date" id="current-time"></div>
    </div>

    <style>
        .header h1 {
            margin: 0; /* Menghilangkan margin pada header */
        }
        h1 {
            margin: 0; /* Menghilangkan margin pada h1 kedua */
        }
    </style>

    <div class="header">
        <h1>Manage Category</h1> <!-- Menggunakan <h1> untuk judul -->
        <br><br>
    </div>

    <?php
        if (isset($_SESSION['add'])) {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
        }

        if(isset($_SESSION['remove']))
        {
            echo $_SESSION['remove'];
            unset ($_SESSION['removw']);
        }

        if(isset($_SESSION['delete']))
        {
            echo $_SESSION['delete'];
            unset($_SESSION['delete']);
        }

        if(isset($_SESSION['no-category-found']))
        {
            echo $_SESSION['no-category-found'];
            unset($_SESSION['no-category-found']);
        }

        if(isset($_SESSION['update']))
        {
            echo $_SESSION['update'];
            unset($_SESSION['update']);
        }

        if(isset($_SESSION['upload']))
        {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        }

    ?>

    <div class="admin-table"> <!-- Div baru untuk tabel -->
        <a href="add-category.php" class="btn-primary">Add Category</a>

        <table class="tbl-full">
            <tr>
                <th>S.N.</th>
                <th>Judul</th>
                <th>Image</th>
                <th>Featured</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
            <?php
            $sql = "SELECT * FROM tbl_category";
            $res = mysqli_query($conn, $sql);
            $count = mysqli_num_rows($res);
            $sn = 1; // Initialize serial number

            if ($count > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $id = $row['id'];
                    $title = $row['title'];
                    $image_name = $row['image_name'];
                    $featured = $row['featured'];
                    $active = $row['active'];
                    ?>
                    <tr>
                        <td><?php echo $sn++; ?>.</td> <!-- Increment serial number -->
                        <td><?php echo $title; ?></td>

                        <td>
                            <?php 
                            if ($image_name != "") {
                                ?>
                                <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" alt="<?php echo $title; ?>" style="width: 100px; height: auto;"> 
                                <?php
                            } else {
                                echo "<div class='error'>Image Not added.</div>";
                            }
                            ?>
                        </td>

                        <td><?php echo $featured; ?></td>
                        <td><?php echo $active; ?></td>
                        <td class="actions">
                            <!-- Update Category Button -->
                            <a href="<?php echo SITEURL; ?>admin/update-category.php?id=<?php echo $id; ?>" class="btn-update">
                                <i class="fas fa-pencil-alt"></i> Update Category
                            </a>
                            <!-- Delete Category Button -->
                            <a href="<?php echo SITEURL; ?>admin/delete-category.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this category?');">
                                <i class="fas fa-trash" title="Delete Category"></i> Delete Category
                            </a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="6"><div class="error">No Category Added.</div></td>
                </tr>
                <?php
            }
            ?>
        </table>
    </div>
</div>