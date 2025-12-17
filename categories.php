<?php include('partials-front/menu.php'); ?> 

<!-- Categories Section Starts Here -->
<section class="categories">
    <div class="container">
        <h2 class="text-center">Explore Foods</h2>
        <?php
            $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
            $res = mysqli_query($conn, $sql);
            $count = mysqli_num_rows($res);

            if ($count > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $id = $row['id'];
                    $title = $row['title'];
                    $image_name = $row['image_name'];
                    ?>
                    <a href="<?php echo SITEURL;?>category-foods.php?category_id=<?php echo $id; ?>">
                        <div class="box-3 float-container">
                            <?php
                            if ($image_name == "") {
                                echo "<div class='error'>Category not Found.</div>";
                            } else {
                                ?>
                                <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" alt="<?php echo htmlspecialchars($title); ?>" class="img-responsive img-curve">
                                <?php
                            }
                            ?>
                            <h3 class="float-text text-white"><?php echo htmlspecialchars($title); ?></h3>
                        </div>
                    </a>
                    <?php
                }
            } else {
                echo "<div class='error'>Category Not Found</div>";
            }
        ?>
        <div class="clearfix"></div>
    </div>
</section>
<!-- Categories Section Ends Here -->

<?php include('partials-front/footer.php'); ?>

<!-- CSS Styles (Add to your style.css) -->
<style>
    /* Categories Section Styles */
    .categories {
        background-color: #f8f8f8; /* Light background for contrast */
        padding: 50px 0; /* Add padding for spacing */
    }

    .categories h2 {
        font-size: 2.5rem; /* Increase font size for the heading */
        margin-bottom: 30px; /* Space below the heading */
        color: #333; /* Dark color for the heading */
    }

    .box-3 {
        position: relative;
        margin: 20px; /* Space between boxes */
        overflow: hidden; /* Hide overflow for rounded corners */
        border-radius: 10px; /* Rounded corners */
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
        transition: transform 0.3s ease; /* Smooth scaling effect */
    }

    .box-3:hover {
        transform: scale(1.05); /* Slightly enlarge on hover */
    }

    .box-3 img {
        width: 100%; /* Full width for images */
        height: auto; /* Maintain aspect ratio */
        border-radius: 10px; /* Match the box corners */
    }

    .float-text {
        position: absolute;
        bottom: 20px; /* Position text at the bottom */
        left: 20px; /* Space from the left */
        font-size: 1.5rem; /* Font size for the text */
        background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
        padding: 10px; /* Padding for the text */
        border-radius: 5px; /* Rounded corners for the text background */
    }

    .clearfix {
        clear: both; /* Clear floats */
    }

    .error {
        color: red; /* Error message color */
        text-align: center; /* Center the error message */
        margin: 20px 0; /* Space around the error message */
    }
</style>