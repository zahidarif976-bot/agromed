<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroMed - Orders</title>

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

        /* Orders Filter */
        .orders-filter {
            background: #f1f8e9;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #c8e6c9;
        }

        .filter-title {
            color: #2e7d32;
            font-weight: 600;
            margin-bottom: 15px;
        }

        /* Order Cards */
        .order-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid #e8f5e9;
            transition: all 0.3s;
        }

        .order-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e8f5e9;
        }

        .order-id {
            font-weight: 600;
            color: #2e7d32;
        }

        .order-date {
            color: #616161;
        }

        .order-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-delivered {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .status-processing {
            background: #fff3e0;
            color: #f57c00;
        }

        .status-shipped {
            background: #e3f2fd;
            color: #1976d2;
        }

        .status-cancelled {
            background: #ffebee;
            color: #d32f2f;
        }

        .order-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .order-items {
            display: flex;
            align-items: center;
        }

        .order-item-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
            border: 1px solid #e8f5e9;
        }

        .order-total {
            font-weight: 600;
            color: #2e7d32;
            font-size: 1.1rem;
        }

        .order-actions {
            display: flex;
            gap: 10px;
        }

        .btn-agro {
            background: #4caf50;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
            font-weight: 500;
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
            font-weight: 500;
        }

        .btn-outline-agro:hover {
            background: #4caf50;
            color: white;
        }

        /* Order Timeline */
        .order-timeline {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e8f5e9;
        }

        .timeline-title {
            font-weight: 600;
            color: #2e7d32;
            margin-bottom: 15px;
        }

        .timeline-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-bottom: 30px;
        }

        .timeline-steps::before {
            content: "";
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 2px;
            background: #e8f5e9;
            z-index: 1;
        }

        .timeline-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .timeline-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #e8f5e9;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            color: #616161;
        }

        .timeline-step.active .timeline-icon {
            background: #4caf50;
            color: white;
        }

        .timeline-label {
            font-size: 0.8rem;
            color: #616161;
            text-align: center;
        }

        .timeline-step.active .timeline-label {
            color: #2e7d32;
            font-weight: 500;
        }

        /* Empty State */
        .empty-orders {
            text-align: center;
            padding: 50px 0;
        }

        .empty-orders-icon {
            font-size: 4rem;
            color: #c8e6c9;
            margin-bottom: 20px;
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
        
    <!-- Orders Section -->
    <div class="container my-5">
        <h2 class="section-title">My Orders</h2>
        
        <!-- Orders Filter -->
        <div class="orders-filter">
            <h5 class="filter-title">Filter Orders</h5>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <select class="form-select">
                        <option selected>All Status</option>
                        <option>Processing</option>
                        <option>Shipped</option>
                        <option>Delivered</option>
                        <option>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <select class="form-select">
                        <option selected>Last 30 days</option>
                        <option>Last 3 months</option>
                        <option>Last 6 months</option>
                        <option>Last year</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <input type="text" class="form-control" placeholder="Search by order ID">
                </div>
                <div class="col-md-2 mb-3">
                    <button class="btn btn-agro w-100">Apply</button>
                </div>
            </div>
        </div>
        
        <!-- Order List -->
        <!-- Order 1 -->
        <div class="order-card">
            <div class="order-header">
                <div>
                    <div class="order-id">Order #AG12345</div>
                    <div class="order-date">Placed on January 15, 2025</div>
                </div>
                <span class="order-status status-delivered">Delivered</span>
            </div>
            
            <div class="order-details">
                <div class="order-items">
                    <img src="assets/angro 5.jpg" class="order-item-img" alt="CropCare Fungicide">
                    <img src="assets/angro28.jpg" class="order-item-img" alt="PestShield Insecticide">
                    <span>2 items</span>
                </div>
                <div class="order-total">$45.00</div>
            </div>
            
            <div class="order-timeline">
                <h6 class="timeline-title">Order Status</h6>
                <div class="timeline-steps">
                    <div class="timeline-step active">
                        <div class="timeline-icon"><i class="fas fa-check"></i></div>
                        <div class="timeline-label">Ordered</div>
                    </div>
                    <div class="timeline-step active">
                        <div class="timeline-icon"><i class="fas fa-check"></i></div>
                        <div class="timeline-label">Processed</div>
                    </div>
                    <div class="timeline-step active">
                        <div class="timeline-icon"><i class="fas fa-check"></i></div>
                        <div class="timeline-label">Shipped</div>
                    </div>
                    <div class="timeline-step active">
                        <div class="timeline-icon"><i class="fas fa-check"></i></div>
                        <div class="timeline-label">Delivered</div>
                    </div>
                </div>
            </div>
            
            <div class="order-actions">
                <button class="btn btn-outline-agro">View Details</button>
                <button class="btn btn-outline-agro">Reorder</button>
                <button class="btn btn-outline-agro">Download Invoice</button>
            </div>
        </div>
        
        <!-- Order 2 -->
        <div class="order-card">
            <div class="order-header">
                <div>
                    <div class="order-id">Order #AG12346</div>
                    <div class="order-date">Placed on February 2, 2025</div>
                </div>
                <span class="order-status status-processing">Processing</span>
            </div>
            
            <div class="order-details">
                <div class="order-items">
                    <img src="assets/angro29.jpg" class="order-item-img" alt="AgroGrow NPK Fertilizer">
                    <span>1 item</span>
                </div>
                <div class="order-total">$32.00</div>
            </div>
            
            <div class="order-timeline">
                <h6 class="timeline-title">Order Status</h6>
                <div class="timeline-steps">
                    <div class="timeline-step active">
                        <div class="timeline-icon"><i class="fas fa-check"></i></div>
                        <div class="timeline-label">Ordered</div>
                    </div>
                    <div class="timeline-step active">
                        <div class="timeline-icon"><i class="fas fa-check"></i></div>
                        <div class="timeline-label">Processed</div>
                    </div>
                    <div class="timeline-step">
                        <div class="timeline-icon"><i class="fas fa-shipping-fast"></i></div>
                        <div class="timeline-label">Shipped</div>
                    </div>
                    <div class="timeline-step">
                        <div class="timeline-icon"><i class="fas fa-home"></i></div>
                        <div class="timeline-label">Delivered</div>
                    </div>
                </div>
            </div>
            
            <div class="order-actions">
                <button class="btn btn-outline-agro">View Details</button>
                <button class="btn btn-outline-agro">Track Order</button>
                <button class="btn btn-outline-agro">Cancel Order</button>
            </div>
        </div>
        
        <!-- Order 3 -->
        <div class="order-card">
            <div class="order-header">
                <div>
                    <div class="order-id">Order #AG12347</div>
                    <div class="order-date">Placed on February 10, 2025</div>
                </div>
                <span class="order-status status-shipped">Shipped</span>
            </div>
            
            <div class="order-details">
                <div class="order-items">
                    <img src="assets/angro32.jpg" class="order-item-img" alt="GreenGuard Bio Solution">
                    <img src="assets/angro 1.jpg" class="order-item-img" alt="AgroFungi Protector">
                    <span>2 items</span>
                </div>
                <div class="order-total">$37.00</div>
            </div>
            
            <div class="order-timeline">
                <h6 class="timeline-title">Order Status</h6>
                <div class="timeline-steps">
                    <div class="timeline-step active">
                        <div class="timeline-icon"><i class="fas fa-check"></i></div>
                        <div class="timeline-label">Ordered</div>
                    </div>
                    <div class="timeline-step active">
                        <div class="timeline-icon"><i class="fas fa-check"></i></div>
                        <div class="timeline-label">Processed</div>
                    </div>
                    <div class="timeline-step active">
                        <div class="timeline-icon"><i class="fas fa-shipping-fast"></i></div>
                        <div class="timeline-label">Shipped</div>
                    </div>
                    <div class="timeline-step">
                        <div class="timeline-icon"><i class="fas fa-home"></i></div>
                        <div class="timeline-label">Delivered</div>
                    </div>
                </div>
            </div>
            
            <div class="order-actions">
                <button class="btn btn-outline-agro">View Details</button>
                <button class="btn btn-outline-agro">Track Order</button>
            </div>
        </div>
        
        <!-- Pagination -->
        <nav aria-label="Orders pagination" class="mt-5">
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