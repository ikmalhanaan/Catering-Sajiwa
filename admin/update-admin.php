<?php include ('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Admin</h1>

        <br><br>

        <?php 
            // Pastikan koneksi ke database sudah dilakukan sebelumnya
            $id = $_GET['id'];

            // Inisialisasi variabel untuk menghindari undefined variable
            $full_name = '';
            $username = '';

            // Validasi input untuk memastikan id tidak kosong dan merupakan angka
            if (isset($id) && is_numeric($id)) {
                $id = intval($id); // Mengubah id menjadi integer

                // Query untuk mengambil data admin berdasarkan id
                $sql = "SELECT * FROM tbl_admin WHERE id = $id";

                $res = mysqli_query($conn, $sql);

                if ($res == TRUE) {
                    $count = mysqli_num_rows($res);
                    if ($count == 1) {
                        $row = mysqli_fetch_assoc($res);

                        $full_name = $row['full_name'];
                        $username = $row['username'];
                    } else {
                        header('location: ' . SITEURL . 'admin/update-admin.php'); // Redirect jika admin tidak ditemukan
                        exit(); // Hentikan eksekusi skrip setelah redirect
                    }   
                } else {
                    // Menangani kesalahan jika query gagal
                    echo "Query failed: " . mysqli_error($conn);
                }
            } else {
                // Menangani kasus ketika id tidak valid
                echo "Invalid ID";
            }
        ?>
        
        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Full Name:</td>
                    <td>
                        <input type="text" name="full_name" value="<?php echo $full_name; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Username:</td>
                    <td>
                        <input type="text" name="username" value="<?php echo $username; ?>">
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="submit" name="submit" value="Update Admin" class="btn-submit">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php 
if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];

    $sql = "UPDATE tbl_admin SET
        full_name = '$full_name',
        username = '$username'  
        WHERE id = '$id'";

    $res = mysqli_query($conn, $sql);

    if($res==TRUE)
    {
        $_SESSION['update'] = "<div class='success'>Admin Add Successfully.<div>";
        header('location:'.SITEURL.'admin/Manage-admin.php');
    }
    else{
        $_SESSION['update'] = "<div class='error'>Gagal Add. Coba lagi nanti";
        header('location:'.SITEURL.'admin/Manage-admin.php');
    }
}
?>