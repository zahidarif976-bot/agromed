<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroMed - Blog</title>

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

        /* Blog Cards */
        .blog-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
            margin-bottom: 30px;
            border: 1px solid #e8f5e9;
        }

        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .blog-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .blog-body {
            padding: 20px;
        }

        .blog-category {
            font-size: 0.85rem;
            color: #4caf50;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .blog-title {
            font-weight: 600;
            color: #2e7d32;
            margin-bottom: 10px;
            font-size: 1.25rem;
        }

        .blog-excerpt {
            color: #616161;
            margin-bottom: 15px;
        }

        .blog-meta {
            display: flex;
            align-items: center;
            color: #9e9e9e;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .blog-meta i {
            margin-right: 5px;
        }

        .blog-meta div {
            margin-right: 15px;
        }

        .btn-read-more {
            background: #4caf50;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .btn-read-more:hover {
            background: #2e7d32;
        }

        /* Sidebar */
        .blog-sidebar {
            background: #f1f8e9;
            border-radius: 12px;
            padding: 20px;
            height: fit-content;
            border: 1px solid #c8e6c9;
        }

        .sidebar-title {
            color: #2e7d32;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #c8e6c9;
        }

        /* Categories */
        .category-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .category-item {
            margin-bottom: 10px;
        }

        .category-link {
            display: flex;
            justify-content: space-between;
            color: #616161;
            text-decoration: none;
            padding: 8px 0;
            transition: all 0.3s;
        }

        .category-link:hover {
            color: #2e7d32;
        }

        .category-count {
            background: #4caf50;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
        }

        /* Recent Posts */
        .recent-post {
            display: flex;
            margin-bottom: 15px;
        }

        .recent-post-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
        }

        .recent-post-title {
            font-weight: 500;
            color: #2e7d32;
            margin-bottom: 5px;
            font-size: 0.95rem;
        }

        .recent-post-date {
            color: #9e9e9e;
            font-size: 0.8rem;
        }

        /* Tags */
        .tags-cloud {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tag {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            transition: all 0.3s;
            text-decoration: none;
        }

        .tag:hover {
            background: #4caf50;
            color: white;
        }

        /* Newsletter */
        .newsletter-form {
            background: #e8f5e9;
            padding: 20px;
            border-radius: 12px;
            margin-top: 30px;
        }

        /* Pagination */
        .pagination .page-link {
            color: #4caf50;
        }

        .pagination .page-item.active .page-link {
            background-color: #4caf50;
            border-color: #4caf50;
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
        

    <!-- Blog Section -->
    <div class="container my-5">
        <h2 class="section-title">AgroMed Blog</h2>
        <p class="text-center text-muted mb-5">Latest news, tips, and insights for modern farming</p>
        
        <div class="row">
            <!-- Blog Content -->
            <div class="col-md-8">
                <!-- Featured Post -->
                <div class="blog-card">
                    <img src="assets/angro 2.jpg" class="blog-img" alt="Crop Protection">
                    <div class="blog-body">
                        <div class="blog-category">CROP PROTECTION</div>
                        <h3 class="blog-title">Effective Strategies for Pest Management in Modern Farming</h3>
                        <p class="blog-excerpt">Learn about the latest integrated pest management techniques that can help protect your crops while minimizing environmental impact. Discover how to identify common pests and implement effective control measures.</p>
                        <div class="blog-meta">
                            <div><i class="far fa-user"></i> Admin</div>
                            <div><i class="far fa-calendar"></i> Feb 15, 2025</div>
                            <div><i class="far fa-clock"></i> 5 min read</div>
                        </div>
                        <a href="#" class="btn btn-read-more">Read More</a>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Post 1 -->
                    <div class="col-md-6">
                        <div class="blog-card">
                            <img src="assets/angro 4.jpg" class="blog-img" alt="Soil Health">
                            <div class="blog-body">
                                <div class="blog-category">SOIL HEALTH</div>
                                <h3 class="blog-title">Improving Soil Fertility with Organic Amendments</h3>
                                <p class="blog-excerpt">Discover how organic matter can transform your soil health and increase crop yields naturally. Learn about different types of organic amendments and their benefits.</p>
                                <div class="blog-meta">
                                    <div><i class="far fa-calendar"></i> Feb 10, 2025</div>
                                    <div><i class="far fa-clock"></i> 4 min read</div>
                                </div>
                                <a href="#" class="btn btn-read-more">Read More</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Post 2 -->
                    <div class="col-md-6">
                        <div class="blog-card">
                            <img src="assets/angro 5.jpg" class="blog-img" alt="Fungicide">
                            <div class="blog-body">
                                <div class="blog-category">DISEASE CONTROL</div>
                                <h3 class="blog-title">Understanding Fungal Diseases in Crops</h3>
                                <p class="blog-excerpt">Identify common fungal diseases and learn effective prevention and treatment methods. Early detection is key to protecting your harvest from devastating fungal infections.</p>
                                <div class="blog-meta">
                                    <div><i class="far fa-calendar"></i> Feb 5, 2025</div>
                                    <div><i class="far fa-clock"></i> 6 min read</div>
                                </div>
                                <a href="#" class="btn btn-read-more">Read More</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Post 3 -->
                    <div class="col-md-6">
                        <div class="blog-card">
                            <img src="assets/angro29.jpg" class="blog-img" alt="Fertilizer">
                            <div class="blog-body">
                                <div class="blog-category">NUTRITION</div>
                                <h3 class="blog-title">The Role of NPK Fertilizers in Crop Growth</h3>
                                <p class="blog-excerpt">A comprehensive guide to understanding nitrogen, phosphorus, and potassium requirements for different crops. Learn how to balance these essential nutrients for optimal growth.</p>
                                <div class="blog-meta">
                                    <div><i class="far fa-calendar"></i> Jan 28, 2025</div>
                                    <div><i class="far fa-clock"></i> 7 min read</div>
                                </div>
                                <a href="#" class="btn btn-read-more">Read More</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Post 4 -->
                    <div class="col-md-6">
                        <div class="blog-card">
                            <img src="assets/angro32.jpg" class="blog-img" alt="Bio Solution">
                            <div class="blog-body">
                                <div class="blog-category">BIO SOLUTIONS</div>
                                <h3 class="blog-title">Eco-Friendly Pest Control Solutions</h3>
                                <p class="blog-excerpt">Explore biological control methods that are safe for the environment and effective against pests. Discover how beneficial insects and natural predators can protect your crops.</p>
                                <div class="blog-meta">
                                    <div><i class="far fa-calendar"></i> Jan 20, 2025</div>
                                    <div><i class="far fa-clock"></i> 5 min read</div>
                                </div>
                                <a href="#" class="btn btn-read-more">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <nav aria-label="Blog pagination" class="mt-5">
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
            
            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="blog-sidebar">
                    <!-- Search -->
                    <div class="mb-4">
                        <h5 class="sidebar-title">Search</h5>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search articles...">
                            <button class="btn btn-agro">Search</button>
                        </div>
                    </div>
                    
                    <!-- Categories -->
                    <div class="mb-4">
                        <h5 class="sidebar-title">Categories</h5>
                        <ul class="category-list">
                            <li class="category-item">
                                <a href="#" class="category-link">
                                    <span>Crop Protection</span>
                                    <span class="category-count">12</span>
                                </a>
                            </li>
                            <li class="category-item">
                                <a href="#" class="category-link">
                                    <span>Soil Health</span>
                                    <span class="category-count">8</span>
                                </a>
                            </li>
                            <li class="category-item">
                                <a href="#" class="category-link">
                                    <span>Disease Control</span>
                                    <span class="category-count">15</span>
                                </a>
                            </li>
                            <li class="category-item">
                                <a href="#" class="category-link">
                                    <span>Crop Nutrition</span>
                                    <span class="category-count">10</span>
                                </a>
                            </li>
                            <li class="category-item">
                                <a href="#" class="category-link">
                                    <span>Bio Solutions</span>
                                    <span class="category-count">7</span>
                                </a>
                            </li>
                            <li class="category-item">
                                <a href="#" class="category-link">
                                    <span>Farming Techniques</span>
                                    <span class="category-count">9</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Recent Posts -->
                    <div class="mb-4">
                        <h5 class="sidebar-title">Recent Posts</h5>
                        <div class="recent-post">
                            <img src="assets/angro 1.jpg" class="recent-post-img" alt="Recent Post">
                            <div>
                                <div class="recent-post-title">Best Practices for Fertilizer Application</div>
                                <div class="recent-post-date">Feb 12, 2025</div>
                            </div>
                        </div>
                        <div class="recent-post">
                            <img src="assets/angro 10.jpg" class="recent-post-img" alt="Recent Post">
                            <div>
                                <div class="recent-post-title">Water Management in Agriculture</div>
                                <div class="recent-post-date">Feb 8, 2025</div>
                            </div>
                        </div>
                        <div class="recent-post">
                            <img src="assets/angro14.jpg" class="recent-post-img" alt="Recent Post">
                            <div>
                                <div class="recent-post-title">Organic Farming Methods</div>
                                <div class="recent-post-date">Feb 3, 2025</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tags -->
                    <div class="mb-4">
                        <h5 class="sidebar-title">Popular Tags</h5>
                        <div class="tags-cloud">
                            <a href="#" class="tag">Pests</a>
                            <a href="#" class="tag">Fertilizers</a>
                            <a href="#" class="tag">Soil</a>
                            <a href="#" class="tag">Disease</a>
                            <a href="#" class="tag">Organic</a>
                            <a href="#" class="tag">Crops</a>
                            <a href="#" class="tag">Nutrition</a>
                            <a href="#" class="tag">Protection</a>
                            <a href="#" class="tag">Bio</a>
                            <a href="#" class="tag">Farming</a>
                        </div>
                    </div>
                    
                    <!-- Newsletter -->
                    <div class="newsletter-form">
                        <h5 class="sidebar-title">Subscribe to Newsletter</h5>
                        <p>Get the latest farming tips and updates directly to your inbox.</p>
                        <div class="input-group mb-3">
                            <input type="email" class="form-control" placeholder="Your email address">
                            <button class="btn btn-agro">Subscribe</button>
                        </div>
                    </div>
                </div>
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