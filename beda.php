<?php include('config/constants.php'); ?>
<?php include('partials-front/menu.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Catering Website</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f4f4f4;
        }

        .container {
            width: 90%;
            margin: auto;
            padding: 1%;
        }

        .img-responsive {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .text-center {
            text-align: center;
        }

        .text-white {
            color: #ffffff;
        }

        /* Navbar Styles */
        .navbar {
            background-color: #333;
            padding: 10px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.8rem;
            font-weight: bold;
            color: #34c759;
            text-transform: uppercase;
            cursor: pointer;
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.1);
            color: #fff;
        }

        @keyframes colorChange {
            0% { color: #34c759; }
            25% { color: #ff6347; }
            50% { color: #1e90ff; }
            75% { color: #ffa500; }
            100% { color: #34c759; }
        }

        .logo span {
            animation: colorChange 3s infinite;
        }

        .navbar .menu {
            text-align: right;
        }

        .navbar .menu ul {
            list-style: none;
            display: flex;
            justify-content: flex-end;
        }

        .navbar .menu ul li {
            margin: 0 20px;
        }

        .navbar .menu ul li a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            text-transform: uppercase;
        }

        .navbar .menu ul li a:hover {
            color: #ff6347;
        }

        /* Hero Section */
        .food-search {
            background: url(../images/bg.jpg) center/cover no-repeat;
            padding: 8% 0;
            color: white;
            text-align: center;
            animation: fadeIn 2s;
        }

        .food-search h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        }

        .food-search form {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            animation: bounceIn 1s ease;
        }

        .food-search input[type="search"] {
            width: 40%;
            padding: 15px;
            font-size: 1rem;
            border: none;
            border-radius: 25px;
            outline: none;
            transition: box-shadow 0.3s ease-in-out;
            background-color: #ffffff;
        }

        .food-search input[type="search"]:focus {
            box-shadow: 0 0 15px #ff7e5f;
        }

        .food-search input[type="submit"] {
            background-color: #ff7e5f;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            transition: background-color 0.3s, transform 0.2s;
        }

        .food-search input[type="submit"]:hover {
            background-color: #feb47b;
            transform: translateY(-3px);
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0.9);
                opacity: 0.7;
            }
            50% {
                transform: scale(1.05);
                opacity: 1;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Responsive Styles */
        @media (max-width: 1024px) {
            .food-search input[type="search"] {
                width: 70%;
            }
        }

        @media (max-width: 768px) {
            .food-search input[type="search"] {
                width: 90%;
            }
        }

    </style>
</head>
<body>
    <section class="navbar">
        <div class="container">
            <div class="logo">
                <span>Catering</span> Sajiwa
            </div>
            <div class="menu text-right">
                <ul>
                    <li><a href="<?php echo SITEURL; ?>">Home</a></li>
                    <li><a href="<?php echo SITEURL; ?>categories.php">Categories</a></li>
                    <li><a href="<?php echo SITEURL; ?>foods.php">Foods</a></li>
                    <li><a href="<?php echo SITEURL; ?>contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="clearfix"></div>
        </div>
    </section>

    <!-- Food Search Section -->
    <section class="food-search">
        <div class="container">
            <h2>Find Your Perfect Catering Menu</h2>
            <form action="<?php echo SITEURL; ?>food-search.php" method="POST">
                <input type="search" name="search" placeholder="Search for Food..." required>
                <input type="submit" name="submit" value="Search">
            </form>
        </div>
    </section>

    <?php include('partials-front/footer.php'); ?>
</body>
</html>
