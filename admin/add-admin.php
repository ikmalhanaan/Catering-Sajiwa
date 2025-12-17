<?php include ('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Admin</h1>

        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Full Name:</td>
                    <td><input type="text" name="full_name" placeholder="Masukan Nama Lengkapmu"></td>
                </tr>
                
                <tr>
                    <td>Username:</td>
                    <td>
                        <input type="text" name="username" placeholder="Your Username">
                    </td>   
                </tr>
                <tr>
                    <td>Password:</td>
                    <td>
                        <input type="Password" name="password" placeholder="Your Password">
                    </td>   
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Admin" class="btn-submit">
                    </td>
                </tr>
            </table>
        </form>
    </div>
    <?php
if (isset($_POST['submit'])) {
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);  // Consider using password_hash() for better security

    // Check if the username already exists
    $check_username = "SELECT * FROM tbl_admin WHERE username = '$username'";
    $res_check = mysqli_query($conn, $check_username);

    if (mysqli_num_rows($res_check) > 0) {
        // Username already exists
        echo "The username '$username' is already taken. Please choose another one.";
    } else {
        // Username is unique, proceed with insertion
        $sql = "INSERT INTO tbl_admin (full_name, username, password) 
                VALUES ('$full_name', '$username', '$password')";

        // Execute the query
        $res = mysqli_query($conn, $sql);

        // Check if the query was successful
        if($res==TRUE)
        {
            $_SESSION['add'] = "<div class='success'>Admin Add Successfully.<div>";
            header('location:'.SITEURL.'admin/Manage-admin.php');
        }
        else{
            $_SESSION['add'] = "<div class='error'>Gagal Add. Coba lagi nanti";
            header('location:'.SITEURL.'admin/Manage-admin.php');
        }
    }
}
?>

</div>

