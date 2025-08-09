<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Responsive Footer</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>

        .back-to-top-card {
          background: linear-gradient(135deg,  #2e4d39, #092f10, #c14d00);
          border: none;
            border-radius: 0;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .back-to-top-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .back-to-top-card:hover::before {
            left: 100%;
        }
        
        .back-to-top-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 -4px 20px rgba(0,0,0,0.15);
        }
        
        .back-to-top-header {
            background: transparent;
            border: none;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            padding: 15px 20px;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .footer {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: #ecf0f1;
            position: relative;
            overflow: hidden;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.05)"/><circle cx="75" cy="25" r="1" fill="rgba(255,255,255,0.03)"/><circle cx="50" cy="50" r="1" fill="rgba(255,255,255,0.04)"/><circle cx="25" cy="75" r="1" fill="rgba(255,255,255,0.03)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        .footer-content {
            position: relative;
            z-index: 1;
        }
        
        .footer h5 {
            color: #FFD700;
            font-weight: 700;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #FFD700, #FFA500);
            border-radius: 2px;
        }
        
        .footer ul li {
            margin-bottom: 0.8rem;
            transition: all 0.3s ease;
        }
        
        .footer ul li:hover {
            transform: translateX(5px);
        }
        
        .footer ul li a {
            color: #bdc3c7;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            display: inline-block;
        }
        
        .footer ul li a:hover {
            color: #FFD700;
            text-shadow: 0 0 8px rgba(255, 215, 0, 0.3);
        }
        
        .login-link {
            background: linear-gradient(135deg, #4e54c8, #8f94fb) !important;
            color: white !important;
            padding: 12px 24px !important;
            border-radius: 25px !important;
            display: inline-flex !important;
            align-items: center;
            gap: 8px;
            text-decoration: none !important;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(78, 84, 200, 0.3);
            transition: all 0.3s ease;
            margin-top: 1rem;
            border: 2px solid transparent;
        }
        
        .login-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(78, 84, 200, 0.4);
            border-color: rgba(255, 215, 0, 0.3);
            color: white !important;
        }
        
        .contact-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 1.5rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .contact-item:hover {
            background: rgba(255, 215, 0, 0.1);
            transform: scale(1.02);
        }
        
        .contact-item i {
            color: #FFD700;
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }
        
        .builder-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 1.5rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }
        
        .developer-contacts .contact-item {
            margin-bottom: 0.8rem;
            padding: 0.3rem;
            font-size: 0.85rem;
        }
        
        .developer-social {
            display: flex;
            justify-content: center;
            gap: 0.8rem;
            margin-top: 1rem;
        }
        
        .dev-social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: rgba(255, 215, 0, 0.1);
            color: #FFD700;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid rgba(255, 215, 0, 0.3);
            font-size: 0.9rem;
        }
        
        .dev-social-link:hover {
            background: #FFD700;
            color: #2c3e50;
            transform: translateY(-2px) scale(1.1);
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.4);
            border-color: #FFD700;
        }
        
        .builder-info h6 {
            font-weight: 600;
            color: #FFD700;
        }
        
        .builder-info p {
            color: #bdc3c7;
            font-style: italic;
        }
        
        .builder-avatar {
            align-items: center;
            display: flex;
            justify-content: center;
            color: #2c3e50;
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            margin-top: 10px;
            padding: 1rem 0;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            color: #bdc3c7;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .social-link:hover {
            background: #FFD700;
            color: #2c3e50;
            transform: translateY(-3px) scale(1.1);
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
        }
        
        @media (max-width: 768px) {
            .footer h5  {
                font-size: 1.1rem;
                margin-bottom: 1rem;
            }
            
            .contact-info, .builder-info {
                margin-bottom: 1rem;
            }
            
            .login-link {
                display: block !important;
                text-align: center;
                width: 100%;
                max-width: 200px;
            }
            
            .builder-avatar {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Back to Top Card -->
    <div class="card back-to-top-card" onclick="scrollToTop()">
        <div class="back-to-top-header">
            <i class="fas fa-arrow-up me-2"></i>
            Back to Top
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="container py-2">
                <div class="row g-5">
                    
                    <!-- Quick Links -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <h5><i class="fas fa-link me-2"></i>Quick Links</h5>
                        <ul class="list-unstyled">
                            <li><a href="/#scrollspyHeading1"><i class="fas fa-home me-2"></i>Home</a></li>
                            <li><a href="/#scrollspyHeading2"><i class="fas fa-calendar-alt me-2"></i>Events</a></li>
                            <li><a href="/#scrollspyHeading3"><i class="fas fa-calendar-alt me-2"></i>About</a></li>
                            <li><a href="/#scrollspyHeading4"><i class="fas fa-bell me-2"></i>Notices</a></li>
                            <li><a href="/#scrollspyHeading5"><i class="fas fa-calendar-alt me-2"></i>Courses</a></li>
                            <li><a href="/#scrollspyHeading6"><i class="fas fa-cog me-2"></i>Admin Panel</a></li>
                            <li>
                                <a href="http://localhost:8000/log-in" class="login-link">
                                    <i class="fas fa-user-shield"></i>
                                    Admin Log-In
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <h5><i class="fas fa-address-book me-2"></i>Contact Information</h5>
                        <div class="contact-info">
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <span>info@accountingwizard.com</span>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                <span>+123 456 7890</span>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Dhaka, Bangladesh</span>
                            </div>
                        </div>
                    </div>
                
                    <!-- Builder Information -->
                    <div class="col-12 col-lg-4">
                        <h5><i class="fas fa-user-tie me-2"></i>Developer Information</h5>
                        <div class="builder-info">
                            <div class="builder-avatar text-center mb-2">
                                <img src="images/kobir1.jpg" alt="Description of image" width="100" height="100" class="rounded-circle mx-auto d-block">
                            </div>
                            <h6 class="text-light mb-3">Md. Kobir Hossain</h6>                            
                            <!-- Developer Contact -->
                            <div class="developer-contacts mb-3">
                                <div class="contact-item small">
                                    <i class="fas fa-phone"></i>
                                    <span>+880 01986349127</span>
                                </div>
                                <div class="contact-item small">
                                    <i class="fas fa-envelope"></i>
                                    <span>kobir.17372@gmail.com</span>
                                </div>
                            </div>
                            
                            <!-- Developer Social Links -->
                            <div class="developer-social">
                                <a href="https://www.facebook.com/md.kobir.hossain.712952" class="dev-social-link" title="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://www.instagram.com/k_o_b_i_r_/?__pwa=1" class="dev-social-link" title="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="dev-social-link" title="LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="https://github.com/md-kobir-hossain" class="dev-social-link" title="GitHub">
                                    <i class="fab fa-github"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="container">
                    <div class="social-links">
                        <a href="#" class="social-link" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-link" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                    <div class="text-center">
                        <small>&copy; 2025 Accounting Wizard. All rights reserved. | Made with <i class="fas fa-heart text-danger"></i> in Bangladesh</small>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <script>
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
        
        // Add scroll effect to back to top button
        window.addEventListener('scroll', function() {
            const backToTop = document.querySelector('.back-to-top-card');
            if (window.scrollY > 300) {
                backToTop.style.opacity = '1';
                backToTop.style.visibility = 'visible';
            } else {
                backToTop.style.opacity = '0.7';
            }
        });
    </script>
</body>
</html>