<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Accounting Wizard - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" crossorigin="anonymous" />
    
    <style>
        :root {
            --primary-color: #FFD700;
            --secondary-color: #2C3E50;
            --accent-color: #3498DB;
            --text-dark: #2C3E50;
            --text-light: #7F8C8D;
            --gradient-1: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-2: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-3: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: var(--text-dark);
        }

        /* Navbar Styling */
        #main-navbar {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--secondary-color) !important;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar-brand img {
            border-radius: 50%;
            transition: transform 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand:hover img {
            transform: rotate(360deg);
        }

        /* Main Content */
        main {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            margin: 2rem auto;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        /* Animated Heading */
        .animated-heading {
            background: linear-gradient(45deg, #FFD700, #FFA500, #FF6B6B);
            background-size: 300% 300%;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientShift 3s ease infinite;
            font-weight: 800;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Header Section */
        .header {
            position: relative;
            z-index: 2;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--gradient-1);
            border-radius: 2px;
        }

        .header h1 {
            color: white;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
        }

        /* Badge Styling */
        .badge {
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            background: var(--primary-color) !important;
            color: var(--secondary-color) !important;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.4);
            transition: all 0.3s ease;
        }

        .badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.6);
        }

        /* Statistics */
        .stat-item {
            text-align: center;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.3);
        }

        .stat-number {
            color: var(--primary-color);
            display: block;
            font-weight: 800;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .stat-label {
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Card Styling */
        .sweet-card {
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            backdrop-filter: blur(10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .sweet-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-1);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .sweet-card:hover::before {
            transform: scaleX(1);
        }

        .sweet-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        }

        .sweet-card .card-img-top {
            height: 250px;
            object-fit: cover;
            transition: transform 0.4s ease;
            filter: grayscale(20%);
        }

        .sweet-card:hover .card-img-top {
            transform: scale(1.1);
            filter: grayscale(0%);
        }

        .sweet-card .card-body {
            padding: 2rem 1.5rem;
            text-align: center;
            position: relative;
        }

        .sweet-card .card-title {
            color: var(--secondary-color);
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .sweet-card .card-text {
            color: var(--text-light);
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        /* Social Icons */
        .sweet-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .sweet-icons a::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 50%;
            transform: scale(0);
            transition: transform 0.3s ease;
            z-index: -1;
        }

        .sweet-icons a:hover::before {
            transform: scale(1);
        }

        .sweet-icons a i {
            transition: all 0.3s ease;
            z-index: 1;
        }

        .sweet-icons a[href*="facebook"] {
            color: #1877f2;
        }

        .sweet-icons a[href*="facebook"]::before {
            background: #1877f2;
        }

        .sweet-icons a[href*="facebook"]:hover i {
            color: white;
            transform: scale(1.2);
        }

        .sweet-icons a[href*="instagram"] {
            color: #e4405f;
        }

        .sweet-icons a[href*="instagram"]::before {
            background: linear-gradient(45deg, #405de6, #5851db, #833ab4, #c13584, #e1306c, #fd1d1d);
        }

        .sweet-icons a[href*="instagram"]:hover i {
            color: white;
            transform: scale(1.2);
        }

        .sweet-icons a[href*="linkedin"] {
            color: #0077b5;
        }

        .sweet-icons a[href*="linkedin"]::before {
            background: #0077b5;
        }

        .sweet-icons a[href*="linkedin"]:hover i {
            color: white;
            transform: scale(1.2);
        }

        /* President Section */
        .president-section {
            position: relative;
            margin: 4rem 0;
        }

        .president-section::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
        }

        /* Team Grid */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        /* Loading Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .sweet-card {
            animation: fadeInUp 0.6s ease forwards;
        }

        .sweet-card:nth-child(1) { animation-delay: 0.1s; }
        .sweet-card:nth-child(2) { animation-delay: 0.2s; }
        .sweet-card:nth-child(3) { animation-delay: 0.3s; }

        /* Responsive Design */
        @media (max-width: 768px) {
            main {
                margin: 1rem;
                padding: 1rem;
            }

            .header h1 {
                font-size: 2rem;
            }

            .sweet-card {
                margin: 1rem 0;
            }

            .stat-item {
                margin: 0.5rem 0;
            }
        }

        /* No Data Message */
        .no-data-message {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 3rem 2rem;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .no-data-message i {
            font-size: 4rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        /* Floating Elements */
        .floating-element {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) { top: 10%; left: 10%; animation-delay: 0s; }
        .floating-element:nth-child(2) { top: 20%; right: 10%; animation-delay: 2s; }
        .floating-element:nth-child(3) { bottom: 10%; left: 20%; animation-delay: 4s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body>
    <!-- Floating Background Elements -->
    <i class="fas fa-calculator floating-element fa-3x"></i>
    <i class="fas fa-chart-line floating-element fa-2x"></i>
    <i class="fas fa-coins floating-element fa-4x"></i>

    <nav id="main-navbar" class="navbar navbar-expand-lg px-3 mb-3 fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=80&h=80&fit=crop&crop=center" alt="Accounting Wizard Logo" width="40" height="40" class="d-inline-block align-text-top me-2 img-fluid">
                Accounting Wizard
            </a>
        </div>
    </nav>

    <main class="container py-5 mt-5">
        <section id="admin-panel" class="mb-5">
            <div class="text-center mb-4">
                <h4 class="display-5 animated-heading">ADMIN PANEL</h4>
                <p class="lead text-white">Leadership and core team members of Accounting Wizard</p>
            </div>

            <div id="team-data">
                <!-- Sample Data - Replace with your dynamic data -->
                <div class="header text-center mb-5">
                    <h1>Executive Team</h1>
                    <p>Meet our dedicated leadership committed to organizational excellence</p>
                    <span class="badge bg-warning text-dark mb-3">Session: 2024-2025</span>

                    <div class="d-flex justify-content-center mb-4">
                        <div class="stat-item mx-3">
                            <span class="stat-number fs-3 fw-bold">3</span>
                            <span class="stat-label d-block">Leaders</span>
                        </div>
                        <div class="stat-item mx-3">
                            <span class="stat-number fs-3 fw-bold">5+</span>
                            <span class="stat-label d-block">Years Experience</span>
                        </div>
                        <div class="stat-item mx-3">
                            <span class="stat-number fs-3 fw-bold">100%</span>
                            <span class="stat-label d-block">Dedicated</span>
                        </div>
                    </div>
                </div>

                <!-- President Section -->
                <div class="president-section d-flex justify-content-center align-items-center mb-5">
                    <div class="card sweet-card shadow-lg" style="width: 20rem;">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop&crop=face" class="card-img-top img-fluid" alt="President Image" />
                        <div class="card-body text-center">
                            <h4 class="card-title">John Anderson</h4>
                            <p class="card-text">
                                President & CEO
                            </p>
                            <div class="sweet-icons mt-3">
                                <a href="https://facebook.com/johndoe" target="_blank" class="text-decoration-none mx-2"><i class="fab fa-facebook fa-lg"></i></a>
                                <a href="https://instagram.com/johndoe" target="_blank" class="text-decoration-none mx-2"><i class="fab fa-instagram fa-lg"></i></a>
                                <a href="https://linkedin.com/in/johndoe" target="_blank" class="text-decoration-none mx-2"><i class="fab fa-linkedin fa-lg"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Team Members Section -->
                <div class="container president-part mb-5">
                    <div class="row justify-content-center g-4">
                        <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-center">
                            <div class="card sweet-card shadow-sm" style="width: 18rem;">
                                <img src="https://images.unsplash.com/photo-1494790108755-2616c366b2d0?w=400&h=300&fit=crop&crop=face" class="card-img-top img-fluid" alt="Vice President Image" />
                                <div class="card-body text-center">
                                    <h4 class="card-title">Sarah Mitchell</h4>
                                    <p class="card-text">
                                        Vice President
                                    </p>
                                    <div class="sweet-icons mt-3">
                                        <a href="https://facebook.com/sarah" target="_blank" class="text-decoration-none mx-2"><i class="fab fa-facebook fa-lg"></i></a>
                                        <a href="https://instagram.com/sarah" target="_blank" class="text-decoration-none mx-2"><i class="fab fa-instagram fa-lg"></i></a>
                                        <a href="https://linkedin.com/in/sarah" target="_blank" class="text-decoration-none mx-2"><i class="fab fa-linkedin fa-lg"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-center">
                            <div class="card sweet-card shadow-sm" style="width: 18rem;">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=300&fit=crop&crop=face" class="card-img-top img-fluid" alt="Secretary Image" />
                                <div class="card-body text-center">
                                    <h4 class="card-title">Michael Chen</h4>
                                    <p class="card-text">
                                        Secretary & Treasurer
                                    </p>
                                    <div class="sweet-icons mt-3">
                                        <a href="https://facebook.com/michael" target="_blank" class="text-decoration-none mx-2"><i class="fab fa-facebook fa-lg"></i></a>
                                        <a href="https://instagram.com/michael" target="_blank" class="text-decoration-none mx-2"><i class="fab fa-instagram fa-lg"></i></a>
                                        <a href="https://linkedin.com/in/michael" target="_blank" class="text-decoration-none mx-2"><i class="fab fa-linkedin fa-lg"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- No Data Message (Hidden by default) -->
            <div id="no-data-message" class="no-data-message" style="display: none;">
                <i class="fas fa-users-slash"></i>
                <h3 class="text-muted">No Executive Team Data Available</h3>
                <p class="text-muted">Please check back later for updates on our leadership team.</p>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Add smooth scrolling and dynamic effects
        document.addEventListener('DOMContentLoaded', function() {
            // Navbar scroll effect
            const navbar = document.getElementById('main-navbar');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                    navbar.style.backdropFilter = 'blur(20px)';
                } else {
                    navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                }
            });

            // Add stagger animation to cards
            const cards = document.querySelectorAll('.sweet-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });

            // Add parallax effect to floating elements
            const floatingElements = document.querySelectorAll('.floating-element');
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const parallax = scrolled * 0.5;
                
                floatingElements.forEach((element, index) => {
                    const rate = parallax * (index + 1) * 0.1;
                    element.style.transform = `translateY(${rate}px)`;
                });
            });

            // Add hover sound effect (optional)
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-15px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Simulate data loading (you can replace this with actual data fetching)
            setTimeout(() => {
                console.log('Admin panel loaded successfully');
            }, 1000);
        });

        // Function to toggle between data and no-data state
        function toggleDataView(hasData) {
            const teamData = document.getElementById('team-data');
            const noDataMessage = document.getElementById('no-data-message');
            
            if (hasData) {
                teamData.style.display = 'block';
                noDataMessage.style.display = 'none';
            } else {
                teamData.style.display = 'none';
                noDataMessage.style.display = 'block';
            }
        }

        // Example usage: toggleDataView(false); // to show no data message
    </script>
</body>
</html>