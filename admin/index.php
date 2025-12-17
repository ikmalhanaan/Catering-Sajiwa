<?php include('partials/menu.php'); ?>

<!-- Main Content Section -->
<div class="main-content">
    <div class="header">
        <div class="date" id="current-time"></div>
        <div class="user-info" style="display: flex; align-items: center; gap: 10px;">
            <label for="image-upload" style="cursor: pointer; margin: 0;">
                <img id="user-avatar" alt="User  Avatar" height="60" 
                     src="https://i.pinimg.com/736x/46/72/f8/4672f876389036583190d93a71aa6cb2.jpg" 
                     width="60" style="border-radius: 50%; border: 2px solid #ccc;" />
            </label>
            <div style="display: flex; flex-direction: column;">
                <span style="font-weight: bold; font-size: 18px;">Ikmal Hanaan Zikri</span>
                <span style="font-size: 14px; color: #555;">Kelas XI RPL B</span>
            </div>
            <input type="file" id="image-upload" accept="image/*" style="display: none;" />
        </div>
    </div>

    <script>
        document.getElementById('image-upload').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('user-avatar').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>

    <style>
        .header h1 {
            margin: 0; /* Remove margin from header */
        }
    </style>

    <div class="header">
        <h1>DASHBOARD</h1> <!-- Using <h1> for the title -->
        <br><br>
    </div>
    
    <h1 style="font-weight: bold; font-size: 20px;">
        Welcome, Admin <span style="font-size: 20px;">👋</span>
    </h1>

    <?php 
        if (isset($_SESSION['login'])) {
            echo $_SESSION['login'];
            unset($_SESSION['login']);
        }
    ?>
    
    <div class="overview">
        <div class="card">
            <?php 
                $sql = "SELECT * FROM tbl_category";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);
            ?>
            <h3><?php echo $count; ?></h3>
            <p>Categories</p>
        </div>
        <div class="card">
            <?php 
                $sql2 = "SELECT * FROM tbl_food";
                $res2 = mysqli_query($conn, $sql2);
                $count2 = mysqli_num_rows($res2);
            ?>
            <h3><?php echo $count2; ?></h3>
            <p>Foods</p>
        </div>
        <div class="card">
            <?php 
                $sql3 = "SELECT * FROM tbl_order";
                $res3 = mysqli_query($conn, $sql3);
                $count3 = mysqli_num_rows($res3);
            ?>

            <h3><?php echo $count3;?></h3>
            <p>Total Orders</p>
        </div>
        <div class="card">
            <?php 
                $sql4 = "SELECT SUM(total) AS Total FROM tbl_order WHERE status='Delivered'";
                $res4 = mysqli_query($conn, $sql4);
                $row4 = mysqli_fetch_assoc($res4);
                $total_revenue = $row4['Total'];
            ?>
            <h3>Rp<?php echo $total_revenue; ?></h3>
            <p>Revenue Generated</p>
        </div>
    </div>

    <?php include('partials/footer.php'); ?>
</div>