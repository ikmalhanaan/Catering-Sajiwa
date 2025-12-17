<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Example</title>
    <style>
        /* Social Section Styles */
        .social {
            background-color: #333;
            padding: 20px 0;
        }

        .social .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .social ul {
            list-style-type: none;
            padding: 0;
        }

        .social ul li {
            display: inline;
            margin: 0 15px;
        }

        .social-icon img {
            width: 40px;
            height: 40px;
            transition: transform 0.3s ease;
        }

        .social-icon img:hover {
            transform: scale(1.2);
        }

        /* Footer Section Styles */
        .footer {
            background-color: #222;
            color: #fff;
            padding: 10px 0;
            font-size: 14px;
        }

        .footer .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer a {
            color: #4CAF50;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .social ul {
                text-align: center;
            }

            .social ul li {
                display: block;
                margin-bottom: 10px;
            }

            .footer p {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

    <!-- social Section Starts Here -->
    <section class="social">
        <div class="container text-center">
            <ul>
                <li><a href="#" class="social-icon"><img src="https://img.icons8.com/fluent/50/000000/facebook-new.png" alt="Facebook"/></a></li>
                <li><a href="#" class="social-icon"><img src="https://img.icons8.com/fluent/48/000000/instagram-new.png" alt="Instagram"/></a></li>
                <li><a href="#" class="social-icon"><img src="https://img.icons8.com/fluent/48/000000/twitter.png" alt="Twitter"/></a></li>
            </ul>
        </div>
    </section>
    <!-- social Section Ends Here -->

    <!-- footer Section Starts Here -->
    <section class="footer">
        <div class="container text-center">
            <p>Design Pembuatan Oleh <a href="#" class="footer-link">ikmalhz.my.id</a></p>
        </div>
    </section>
    <!-- footer Section Ends Here -->

</body>
</html>
