<?php
include 'conn.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroMed - Home</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <style>
        /* Navbar */
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .navbar-nav .nav-link {
            margin-right: 15px;
        }

        /* Login/Signup Dropdown */
        .login-dropdown {
            position: relative;
            display: inline-block;
        }

        .login-icon {
            font-size: 1.2rem;
            color: #fff;
            cursor: pointer;
            padding: 5px 10px;
        }

        .login-dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 2;
            border-radius: 8px;
            overflow: hidden;
        }

        .login-dropdown-content a {
            color: #333;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            transition: background-color 0.3s;
        }

        .login-dropdown-content a:hover {
            background-color: #4caf50;
            color: white;
        }

        .login-dropdown:hover .login-dropdown-content {
            display: block;
        }

        /* Admin Dropdown */
        .admin-dropdown {
            position: relative;
            display: inline-block;
        }

        .admin-icon {
            font-size: 1.2rem;
            color: #ffc107;
            cursor: pointer;
            padding: 5px 10px;
        }

        .admin-dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 2;
            border-radius: 8px;
            overflow: hidden;
        }

        .admin-dropdown-content a {
            color: #333;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            transition: background-color 0.3s;
        }

        .admin-dropdown-content a:hover {
            background-color: #4caf50;
            color: white;
        }

        .admin-dropdown:hover .admin-dropdown-content {
            display: block;
        }

        /* Hero */
        .hero-carousel img {
            height: 100vh;
            object-fit: cover;
            width: 100%;
        }

        .hero-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: #fff;
            text-shadow: 0px 2px 6px rgba(0, 0, 0, 0.7);
            z-index: 1;
        }

        /* Section Titles */
        .section-title {
            text-align: center;
            margin: 50px 0 30px;
            font-weight: 600;
            color: #2e7d32;
        }

        /* Services */
        .service-card {
            background: lightgreen;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s;
            height: 100%;
        }

        .service-card:hover {
            background: #92c29d;
            color: #fff;
            transform: translateY(-5px);
        }

        /* Product flip card with carousel */
        .flip-card {
            background: transparent;
            width: 100%;
            height: 350px;
            perspective: 1000px;
            margin-bottom: 30px;
        }

        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.8s;
            transform-style: preserve-3d;
        }

        .flip-card:hover .flip-card-inner {
            transform: rotateY(180deg);
        }

        .flip-card-front,
        .flip-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .flip-card-front img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 12px;
        }

        .flip-card-back {
            background: lightgreen;
            transform: rotateY(180deg);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            text-align: center;
        }

        .btn-cart,
        .btn-order {
            margin: 5px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .btn-cart {
            background: #28a745;
            color: #fff;
            border: none;
        }

        .btn-order {
            background: #007bff;
            color: #fff;
            border: none;
        }

        /* Product Carousel */
        .product-carousel {
            margin-bottom: 30px;
        }

        .product-carousel .owl-stage {
            display: flex;
        }

        .product-carousel .owl-item {
            margin-right: 15px;
        }

        .product-carousel .flip-card {
            margin-bottom: 0;
        }

        /* Footer */
        .footer {
            background: #343a40;
            color: #fff;
            padding: 50px 20px 20px;
            margin-top: 50px;
        }

        .footer h5 {
            font-size: 1.2rem;
        }

        .footer a {
            color: #ffc107;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .newsletter-input {
            padding: 10px;
            border: none;
            border-radius: 8px;
            width: 70%;
        }

        .newsletter-btn {
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            background: #ffc107;
            color: #000;
            margin-top: 3%;
        }

        .social-icons a {
            color: #fff;
            font-size: 1.2rem;
            margin-right: 15px;
        }

        .footer-bottom {
            margin-top: 20px;
            text-align: center;
            font-size: 0.9rem;
            color: #bbb;
        }
    </style>
</head>

<body>

    <?php
        include 'nav.php';
    ?>                   
                    


    <!-- Hero Carousel -->
    <div class="container-fluid my-4">
        <div class="owl-carousel hero-carousel owl-theme">
            <div><img src="assets/angro.jpg" alt="Healthy Crops"></div>
            <div><img src="assets/angro 2.jpg" alt="Field Treatment"></div>
            <div><img src="assets/angro 4.jpg" alt="Agri Solutions"></div>
        </div>
        <div class="hero-content">
            <h1 class="display-4">Welcome to AgroMed</h1>
            <p class="lead">Your trusted partner for Crop Care, Fertilizers & Agro Solutions</p>
            <a href="products.html" class="btn btn-primary btn-lg">Shop Now</a>
        </div>
    </div>


    <!-- Services -->
    <div class="container">
        <h2 class="section-title">Our Services</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="service-card"><i class="fas fa-bug fa-2x mb-3"></i>
                    <h5>Pest Management</h5>
                    <p>Effective solutions for insect pests, tailored to your crop.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card"><i class="fas fa-seedling fa-2x mb-3"></i>
                    <h5>Crop Nutrition</h5>
                    <p>Balanced fertilizers and nutritional advice for higher yields.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card"><i class="fas fa-leaf fa-2x mb-3"></i>
                    <h5>Fungicide & Disease Control</h5>
                    <p>Protect your harvest from common fungal diseases.</p>
                </div>
            </div>
        </div>
    </div>
    
   
    <!-- Trending Products -->
    <div class="container my-5">
        <h2 class="section-title">Trending Agro Medicines</h2>
        <div class="product-carousel owl-carousel owl-theme ">
            <?php 
            $get = mysqli_query($con, "SELECT * FROM product WHERE publish = '1' and status = 'trending' "); 
            while($row = mysqli_fetch_array($get)){     
                $files = $row['file'];
                echo '             
                <div class="item">
                    <div class="flip-card">
                        <div class="flip-card-inner">
                            <div class="flip-card-front"><img src="uploads/'.$files.'" alt="Fungicide"></div>
                            <div class="flip-card-back">
                                <h5>'.$row['name'].'</h5>
                                <p>$'.$row['price'].'</p>
                                <a href="cart.php" class="btn btn-cart">Add to Cart</a>
                                <a href="order_now.php" class="btn btn-order">Order Now</a> 
                                  <a href="singlepost.php?id='.$row['id'].'" class="btn btn-details">View Details</a>   
                            </div>
                        </div>
                    </div>
                </div>
                ';
            }
            ?>
        </div>
    </div>


    <!-- Featured Products -->
      <div class="container my-5">
        <h2 class="section-title">Featured Agro Medicines</h2>
        <div class="product-carousel owl-carousel owl-theme ">
            <?php 
            $get = mysqli_query($con, "SELECT * FROM product WHERE publish = '1' and status = 'featured' "); 
            while($row = mysqli_fetch_array($get)){     
                $files = $row['file'];
                echo '             
                <div class="item">
                    <div class="flip-card">
                        <div class="flip-card-inner">
                            <div class="flip-card-front"><img src="uploads/'.$files.'" alt="Fungicide"></div>
                            <div class="flip-card-back">
                                <h5>'.$row['name'].'</h5>
                                <p>$'.$row['price'].'</p>
                                <a href="cart.php" class="btn btn-cart">Add to Cart</a>
                                <a href="order_now.php" class="btn btn-order">Order Now</a>
                                  <a href="singlepost.php?id='.$row['id'].'" class="btn btn-details">View Details</a>    
                            </div>
                        </div>
                    </div>
                </div>
                ';
            }
            ?>
        </div>
    </div>
  
    
    <!-- Latest Agro Medicines -->
      <div class="container my-5">
        <h2 class="section-title">Latest Agro Medicines</h2>
        <div class="product-carousel owl-carousel owl-theme ">
             <?php 
$get = mysqli_query($con, "SELECT * FROM product WHERE publish = '1' and status = 'latest'");
while($row = mysqli_fetch_array($get)){
    $files = $row['file'];
    echo '
    <div class="item">
        <div class="flip-card">
            <div class="flip-card-inner">
                <div class="flip-card-front">
                    <a href="singlepost.php?id='.$row['id'].'">
                        <img src="uploads/'.$files.'" alt="Fungicide">
                    </a>
                </div>
                <div class="flip-card-back">
                    <h5>'.$row['name'].'</h5>
                    <p>$'.$row['price'].'</p>
                    <a href="cart.php" class="btn btn-cart">Add to Cart</a>
                    <a href="order_now.php" class="btn btn-order">Order Now</a>
                    <a href="singlepost.php?id='.$row['id'].'" class="btn btn-details">View Details</a>
                </div>
            </div>
        </div>
    </div>
    ';
}

            // $get = mysqli_query($con, "SELECT * FROM product WHERE publish = '1' and status = 'latest' "); 
            // while($row = mysqli_fetch_array($get)){     
            //     $files = $row['file'];
            //     echo '             
            // <a href="singlepost.php?id='.$row['id'].'">
            //     <div class="item">
            //         <div class="flip-card">
            //             <div class="flip-card-inner">
            //                 <div class="flip-card-front"><img src="uploads/'.$files.'" alt="Fungicide"></div>
            //                 <div class="flip-card-back">
            //                     <h5>'.$row['name'].'</h5>
            //                     <p>$'.$row['price'].'</p>
            //                     <a href="cart.php" class="btn btn-cart">Add to Cart</a>
            //                     <a href="order_now.php" class="btn btn-order">Order Now</a>    
            //                 </div>
            //             </div>
            //         </div>
            //     </div>
            // </a>
            //     ';
            // }
            ?> 
        </div>
    </div>
 

    <!-- Premium Agro Products -->
      <div class="container my-5">
        <h2 class="section-title">Premium Agro Medicines</h2>
        <div class="product-carousel owl-carousel owl-theme ">
            <?php 
            $get = mysqli_query($con, "SELECT * FROM product WHERE publish = '1' and status = 'Premium' "); 
            while($row = mysqli_fetch_array($get)){     
                $files = $row['file'];
                echo '             
                <div class="item">
                    <div class="flip-card">
                        <div class="flip-card-inner">
                            <div class="flip-card-front"><img src="uploads/'.$files.'" alt="Fungicide"></div>
                            <div class="flip-card-back">
                                <h5>'.$row['name'].'</h5>
                                <p>$'.$row['price'].'</p>
                                <a href="cart.php" class="btn btn-cart">Add to Cart</a>
                                <a href="order_now.php" class="btn btn-order">Order Now</a>   
                                  <a href="singlepost.php?id='.$row['id'].'" class="btn btn-details">View Details</a> 
                            </div>

                        </div>
                    </div>
                </div>
                ';
            }
            ?>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>About Us</h5>
                    <p>AgroMed provides trusted crop protection and nutrition products backed by agronomic
                        advice for farmers and growers.</p>
                </div>
                <!-- Contact Info -->
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Main Street, Sahiwal, Pakistan</p>
                    <p><i class="fas fa-phone-alt"></i> +92 300 1234567</p>
                    <p><i class="fas fa-envelope"></i> abcd123@gami.com</p>
                </div>
                <div class="col-md-4">
                    <h5>Newsletter</h5>
                    <input type="email" class="newsletter-input" placeholder="Enter your email">
                    <button class="newsletter-btn">Subscribe</button>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">© 2025 AgroMed. All Rights Reserved.</div>
        </div>
    </footer>
    

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
        $(document).ready(function () {
            // Hero Carousel
            $(".hero-carousel").owlCarousel({
                items: 1, 
                loop: true, 
                autoplay: true, 
                autoplayTimeout: 3000, 
                autoplayHoverPause: true
            });
            
            // Product Carousels
            $(".product-carousel").owlCarousel({
                loop: true,
                margin: 15,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 4
                    }
                }
            });
        });
    </script>
</body>

</html>