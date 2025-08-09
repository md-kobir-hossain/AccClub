<!-- navbar.blade.php -->

<style>




.navbar {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    z-index: 1000;
}

/* 🌈 Glowing Gradient Border */
.navbar::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    height: 4px;
    width: 100%;
    background: linear-gradient(90deg, #667eea, #764ba2, #ff6b6b, #ffa726);
    background-size: 300% 100%;
    animation: navbar-glow 6s ease infinite;
    border-radius: 0 0 20px 20px;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.4);
}

@keyframes navbar-glow {
    0% {
        background-position: 0% 50%;
    }

    50% {
        background-position: 100% 50%;
    }

    100% {
        background-position: 0% 50%;
    }
}

.navbar .nav-link,
.navbar .navbar-brand {
    color: #ffffff !important;
    font-weight: 500;
    transition: color 0.3s ease;
}

.navbar .nav-link:hover {
    color: #ffffff !important;
}

.navbar .nav-link.active {
    color: #fdfeff !important;
    font-weight: 600;
}

.logo-img {
    max-width: 50px;
    height: auto;
    border-radius: 50%;
    margin-right: 10px;
}

.custom-navbar {
    background: linear-gradient(135deg, #d6d5c4, #2e4d39, #092f10, #c14d00);
    background-size: 400% 400%;
    animation: gradientSlide 15s ease infinite;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    z-index: 1000;
}

@keyframes gradientSlide {
    0% {
        background-position: 0% 50%;
    }

    50% {
        background-position: 100% 50%;
    }

    100% {
        background-position: 0% 50%;
    }
}

.nav-link {
    color: #ffffff !important;
    font-weight: 500;
    padding: 8px 15px;
    border-radius: 8px;
    transition: 0.3s ease, color 0.3s ease;
}

.nav-link:hover,
.nav-link:focus {
    background-color: rgba(255, 255, 255, 0.1);
    color: #f9f9f9 !important;
}

.nav-pills .nav-link.active {
    background-color: rgba(255, 255, 255, 0.25) !important;
    color: #14d4ff !important;
    font-weight: 600;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(255, 255, 255, 0.15);
}

.navbar-toggler {
    border-color: rgba(255, 255, 255, 0.5);
}

.navbar-toggler-icon {
    background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
}


/* Apply scroll spacing to all 6 scrollspy targets */
#scrollspyHeading1,
#scrollspyHeading2,
#scrollspyHeading3,
#scrollspyHeading4,
#scrollspyHeading5,
#scrollspyHeading6 {
    scroll-margin-top: 120px;
    /* Adjust based on your navbar height */
}



</style>
<nav id="navbar-example2" class="navbar navbar-expand-lg px-3 mb-3 fixed-top custom-navbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="images/acclogo.jpg" alt="Accounting Wizard Logo" width="40" height="40" class="d-inline-block align-text-top me-2 logo-img">
      Accounting Wizard
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="nav nav-pills ms-auto">
        <li class="nav-item"><a class="nav-link" href="#scrollspyHeading1">HOME</a></li>
        <li class="nav-item"><a class="nav-link" href="#scrollspyHeading2">EVENTS</a></li>
        <li class="nav-item"><a class="nav-link" href="#scrollspyHeading3">ABOUT</a></li>
        <li class="nav-item"><a class="nav-link" href="#scrollspyHeading4">NOTICE</a></li>
        <li class="nav-item"><a class="nav-link" href="#scrollspyHeading5">COURSES</a></li>
        <li class="nav-item"><a class="nav-link" href="#scrollspyHeading6">PANEL</a></li>
      </ul>
    </div>
  </div>
</nav>
