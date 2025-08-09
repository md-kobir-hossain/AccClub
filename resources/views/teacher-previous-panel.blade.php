<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfect Professional Profile Card</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        --primary-color: #667eea;
        --secondary-color: #764ba2;
        --success-color: #10b981;
        --text-primary: #1a1a1a;
        --text-secondary: #6b7280;
        --border-color: #e2e8f0;
        --background-light: #f8fafc;
        --shadow-light: rgba(0, 0, 0, 0.1);
        --shadow-medium: rgba(0, 0, 0, 0.25);
        --shadow-heavy: rgba(0, 0, 0, 0.35);
        --border-radius-sm: 8px;
        --border-radius-md: 12px;
        --border-radius-lg: 20px;
        --border-radius-xl: 24px;
        --transition-fast: 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-medium: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-slow: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        --gold-accent: #FFD700;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        min-height: 100vh;
        font-family: 'Inter', sans-serif;
        padding-top: 70px;
        background-color: #f8f9fa;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at 20% 80%, rgba(102, 126, 234, 0.3) 0%, transparent 50%),
                    radial-gradient(circle at 80% 20%, rgba(118, 75, 162, 0.3) 0%, transparent 50%);
        pointer-events: none;
        z-index: -1;
    }

    /* ==================== */
    /* Navbar */
    /* ==================== */
    #main-navbar {
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        transition: var(--transition-medium);
        backdrop-filter: blur(10px);
        background: linear-gradient(to right, #590101, #0b3610);
        z-index: 1030;
        border-bottom: 3px solid var(--gold-accent);
    }

    .navbar-brand {
        font-weight: 700;
        color: white !important;
        letter-spacing: 0.5px;
    }

    .navbar-brand img {
        border-radius: 50%;
        border: 2px solid var(--gold-accent);
        transition: var(--transition-medium);
    }

    .navbar-brand:hover img {
        transform: rotate(15deg);
    }

    .profile-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        perspective: 1200px;
        position: relative;
        margin: 100px auto 30px;
        max-width: 1200px;
        margin-top:-1px;
    }

    .profile-heading {
        position: relative;
        color: var(--text-primary);
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        margin-bottom: 40px;
        text-align: center;
        font-size: 1.5rem;
    }

    .profile-heading::before,
    .profile-heading::after {
        content: "✧";
        color: var(--gold-accent);
        margin: 0 15px;
        font-size: 1.2rem;
    }

    .profile-card {
        width: 330px;
        background: linear-gradient(145deg, #fdfdfc, #faf4f4, #fce9ec);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: var(--border-radius-xl);
        overflow: hidden;
        position: relative;
        box-shadow:
            0 25px 50px -12px var(--shadow-medium),
            0 0 0 1px rgba(255, 255, 259, 0.1),
            inset 0 1px 0 rgba(255, 255, 000, 0.2);
        transition: all var(--transition-slow);
        transform-style: preserve-3d;
        animation: cardEntrance 1s ease-out;
    }

    @keyframes cardEntrance {
        0% {
            opacity: 0;
            transform: translateY(50px) rotateX(10deg);
        }
        100% {
            opacity: 1;
            transform: translateY(0) rotateX(0);
        }
    }

    .profile-card:hover {
        transform: translateY(-15px) rotateX(3deg) rotateY(-2deg);
        box-shadow:
            0 40px 80px -12px var(--shadow-heavy),
            0 0 0 1px rgba(255, 255, 255, 0.15),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
    }

    .card-header {
        height: 250px;
        background: var(--primary-gradient);
        position: relative;
        overflow: hidden;
    }

    .card-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background:
            radial-gradient(circle at 30% 20%, rgba(255, 255, 255, 0.15) 0%, transparent 40%),
            radial-gradient(circle at 70% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 40%);
        animation: shimmer 3s ease-in-out infinite;
    }

    @keyframes shimmer {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
    }

    .status-indicator {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 12px;
        height: 12px;
        background-color: #4ade80;
        border-radius: 50%;
        border: 2px solid white;
        z-index: 3;
        box-shadow: 0 0 10px rgba(74, 222, 128, 0.7);
    }

    .geometric-shapes {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }

    .shape {
        position: absolute;
        background: rgba(255, 255, 255, 0.12);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
        backdrop-filter: blur(2px);
    }

    .shape:nth-child(1) {
        width: 80px;
        height: 80px;
        top: 15%;
        left: 8%;
        animation-delay: 0s;
        background: rgba(255, 215, 0, 0.15);
    }

    .shape:nth-child(2) {
        width: 60px;
        height: 60px;
        top: 60%;
        right: 10%;
        animation-delay: 2.5s;
        background: rgba(255, 255, 255, 0.1);
    }

    .shape:nth-child(3) {
        width: 40px;
        height: 40px;
        top: 35%;
        left: 75%;
        animation-delay: 5s;
        background: rgba(255, 215, 0, 0.1);
    }

    .shape:nth-child(4) {
        width: 30px;
        height: 30px;
        top: 75%;
        left: 25%;
        animation-delay: 1.5s;
        background: rgba(255, 255, 255, 0.08);
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0px) rotate(0deg) scale(1);
            opacity: 0.8;
        }
        33% {
            transform: translateY(-15px) rotate(120deg) scale(1.1);
            opacity: 1;
        }
        66% {
            transform: translateY(-5px) rotate(240deg) scale(0.9);
            opacity: 0.9;
        }
    }

    .profile-image {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        border: 4px solid rgba(255, 255, 255, 0.9);
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        position: absolute;
        top: 120px;
        left: 50%;
        transform: translateX(-50%);
        box-shadow:
            0 20px 40px rgba(0, 0, 0, 0.15),
            inset 0 2px 4px rgba(255, 255, 255, 0.1);
        transition: all var(--transition-medium);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.5rem;
        color: var(--primary-color);
        overflow: hidden;
        animation: imageEntrance 1.2s ease-out 0.3s both;
        z-index: 3;
    }

    .profile-image::before {
        content: '';
        position: absolute;
        inset: -5px;
        border-radius: 50%;
        padding: 5px;
        background: linear-gradient(45deg, var(--gold-accent), var(--primary-color));
        -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        pointer-events: none;
    }

    @keyframes imageEntrance {
        0% {
            opacity: 0;
            transform: translateX(-50%) scale(0.5) rotate(180deg);
        }
        100% {
            opacity: 1;
            transform: translateX(-50%) scale(1) rotate(0deg);
        }
    }

    .profile-image:hover {
        transform: translateX(-50%) scale(1.08);
        box-shadow:
            0 25px 50px rgba(0, 0, 0, 0.2),
            inset 0 2px 4px rgba(255, 255, 255, 0.2);
    }

    .profile-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        transition: all var(--transition-medium);
    }

    .card-body {
        text-align: center;
        position: relative;
        z-index: 2;
        padding: 15px 7px 7px;
    }

    .profile-name {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 8px;
        letter-spacing: -0.5px;
        animation: textSlideUp 0.8s ease-out 0.6s both;
        position: relative;
        display: inline-block;
    }

    .profile-name::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 2px;
        background: var(--gold-accent);
        border-radius: 2px;
    }

    .profile-title {
        font-size: 1rem;
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        animation: textSlideUp 0.8s ease-out 0.8s both;
    }

    .profile-department {
        font-size: 0.9rem;
        color: var(--text-secondary);
        margin-bottom: 24px;
        line-height: 1.5;
        padding: 0 10px;
    }

    @keyframes textSlideUp {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .social-links {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 24px;
        animation: socialSlideUp 0.8s ease-out 1.2s both;
    }

    @keyframes socialSlideUp {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .social-link {
        width: 44px;
        height: 44px;
        border-radius: var(--border-radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-secondary) !important;
        font-size: 1.1rem;
        transition: all var(--transition-medium);
        background: rgba(248, 250, 252, 0.9) !important;
        border: 2px solid transparent;
        position: relative;
        overflow: hidden;
        text-decoration: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }

    .social-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        transition: left var(--transition-medium);
        z-index: 1;
    }

    .social-link i {
        position: relative;
        z-index: 2;
        transition: all var(--transition-medium);
    }

    .social-link.facebook:hover {
        border-color: #1877f2;
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(24, 119, 242, 0.4);
    }

    .social-link.facebook::before {
        background: #1877f2;
    }

    .social-link.instagram:hover {
        border-color: #e4405f;
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(228, 64, 95, 0.4);
    }

    .social-link.instagram::before {
        background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
    }

    .social-link.linkedin:hover {
        border-color: #0077b5;
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0, 119, 181, 0.4);
    }

    .social-link.linkedin::before {
        background: #0077b5;
    }

    .social-link:hover::before {
        left: 0;
    }

    .social-link:hover i {
        color: white;
        transform: scale(1.1);
    }

    .card-decoration {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 8px;
        background: linear-gradient(90deg, var(--gold-accent), var(--primary-color), var(--gold-accent));
        background-size: 200% auto;
        animation: gradientFlow 3s linear infinite;
    }

    @keyframes gradientFlow {
        0% {
            background-position: 0% center;
        }
        100% {
            background-position: 200% center;
        }
    }

    @media (max-width: 480px) {
        .profile-card {
            width: 320px;
        }
       
        .card-body {
            padding: 80px 20px 20px;
        }
       
        .profile-name {
            font-size: 1.6rem;
        }
       
        .profile-title {
            font-size: 0.9rem;
        }

        .profile-department {
            font-size: 0.85rem;
        }

        .social-links {
            gap: 15px;
        }
       
        .social-link {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
    }

    /* Accessibility improvements */
    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }

    /* Focus styles for accessibility */
    .social-link:focus {
        outline: 2px solid var(--primary-color);
        outline-offset: 2px;
    }

    /* High contrast mode support */
    @media (prefers-contrast: high) {
        .profile-card {
            border: 2px solid var(--text-primary);
        }
    }

</style>

<body>
    <nav id="main-navbar" class="navbar navbar-expand-lg px-3 fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/acclogo.jpg') }}" alt="Accounting Wizard Logo" width="40" height="40" class="d-inline-block align-text-top me-2 img-fluid">
                Accounting Wizard
            </a>
            <div class="text-center">
                <p class="h5 fw-bold text-white bg-primary py-2 px-4 rounded shadow-sm d-inline-block">
                    Faculty Former Panel
                </p>
            </div>
        </div>
    </nav>

    @foreach ($data as $item)
        <div class="text-center my-3">
            <div class="badge bg-primary fs-5 px-4 py-2 rounded-pill shadow-sm">
                {{ $item->timeperiod }}
            </div>
        </div>

        <!-- Profile Card -->
        <div class="profile-container">
            <h5 class="profile-heading">{{ $item->role }}</h5>
            <div class="profile-card">
                <!-- Online Status Indicator -->
                <div class="status-indicator" title="Online" role="status" aria-label="User is online"></div>

                <!-- Card Header with Geometric Shapes -->
                <div class="card-header">
                    <img src="{{ asset('images/' . $item->image) }}" class="card-img-top img-fluid" alt="{{ $item->role }} Image" />
                </div>

                <!-- Card Body -->
                <div class="card-body">
                    <h3 class="profile-name">{{ $item->name }}</h3>
                    <p class="profile-title">{{ $item->role }}</p>
                    <p class="profile-department">{{ $item->department }}</p>

                    <!-- Social Media Links -->
                    <div class="social-links" role="list">
                        @if(!empty($item->facebook))
                            <a href="{{ $item->facebook }}" class="social-link facebook" role="listitem" title="Facebook Profile" aria-label="Visit Facebook profile">
                                <i class="fab fa-facebook-f" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if(!empty($item->instagram))
                            <a href="{{ $item->instagram }}" class="social-link instagram" role="listitem" title="Instagram Profile" aria-label="Visit Instagram profile">
                                <i class="fab fa-instagram" aria-hidden="true"></i>
                            </a>
                        @endif
                        @if(!empty($item->linkedin))
                            <a href="{{ $item->linkedin }}" class="social-link linkedin" role="listitem" title="LinkedIn Profile" aria-label="Visit LinkedIn profile">
                                <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @include('footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>