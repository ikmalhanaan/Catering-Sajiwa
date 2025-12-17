<?php 
include ('partials/menu.php'); 

// Start output buffering
ob_start(); 
?>

<div class="main-content">
    <div class="wrapper">
        <h1>Change Password</h1>

        <br><br>    

        <?php
        if(isset($_GET['id'])) {
            $id = $_GET['id'];
        }
        ?>

        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Password Lama: </td>
                    <td> 
                        <input type="password" name="current_password" placeholder="current_password"> 
                    </td>
                </tr>

                <tr>
                    <td>Password Baru: </td>
                    <td>
                        <input type="password" name="new_password" placeholder="New Password">
                    </td>
                </tr>

                <tr>
                    <td>Confirm Password: </td>
                    <td>
                        <input type="password" name="confirm_password" placeholder="Confirm Password">
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="submit" name="submit" value="Change Password" class="btn-submit">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php
if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $current_password = md5($_POST['current_password']);
    $new_password = md5($_POST['new_password']);
    $confirm_password = md5($_POST['confirm_password']);

    // Cek apakah user dengan ID dan password lama ada
    $sql = "SELECT * FROM tbl_admin WHERE id=$id AND password='$current_password'";
    $res = mysqli_query($conn, $sql);

    if ($res == TRUE) {
        $count = mysqli_num_rows($res);

        if ($count == 1) {
            // Jika password baru cocok dengan konfirmasi password
            if ($new_password == $confirm_password) {
                $sql2 = "UPDATE tbl_admin SET password='$new_password' WHERE id=$id";
                $res2 = mysqli_query($conn, $sql2);

                if ($res2 == TRUE) {
                    $_SESSION['change-pwd'] = "<div class='success'>Password changed successfully.</div>";
                    header('location:' . SITEURL . 'admin/Manage-admin.php');
                    exit(); // Hentikan eksekusi lebih lanjut
                } else {
                    $_SESSION['change-pwd'] = "<div class='error'>Failed to change password.</div>";
                    header('location:' . SITEURL . 'admin/Manage-admin.php');
                    exit(); // Hentikan eksekusi lebih lanjut
                }
            } else {
                $_SESSION['pwd-not-match'] = "<div class='error'>Passwords do not match.</div>";
                header('location:' . SITEURL . 'admin/Manage-admin.php');
                exit(); // Hentikan eksekusi lebih lanjut
            }
        } else {
            $_SESSION['user-not-found'] = "<div class='error'>User  not found.</div>";
            header('location:' . SITEURL . 'admin/Manage-admin.php');
            exit(); // Hentikan eksekusi lebih lanjut
        }
    }
}

// End output buffering and flush output
ob_end_flush();
?>