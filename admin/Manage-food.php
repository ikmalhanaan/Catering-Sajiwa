<?php include('partials/menu.php'); ?>
<div class="main-content">
    <div class="header">
        <div class="date" id="current-time"></div>
    </div>
    <style>
        .header h1 {
            margin: 0; /* Remove margin from header */
        }
        h1 {
            margin: 0; /* Remove margin from the second h1 */
        }
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .admin-table th, .admin-table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        .admin-table th {
            background-color: #f2f2f2;
        }
        .actions a {
            margin-right: 10px;
        }
        .error {
            color: red;
        }
    </style>

    <div class="header">
        <h1>Manage Food</h1> <!-- Using <h1> for the title -->
    </div>

    <div class="admin-table"> <!-- New div for the table -->
        <a href="<?php echo SITEURL; ?>admin/add-food.php" class="btn-primary">Add Food</a>

        <?php 
            if (isset($_SESSION['add'])) {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }

            if(isset($_SESSION['delete']))
            {
                echo $_SESSION['delete'];
                unset($_SESSION['delete']);
            }

            if(isset($_SESSION['upload']))
            {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
            if(isset($_SESSION['unauthorize']))
            {
                echo $_SESSION['unauthorize'];
                unset($_SESSION['unauthorize']);
            }
            if(isset($_SESSION['update']))
            {
                echo $_SESSION['update'];
                unset($_SESSION['update']);
            }
        ?>
         
        <table class="admin-table">
            <tr>
                <th>S.N.</th>
                <th>Title</th>
                <th>Price</th>
                <th>Image</th>
                <th>Featured</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>

            <?php 
                $sql = "SELECT * FROM tbl_food";
                $res = mysqli_query($conn, $sql);

                if (!$res) {
                    die("Query Failed: " . mysqli_error($conn));
                }

                $count = mysqli_num_rows($res);
                $sn = 1;

                if ($count > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $title = $row['title'];
                        $price = $row['price'];
                        $image_name = $row['image_name'];
                        $featured = $row['featured'];
                        $active = $row['active'];
                        ?>
                        <tr>
                            <td><?php echo $sn++; ?></td>
                            <td><?php echo $title; ?></td>
                            <td>Rp<?php echo number_format($price, 2); ?></td>
                            <td>
                                <?php 
                                    if ($image_name == "") {
                                        echo "<div class='error'>Image Not Added</div>";
                                    } else {
                                        ?>
                                        <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="<?php echo $title; ?>" style="width: 100px; height: auto;">
                                        <?php
                                    }
                                ?>
                            </td>
                            <td><?php echo $featured; ?></td>
                            <td><?php echo $active; ?></td>
                            <td class="actions">
                                <!-- Update Food Button -->
                                <a href="<?php echo SITEURL; ?>admin/update-food.php?id=<?php echo $id; ?>" class="btn-update">
                                    <i class="fas fa-pencil-alt"></i> Update
                                </a>
                                <!-- Delete Food Button -->
                                <a href="<?php echo SITEURL; ?>admin/delete-food.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this food item?');">
                                    <i class="fas fa-trash" title="Delete Food"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='7' class='error'>Food Not Added Yet.</td></tr>";
                }
            ?>
        </table>
    </div>
</div>