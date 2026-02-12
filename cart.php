<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroMed - Cart</title>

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

        /* Cart Items */
        .cart-item {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid #e8f5e9;
        }

        .cart-item-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }

        .cart-item-title {
            font-weight: 600;
            color: #2e7d32;
            margin-bottom: 5px;
        }

        .cart-item-price {
            color: #e53935;
            font-weight: bold;
        }

        .quantity-control {
            display: flex;
            align-items: center;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #4caf50;
            background: white;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .quantity-input {
            width: 50px;
            height: 30px;
            text-align: center;
            margin: 0 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btn-remove {
            color: #e53935;
            background: none;
            border: none;
            cursor: pointer;
        }

        .btn-remove:hover {
            color: #c62828;
        }

        /* Summary Card */
        .summary-card {
            background: #f1f8e9;
            border-radius: 12px;
            padding: 25px;
            height: fit-content;
            border: 1px solid #c8e6c9;
        }

        .summary-title {
            color: #2e7d32;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #c8e6c9;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 1.2rem;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #c8e6c9;
            color: #2e7d32;
        }

        .btn-agro {
            background: #4caf50;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            transition: all 0.3s;
            width: 100%;
            font-weight: 600;
        }

        .btn-agro:hover {
            background: #2e7d32;
        }

        .btn-outline-agro {
            border: 1px solid #4caf50;
            color: #4caf50;
            padding: 12px 20px;
            border-radius: 8px;
            transition: all 0.3s;
            width: 100%;
            font-weight: 600;
        }

        .btn-outline-agro:hover {
            background: #4caf50;
            color: white;
        }

        /* Button Container */
        .cart-buttons {
            display: flex;
            gap: 15px;
            justify-content: space-between;
            margin-top: 20px;
        }

        .cart-buttons .btn {
            flex: 1;
            min-width: 160px;
        }

        /* Empty Cart */
        .empty-cart {
            text-align: center;
            padding: 50px 0;
        }

        .empty-cart-icon {
            font-size: 5rem;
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

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .cart-buttons {
                flex-direction: column;
            }
            
            .cart-buttons .btn {
                width: 100%;
            }
            
            .quantity-control {
                justify-content: center;
                margin: 10px 0;
            }
            
            .cart-item-img {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>

<body>
     <?php
        include 'nav.php';
    ?>                   
          

    <!-- Cart Section -->
    <div class="container my-5">
        <h2 class="section-title">Your Shopping Cart</h2>
        
        <div class="row">
            <!-- Cart Items -->
            <div class="col-md-8">
                <!-- Cart Item 1 -->
                <div class="cart-item">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <img src="assets/angro 10.jpg" class="cart-item-img" alt="CropCare Fungicide">
                        </div>
                        <div class="col-md-4">
                            <h5 class="cart-item-title">CropCare Fungicide</h5>
                            <p class="cart-item-price">$20.00</p>
                        </div>
                        <div class="col-md-3">
                            <div class="quantity-control">
                                <button class="quantity-btn">-</button>
                                <input type="text" class="quantity-input" value="1">
                                <button class="quantity-btn">+</button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <p class="cart-item-price">$20.00</p>
                        </div>
                        <div class="col-md-1">
                            <button class="btn-remove">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Cart Item 2 -->
                <div class="cart-item">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <img src="assets/angro14.jpg" class="cart-item-img" alt="PestShield Insecticide">
                        </div>
                        <div class="col-md-4">
                            <h5 class="cart-item-title">PestShield Insecticide</h5>
                            <p class="cart-item-price">$25.00</p>
                        </div>
                        <div class="col-md-3">
                            <div class="quantity-control">
                                <button class="quantity-btn">-</button>
                                <input type="text" class="quantity-input" value="1">
                                <button class="quantity-btn">+</button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <p class="cart-item-price">$25.00</p>
                        </div>
                        <div class="col-md-1">
                            <button class="btn-remove">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Continue Shopping and Update Cart Buttons -->
                <div class="cart-buttons">
                    <a href="products.html" class="btn btn-outline-agro">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                    <button class="btn btn-agro">
                        <i class="fas fa-sync-alt"></i> Update Cart
                    </button>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="col-md-4">
                <div class="summary-card">
                    <h4 class="summary-title">Order Summary</h4>
                    
                    <div class="summary-item">
                        <span>Subtotal</span>
                        <span>$45.00</span>
                    </div>
                    
                    <div class="summary-item">
                        <span>Shipping</span>
                        <span>$5.00</span>
                    </div>
                    
                    <div class="summary-item">
                        <span>Tax</span>
                        <span>$4.50</span>
                    </div>
                    
                    <div class="summary-total">
                        <span>Total</span>
                        <span>$54.50</span>
                    </div>
                    
                    <div class="mt-4">
                        <a href="checkout.html" class="btn btn-agro mb-3">Proceed to Checkout</a>
                        <a href="products.html" class="btn btn-outline-agro">Continue Shopping</a>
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
    <script>
        // Quantity control functionality
        document.querySelectorAll('.quantity-btn').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.parentNode.querySelector('.quantity-input');
                let value = parseInt(input.value);
                
                if (this.textContent === '+') {
                    value++;
                } else if (this.textContent === '-' && value > 1) {
                    value--;
                }
                
                input.value = value;
                
                // Update the item total price (you would need to implement this based on your actual product prices)
                const itemPrice = parseFloat(this.closest('.cart-item').querySelector('.cart-item-price').textContent.replace('$', ''));
                const totalElement = this.closest('.cart-item').querySelectorAll('.cart-item-price')[1];
                totalElement.textContent = '$' + (itemPrice * value).toFixed(2);
                
                // Update the order summary (you would need to implement this based on your actual cart logic)
                updateOrderSummary();
            });
        });
        
        // Remove item functionality
        document.querySelectorAll('.btn-remove').forEach(button => {
            button.addEventListener('click', function() {
                this.closest('.cart-item').remove();
                updateOrderSummary();
                
                // Check if cart is empty
                if (document.querySelectorAll('.cart-item').length === 0) {
                    document.querySelector('.cart-items').innerHTML = `
                        <div class="empty-cart">
                            <div class="empty-cart-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <h3>Your cart is empty</h3>
                            <p>Looks like you haven't added anything to your cart yet.</p>
                            <a href="products.html" class="btn btn-agro mt-3">Shop Now</a>
                        </div>
                    `;
                }
            });
        });
        
        // Function to update order summary
        function updateOrderSummary() {
            // This would be implemented based on your actual cart logic
            console.log('Order summary would be updated here');
        }
    </script>
</body>

</html>