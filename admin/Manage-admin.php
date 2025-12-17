<?php include ('partials/menu.php'); ?>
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
        <h1>Manage Admin</h1> <!-- Menggunakan <h1> untuk judul -->
    </div>
    <?php
        // Inisialisasi variabel untuk menyimpan pesan
        $message = "";

        // Cek apakah ada pesan 'add' dalam sesi
        if (isset($_SESSION['add'])) {
            $message .= $_SESSION['add']; // Tambahkan pesan 'add' ke variabel $message
            unset($_SESSION['add']); // Hapus sesi setelah menampilkan pesan
        }

        // Cek apakah ada pesan 'delete' dalam sesi
        if (isset($_SESSION['delete'])) {
            $message .= ($message ? " | " : "") . $_SESSION['delete']; // Tambahkan pesan 'delete' ke variabel $message
            unset($_SESSION['delete']); // Hapus sesi setelah menampilkan pesan
        }

        if(isset($_SESSION['update']))
        {
            echo $_SESSION['update'];
            unset($_SESSION['update']);
        }

        if(isset($_SESSION['user-not-found']))
        {
            echo $_SESSION['user-not-found'];
            unset($_SESSION['user-not-found']);
        }
        
        if(isset($_SESSION['pwd-not-found']))
        {
            echo $_SESSION['pwd-not-found'];
            unset($_SESSION['pwd-not-found']);
        }

        if(isset($_SESSION['change-pwd']))
        {
            echo $_SESSION['change-pwd'];
            unset($_SESSION['change-pwd']);
        }

        // Tampilkan pesan
        if ($message) {
            echo $message; // Tampilkan semua pesan yang digabungkan
        } else {
            echo "Data Admin"; // Pesan default jika tidak ada pesan dari sesi
        }
    ?>
    <br><br>

    <div class="admin-table"> <!-- Div baru untuk tabel -->
        <a href="add-admin.php" class="btn-primary">Add Admin</a>
         
        <table class="tbl-full">
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Actions</th>
            </tr>

            <?php
                $sql = "SELECT * FROM tbl_admin";
                $res = mysqli_query($conn, $sql);

                if($res==TRUE)
                {
                    $count = mysqli_num_rows($res);

                    $sn=1;

                    if($count>0){
                        while($rows=mysqli_fetch_assoc($res))
                        {
                            $id=$rows['id'];
                            $full_name=$rows['full_name'];
                            $username=$rows['username'];

                            ?>
                             <tr>
                                <td><?php echo $sn++; ?></td>
                                <td><?php echo $full_name; ?></td>
                                <td><?php echo $username; ?></td>
                                <td class="actions">
                                    <a href="<?php echo SITEURL; ?>admin/update-password.php?id=<?php echo $id; ?>" class="btn-change">Change Password</a>
                                    <!-- Update Admin Button -->
                                    <a href="<?php echo SITEURL; ?>admin/update-admin.php?id=<?php echo $id; ?>" class="btn-update">
                                        <i class="fas fa-pencil-alt" title="Update Admin"></i> Update
                                    </a>

                                    <!-- Delete Admin Button -->
                                    <a href="<?php echo SITEURL; ?>admin/delete-admin.php?id=<?php echo $id; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this admin?');">
                                        <i class="fas fa-trash" title="Delete Admin"></i> Delete
                                    </a>
                                </td>

                            </tr>
                            <?php
                        }
                    }
                    else{

                    }
                }
            ?>
           
        </table>
    </div>
</div>


<script>
    // Function to update the current time and date
    function updateTime() {
        const currentTime = new Date();

        // Get date components with zero padding for day and month
        const day = currentTime.getDate().toString().padStart(2, '0');  // Day
        const month = (currentTime.getMonth() + 1).toString().padStart(2, '0');  // Month (zero-based, so add 1)
        const year = currentTime.getFullYear();  // Year

        // Get time components with zero padding for hours, minutes, and seconds
        const hours = currentTime.getHours().toString().padStart(2, '0');  // Hour (24-hour format)
        const minutes = currentTime.getMinutes().toString().padStart(2, '0');  // Minute
        const seconds = currentTime.getSeconds().toString().padStart(2, '0');  // Second

        // Get the current day of the week
        const daysOfWeek = [
            "Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"
        ];
        const currentDay = daysOfWeek[currentTime.getDay()];  // Get day name

        // Format the date and time
        const formattedDateTime = `${currentDay}, ${day}-${month}-${year} ${hours}:${minutes}:${seconds}`;

        // Display the formatted date and time in the element with id="current-time"
        document.getElementById("current-time").textContent = formattedDateTime;
    }

    // Update the time every second (1000 milliseconds)
    setInterval(updateTime, 1000);

    // Initialize the time display when the page loads
    updateTime();
</script>
