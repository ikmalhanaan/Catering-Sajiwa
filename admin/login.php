<?php 
    include('../config/constants.php'); 
?>

<?php
// Check if the form is submitted
if (isset($_POST['submit'])) {
    // Get form inputs
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Perform login validation (Replace with your logic or database query)
    if ($username == 'admin' && $password == 'password') {
        $_SESSION['login'] = "Login Successful!";
        header("Location: dashboard.php"); // Redirect to dashboard or another page
        exit();
    } else {
        $_SESSION['no-login-message'] = "Invalid username or password!";
        header("Location: index.php"); // Redirect back to the login page
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Login - Food Order System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;display=swap" rel="stylesheet"/>
    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #FFFFFF;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }
        .container {
            display: flex;
            background-color: #FFFFFF;
            border-radius: 20px;
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            height: 500px;
            position: relative;
            animation: fadeIn 1s ease-in-out;
        }
        .left {
            padding: 30px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .left h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .left p {
            margin-bottom: 15px;
            color: #666666;
        }
        .left .input-group {
            margin-bottom: 15px;
        }
        .left .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #E0E0E0;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        .left .input-group input:focus {
            border-color: #FFA500;
        }
        .left .input-group label {
            display: block;
            margin-bottom: 5px;
            color: #666666;
        }
        .left .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        .left .remember-forgot a {
            color: #666666;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .left .remember-forgot a:hover {
            color: #FFA500;
        }
        .left .login-btn {
            background-color: #FFA500;
            color: #FFFFFF;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        .left .login-btn:hover {
            background-color: #e69500;
        }
        .left .signup {
            text-align: center;
            margin-top: 20px;
        }
        .left .signup a {
            color: #FFA500;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .left .signup a:hover {
            color: #e69500;
        }
        .right {
            flex: 1;
            background-color: #F5F5F5;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .right img {
            width: 100%;
            height : auto;
            object-fit: cover;
        }
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                height: auto;
            }
            .right {
                display: none;
            }
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left">
            <h1>Welcome back<span>👋</span></h1>
            <p>Please enter your details:</p>
            <form action="" method="POST">
                <div class="input-group">
                    <label for="username">Username</label>
                    <input id="username" name="username" placeholder="Enter Username" type="text" required/>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" placeholder="Enter Password" type="password" required/>
                </div>
                <div class="remember-forgot">
                    <div>
                        <input id="remember" type="checkbox"/>
                        <label for="remember">Remember for 30 days</label>
                    </div>
                </div>
                <button class="login-btn" name="submit" type="submit">Log in</button>
            </form>
            <br/>
            <?php 
                if (isset($_SESSION['login'])) {
                    echo '<div class="alert success">' . $_SESSION['login'] . '</div>';
                    unset($_SESSION['login']);
                }

                if (isset($_SESSION['no-login-message'])) {
                    echo '<div class="alert error">' . $_SESSION['no-login-message'] . '</div>';
                    unset($_SESSION['no-login-message']);
                }
            ?>
            <p> Created By - <a href="https://ikmalhz.my.id">Ikmal Hanaan Zikri</a></p>
        </div>
        <div class="right">
            <img alt="Image at the bottom right corner" class="image-bottom-right" src="https://i.pinimg.com/736x/b0/fd/28/b0fd285702be7168b50523f913fe35ed.jpg"/>
        </div>
    </div>
</body>
</html>