<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroMed - Products</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
       
        /* Section Titles */
        .section-title {
            text-align: center;
            margin: 50px 0 30px;
            font-weight: 600;
            color: #2e7d32;
        }

        /* Product Cards - FIXED SIZES */
        .product-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            margin-bottom: 30px;
            border: 1px solid #e8f5e9;
            height: 420px; /* Fixed height for all cards */
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .product-img-container {
            height: 220px; /* Fixed image container height */
            overflow: hidden;
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Ensures images fill the container properly */
        }

        .product-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-title {
            font-weight: 600;
            color: #2e7d32;
            margin-bottom: 10px;
            font-size: 1.1rem;
            height: 2.8rem; /* Fixed title height */
            overflow: hidden;
        }

        .product-price {
            color: #e53935;
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        .product-description {
            color: #616161;
            margin-bottom: 15px;
            flex-grow: 1;
            font-size: 0.9rem;
            height: 3.6rem; /* Fixed description height */
            overflow: hidden;
        }

        .btn-agro {
            background: #4caf50;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
            width: 100%;
        }

        .btn-agro:hover {
            background: #2e7d32;
        }

        .btn-outline-agro {
            border: 1px solid #4caf50;
            color: #4caf50;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
            width: 100%;
            margin-top: 8px;
        }

        .btn-outline-agro:hover {
            background: #4caf50;
            color: white;
        }

        /* Filter Sidebar */
        .filter-sidebar {
            background: #f1f8e9;
            border-radius: 12px;
            padding: 20px;
            height: fit-content;
        }

        .filter-title {
            color: #2e7d32;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #c8e6c9;
        }

        .filter-group {
            margin-bottom: 25px;
        }

        .filter-group-title {
            font-weight: 600;
            margin-bottom: 12px;
            color: #388e3c;
        }

        .form-check-label {
            color: #616161;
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

        /* Pagination */
        .pagination .page-link {
            color: #4caf50;
        }
       

        .pagination .page-item.active .page-link {
            background-color: #4caf50;
            border-color: #4caf50;
        }
    </style>
</head>

<body>
    <?php
        include 'nav.php';
    ?>                   
          
    <!-- Products Section -->
    <div class="container my-5">
        <h2 class="section-title">Our Agro Products</h2>
        
        <div class="row">
            <!-- Filter Sidebar -->
            <div class="col-md-3">
                <div class="filter-sidebar">
                    <h4 class="filter-title">Filter Products</h4>
                    
                    <div class="filter-group">
                        <h6 class="filter-group-title">Categories</h6>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="pestManagement">
                            <label class="form-check-label" for="pestManagement">Pest Management</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="cropNutrition">
                            <label class="form-check-label" for="cropNutrition">Crop Nutrition</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="fungicide">
                            <label class="form-check-label" for="fungicide">Fungicide & Disease Control</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="bioSolutions">
                            <label class="form-check-label" for="bioSolutions">Bio Solutions</label>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <h6 class="filter-group-title">Price Range</h6>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="priceRange" id="under20">
                            <label class="form-check-label" for="under20">Under $20</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="priceRange" id="20to40">
                            <label class="form-check-label" for="20to40">$20 - $40</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="priceRange" id="over40">
                            <label class="form-check-label" for="over40">Over $40</label>
                        </div>
                    </div>
                    
                    <button class="btn btn-agro w-100">Apply Filters</button>
                </div>
            </div>
            
            <!-- Product Listing -->
            <div class="col-md-9">
                <div class="row">
                    <!-- Product 1 -->
                    <div class="col-md-4">
                        <div class="product-card">
                            <div class="product-img-container">
                                <img src="assets/angro 5.jpg" class="product-img" alt="CropCare Fungicide">
                            </div>
                            <div class="product-body">
                                <h5 class="product-title">CropCare Fungicide</h5>
                                <p class="product-price">$20.00</p>
                                <p class="product-description">Effective fungal control for various crops</p>
                                <a href="#" class="btn btn-agro">Add to Cart</a>
                                <a href="#" class="btn btn-outline-agro">Details</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 2 -->
                    <div class="col-md-4">
                        <div class="product-card">
                            <div class="product-img-container">
                                <img src="assets/angro28.jpg" class="product-img" alt="PestShield Insecticide">
                            </div>
                            <div class="product-body">
                                <h5 class="product-title">PestShield Insecticide</h5>
                                <p class="product-price">$25.00</p>
                                <p class="product-description">Protection against common insect pests</p>
                                <a href="#" class="btn btn-agro">Add to Cart</a>
                                <a href="#" class="btn btn-outline-agro">Details</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 3 -->
                    <div class="col-md-4">
                        <div class="product-card">
                            <div class="product-img-container">
                                <img src="assets/angro29.jpg" class="product-img" alt="AgroGrow NPK Fertilizer">
                            </div>
                            <div class="product-body">
                                <h5 class="product-title">AgroGrow NPK Fertilizer</h5>
                                <p class="product-price">$32.00</p>
                                <p class="product-description">Balanced nutrition for optimal growth</p>
                                <a href="#" class="btn btn-agro">Add to Cart</a>
                                <a href="#" class="btn btn-outline-agro">Details</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 4 -->
                    <div class="col-md-4">
                        <div class="product-card">
                            <div class="product-img-container">
                                <img src="assets/angro32.jpg" class="product-img" alt="GreenGuard Bio Solution">
                            </div>
                            <div class="product-body">
                                <h5 class="product-title">GreenGuard Bio Solution</h5>
                                <p class="product-price">$18.00</p>
                                <p class="product-description">Eco-friendly biological treatment</p>
                                <a href="#" class="btn btn-agro">Add to Cart</a>
                                <a href="#" class="btn btn-outline-agro">Details</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 5 -->
                    <div class="col-md-4">
                        <div class="product-card">
                            <div class="product-img-container">
                                <img src="assets/angro 1.jpg" class="product-img" alt="AgroFungi Protector">
                            </div>
                            <div class="product-body">
                                <h5 class="product-title">AgroFungi Protector</h5>
                                <p class="product-price">$19.00</p>
                                <p class="product-description">Advanced fungal disease prevention</p>
                                <a href="#" class="btn btn-agro">Add to Cart</a>
                                <a href="#" class="btn btn-outline-agro">Details</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product 6 -->
                    <div class="col-md-4">
                        <div class="product-card">
                            <div class="product-img-container">
                                <img src="assets/angro 10.jpg" class="product-img" alt="BugStop Insect Killer">
                            </div>
                            <div class="product-body">
                                <h5 class="product-title">BugStop Insect Killer</h5>
                                <p class="product-price">$23.00</p>
                                <p class="product-description">Fast-acting insect elimination</p>
                                <a href="#" class="btn btn-agro">Add to Cart</a>
                                <a href="#" class="btn btn-outline-agro">Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <nav aria-label="Product pagination" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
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
</body>

</html>