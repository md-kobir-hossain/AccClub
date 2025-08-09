<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Accounting Wizard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ url('CSS/style-for-current-std-admin.css') }}">
    <link rel="stylesheet" href="{{ url('CSS/style-for-frontpage.css') }}">
</head>
<body>
    <nav id="main-navbar" class="navbar navbar-expand-lg px-3 mb-3 fixed-top" style="border-bottom: 3px solid #FFD700; background-color: var(--bs-body-bg);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/acclogo.jpg') }}" alt="Accounting Wizard Logo" width="40" height="40" class="d-inline-block align-text-top me-2 img-fluid">
                Accounting Wizard
            </a>
        </div>
    </nav>



    <div class="container-fluid py-4">
        <div class="admin-container">
            <div class="floating-icons">
                <i class="fas fa-chart-line floating-icon fa-2x"></i>
                <i class="fas fa-users floating-icon fa-2x"></i>
                <i class="fas fa-cog floating-icon fa-2x"></i>
            </div>
            
            <div class="text-center mb-4 admin-header">
                <h4 class="display-5 animated-heading">ADMIN PANEL</h4>
                <p class="lead lead-text">Leadership and core team members of Accounting Wizard</p>
            </div>
            
            @if($data && is_object($data))
                <div class="header text-center mb-5 executive-header">
                    <h1 class="executive-title">
                        <i class="fas fa-crown me-3" style="color: #f39c12;"></i>
                        Executive Team
                    </h1>
                    <p class="executive-subtitle">Meet our dedicated leadership committed to organizational excellence</p>
                    <span class="session-badge">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Session: {{ $data->timeperiod }}</span>
                    </span>
                </div>

                </div>

                <div class="d-flex justify-content-center align-items-center mb-5">
                    <div class="card sweet-card shadow-lg" style="width: 18rem;">
                        <img src="{{ asset('images/' . $data->image) }}" class="card-img-top img-fluid" alt="President Image" />
                        <div class="card-body text-center">
                            <h4 class="card-title">{{ $data->name1 }}</h4>
                            <p class="card-text text-muted">{{ $data->role1 }}</p>
                            <div class="sweet-icons mt-3">
                                <a href="{{ $data->facebook1}}" class="social-icon facebook mx-2"><i class="fab fa-facebook fa-lg"></i></a>
                                <a href="{{ $data->instagram1 }}" class="social-icon instagram mx-2"><i class="fab fa-instagram fa-lg"></i></a>
                                <a href="{{ $data->linkedin1}}" class="social-icon linkedin mx-2"><i class="fab fa-linkedin fa-lg"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container president-part mb-5">
                    <div class="row justify-content-center g-4">
                        <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-center">
                            <div class="card sweet-card shadow-sm" style="width: 18rem;">
                                <img src="{{ asset('images/' . $data->image2) }}" class="card-img-top img-fluid" alt="Team Member Image 2" />
                                <div class="card-body text-center">
                                    <h4 class="card-title">{{ $data->name2 }}</h4>
                                    <p class="card-text text-muted">{{ $data->role2 }}</p>
                                    <div class="sweet-icons mt-3">
                                        <a href="{{ $data->facebook2 }}" class="social-icon facebook mx-2"><i class="fab fa-facebook fa-lg"></i></a>
                                        <a href="{{ $data->instagram2 }}" class="social-icon instagram mx-2"><i class="fab fa-instagram fa-lg"></i></a>
                                        <a href="{{ $data->linkedin2 }}" class="social-icon linkedin mx-2"><i class="fab fa-linkedin fa-lg"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-center">
                            <div class="card sweet-card shadow-sm" style="width: 18rem;">
                                <img src="{{ asset('images/' . $data->image3) }}" class="card-img-top img-fluid" alt="Placeholder Image" />
                                <div class="card-body text-center">
                                    <h4 class="card-title">{{ $data->name3 }}</h4>
                                    <p class="card-text text-muted">{{ $data->role3 }}</p>
                                    <div class="sweet-icons mt-3">
                                        <a href="{{ $data->facebook3 }}" class="social-icon facebook mx-2"><i class="fab fa-facebook fa-lg"></i></a>
                                        <a href="{{ $data->instagram3 }}" class="social-icon instagram mx-2"><i class="fab fa-instagram fa-lg"></i></a>
                                        <a href="{{ $data->linkedin3 }}" class="social-icon linkedin mx-2"><i class="fab fa-linkedin fa-lg"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="nodata">
                    No data found
                </div>
            @endif

        </section>

        ---

<section id="sub-panel" class="mb-5">
    <div class="text-center mb-4">
        <p class="lead">Supporting members driving our initiatives forward</p>
    </div>
    
    <h5 class="text-center text-muted mb-4">Vice President</h5>

        @if(count($member) >= 2)
<div class="row justify-content-center mb-5">
    @for($i = 0; $i < 2; $i++)
        <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-center">
            <div class="card sweet-card shadow-lg" style="width: 18rem;">
                <img src="{{ asset('images/' . $member[$i]->image) }}" class="card-img-top img-fluid" alt="{{ $member[$i]->name }}" />
                <div class="card-body text-center">
                    <h4 class="card-title">{{ $member[$i]->name }}</h4>
                    <p class="card-text text-muted">{{ $member[$i]->role }}</p>
                    <div class="sweet-icons mt-3">
                        <a href="{{ $member[$i]->facebook }}" target="_blank" class="social-icon facebook mx-2">
                            <i class="fab fa-facebook fa-lg"></i>
                        </a>
                        <a href="{{ $member[$i]->instagram }}" target="_blank" class="social-icon instagram mx-2">
                            <i class="fab fa-instagram fa-lg"></i>
                        </a>
                        <a href="{{ $member[$i]->linkedin }}" target="_blank" class="social-icon linkedin mx-2">
                            <i class="fab fa-linkedin fa-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endfor
</div>

@endif

</div>

    ---

    <h5 class="text-center text-muted mb-4">Organizing Secretary & Coordinators</h5>
        @if(count($member) >= 3)
        <div class="container joint-secretary-part">
            <div class="row justify-content-center g-4">
        <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-center">
            <div class="card sweet-card shadow-lg" style="width: 18rem;">
                <img src="{{ asset('images/' . $member[2]->image) }}" class="card-img-top img-fluid" alt="{{ $member[$i]->name }}" />
                <div class="card-body text-center">
                    <h4 class="card-title">{{ $member[2]->name }}</h4>
                    <p class="card-text text-muted">{{ $member[2]->role }}</p>
                    <div class="sweet-icons mt-3">
                        <a href="{{ $member[2]->facebook }}" target="_blank" class="social-icon facebook mx-2">
                            <i class="fab fa-facebook fa-lg"></i>
                        </a>
                        <a href="{{ $member[2]->instagram }}" target="_blank" class="social-icon instagram mx-2">
                            <i class="fab fa-instagram fa-lg"></i>
                        </a>
                        <a href="{{ $member[2]->linkedin }}" target="_blank" class="social-icon linkedin mx-2">
                            <i class="fab fa-linkedin fa-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="container organizing-part">
            <div class="row justify-content-center g-4">
                @for($i=3;$i<9;$i++)
                    <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-center">
                        <div class="card sweet-card shadow-sm" style="width: 18rem;">
                            <img src="{{ asset('images/'. $member[$i]->image) }}" class="card-img-top img-fluid" alt="{{ $member[$i]->name }}" />
                            <div class="card-body text-center">
                                <h4 class="card-title">{{$member[$i]->name }}</h4>
                                <p class="card-text text-muted">{{ $member[$i]->role }}</p>
                                <div class="sweet-icons mt-3">
                                    <a href="{{ $member[$i]->facebook }}" target="_blank" class="social-icon facebook mx-2">
                                        <i class="fab fa-facebook fa-lg"></i>
                                    </a>
                                    <a href="{{ $member[$i]->instagram }}" target="_blank" class="social-icon instagram mx-2">
                                        <i class="fab fa-instagram fa-lg"></i>
                                    </a>
                                    <a href="{{ $member[$i]->linkedin }}" target="_blank" class="social-icon linkedin mx-2">
                                        <i class="fab fa-linkedin fa-lg"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    ---
    <h5 class="text-center text-muted mb-4">Organizing Secretary & Coordinators</h5>
    <div class="president part-of-r&d mb-5">
        @if(count($member) >= 9)
            <div class="d-flex justify-content-center align-items-center mb-5">
                <div class="card sweet-card shadow-lg" style="width: 18rem;">
                    <img src="{{ asset('images/'. $member[9]->image) }}" class="card-img-top img-fluid" alt="{{ $member[0]->name }}" />
                    <div class="card-body text-center">
                        <h4 class="card-title">{{ $member[9]->name }}</h4>
                        <p class="card-text text-muted">{{ $member[9]->role }}</p>
                        <div class="sweet-icons mt-3">
                            <a href="{{ $member[9]->facebook }}" target="_blank" class="social-icon facebook mx-2">
                                <i class="fab fa-facebook fa-lg"></i>
                            </a>
                            <a href="{{ $member[9]->instagram }}" target="_blank" class="social-icon instagram mx-2">
                                <i class="fab fa-instagram fa-lg"></i>
                            </a>
                            <a href="{{ $member[9]->linkedin }}" target="_blank" class="social-icon linkedin mx-2">
                                <i class="fab fa-linkedin fa-lg"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="container R&D-part">
            <div class="row justify-content-center g-4">
                @for($i=10;$i<12;$i++)
                        <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-center">
                            <div class="card sweet-card shadow-sm mb-5" style="width: 18rem;">
                                <img src="{{ asset('images/'. $member[$i]->image) }}" class="card-img-top img-fluid" alt="{{ $member[$i]->name }}" />
                                <div class="card-body text-center">
                                    <h4 class="card-title">{{ $member[$i]->name }}</h4>
                                    <p class="card-text text-muted">{{  $member[$i]->role }}</p>
                                    <div class="sweet-icons mt-3">
                                        <a href="{{ $member[$i]->facebook }}" target="_blank" class="social-icon facebook mx-2">
                                            <i class="fab fa-facebook fa-lg"></i>
                                        </a>
                                        <a href="{{  $member[$i]->instagram }}" target="_blank" class="social-icon instagram mx-2">
                                            <i class="fab fa-instagram fa-lg"></i>
                                        </a>
                                        <a href="{{  $member[$i]->linkedin }}" target="_blank" class="social-icon linkedin mx-2">
                                            <i class="fab fa-linkedin fa-lg"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                @endfor
            </div>
        </div>
    </div>

    ---

    <h5 class="text-center text-muted mb-4">R & D Team</h5>
    <div class="president part-of-r&d mb-5">
        @if(count($member) >= 12)
            <div class="d-flex justify-content-center align-items-center mb-5">
                <div class="card sweet-card shadow-lg" style="width: 18rem;">
                    <img src="{{ asset('images/'. $member[12]->image) }}" class="card-img-top img-fluid" alt="{{ $member[0]->name }}" />
                    <div class="card-body text-center">
                        <h4 class="card-title">{{ $member[12]->name }}</h4>
                        <p class="card-text text-muted">{{ $member[12]->role }}</p>
                        <div class="sweet-icons mt-3">
                            <a href="{{ $member[12]->facebook }}" target="_blank" class="social-icon facebook mx-2">
                                <i class="fab fa-facebook fa-lg"></i>
                            </a>
                            <a href="{{ $member[12]->instagram }}" target="_blank" class="social-icon instagram mx-2">
                                <i class="fab fa-instagram fa-lg"></i>
                            </a>
                            <a href="{{ $member[12]->linkedin }}" target="_blank" class="social-icon linkedin mx-2">
                                <i class="fab fa-linkedin fa-lg"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="container R&D-part">
            <div class="row justify-content-center g-4">
                @for($i=13;$i<15;$i++)
                        <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-center">
                            <div class="card sweet-card shadow-sm mb-5" style="width: 18rem;">
                                <img src="{{ asset('images/'. $member[$i]->image) }}" class="card-img-top img-fluid" alt="{{ $member[$i]->name }}" />
                                <div class="card-body text-center">
                                    <h4 class="card-title">{{ $member[$i]->name }}</h4>
                                    <p class="card-text text-muted">{{  $member[$i]->role }}</p>
                                    <div class="sweet-icons mt-3">
                                        <a href="{{ $member[$i]->facebook }}" target="_blank" class="social-icon facebook mx-2">
                                            <i class="fab fa-facebook fa-lg"></i>
                                        </a>
                                        <a href="{{  $member[$i]->instagram }}" target="_blank" class="social-icon instagram mx-2">
                                            <i class="fab fa-instagram fa-lg"></i>
                                        </a>
                                        <a href="{{  $member[$i]->linkedin }}" target="_blank" class="social-icon linkedin mx-2">
                                            <i class="fab fa-linkedin fa-lg"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                @endfor
            </div>
        </div>
    </div>
</section>
</div>
</div>
</main>

    @include('footer')
<script>
    /**
 * Accounting Wizard Admin Panel - Interactive JavaScript
 * Enhances user experience with smooth animations and interactions
 */

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    initScrollAnimations();
    initCardInteractions();
    initNavbarEffects();
    initImageLazyLoading();
    initSocialIconEffects();
    initStatsAnimation();
    initParallaxEffects();
    initTooltips();
    initSmoothScroll();
    initKeyboardNavigation();
    initImageErrorHandling();
    initPrintFeature();

    // Add loading complete class
    setTimeout(() => {
        document.body.classList.add('loaded');
    }, 500);
});

function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const scrollObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                if (entry.target.classList.contains('sweet-card')) {
                    const cards = entry.target.parentElement.parentElement.querySelectorAll('.sweet-card');
                    cards.forEach((card, index) => {
                        if (card === entry.target) {
                            card.style.animationDelay = `${index * 0.1}s`;
                        }
                    });
                }
            }
        });
    }, observerOptions);

    const animatedElements = document.querySelectorAll('.sweet-card, .header, .stat-item, .badge');
    animatedElements.forEach(el => {
        el.classList.add('scroll-fade');
        scrollObserver.observe(el);
    });
}

function initCardInteractions() {
    const cards = document.querySelectorAll('.sweet-card');

    cards.forEach(card => {
        card.addEventListener('mouseenter', function(e) {
            this.style.transform = `translateY(-10px) rotateY(${(e.clientX - this.offsetLeft - this.offsetWidth/2) * 0.01}deg)`;
            this.style.boxShadow = '0 15px 35px rgba(52, 152, 219, 0.2), 0 5px 15px rgba(0, 0, 0, 0.1)';
            const cardBody = this.querySelector('.card-body');
            if (cardBody) {
                cardBody.style.transform = 'translateY(-5px)';
            }
        });

        card.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;
            this.style.transform = `translateY(-10px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) rotateX(0) rotateY(0)';
            this.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.08)';
            const cardBody = this.querySelector('.card-body');
            if (cardBody) {
                cardBody.style.transform = 'translateY(0)';
            }
        });

        card.addEventListener('click', function(e) {
            if (!e.target.closest('a')) {
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = 'translateY(-10px)';
                }, 150);
            }
        });
    });
}

function initNavbarEffects() {
    const navbar = document.getElementById('main-navbar');
    let lastScrollY = window.scrollY;

    window.addEventListener('scroll', () => {
        const currentScrollY = window.scrollY;
        if (currentScrollY > lastScrollY && currentScrollY > 100) {
            navbar.style.transform = 'translateY(-100%)';
        } else {
            navbar.style.transform = 'translateY(0)';
        }
        const scrollProgress = Math.min(currentScrollY / 100, 1);
        navbar.style.backgroundColor = `rgba(255, 255, 255, ${0.95 + (scrollProgress * 0.05)})`;
        lastScrollY = currentScrollY;
    });

    const brand = navbar.querySelector('.navbar-brand');
    if (brand) {
        brand.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
}

function initImageLazyLoading() {
    const images = document.querySelectorAll('img[src*="unsplash"], img[src*="asset"]');
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.classList.add('loading');
                img.addEventListener('load', function() {
                    this.classList.remove('loading');
                    this.classList.add('loaded');
                    this.style.opacity = '0';
                    this.style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        this.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                        this.style.opacity = '1';
                        this.style.transform = 'scale(1)';
                    }, 100);
                });
                imageObserver.unobserve(img);
            }
        });
    });
    images.forEach(img => imageObserver.observe(img));
}

function initSocialIconEffects() {
    const socialLinks = document.querySelectorAll('.sweet-icons a');
    socialLinks.forEach(link => {
        // Updated logic to directly use the platform class for data-platform
        if (link.classList.contains('facebook')) link.dataset.platform = 'facebook';
        else if (link.classList.contains('instagram')) link.dataset.platform = 'instagram';
        else if (link.classList.contains('linkedin')) link.dataset.platform = 'linkedin';

        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px) scale(1.1)';
            const ripple = document.createElement('span');
            ripple.classList.add('ripple');
            ripple.style.cssText = `position: absolute; border-radius: 50%; background: rgba(255, 255, 255, 0.6); transform: scale(0); animation: ripple-effect 0.6s linear; pointer-events: none;`;
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = '50%';
            ripple.style.top = '50%';
            ripple.style.marginLeft = -size/2 + 'px';
            ripple.style.marginTop = -size/2 + 'px';
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });

        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });

        link.addEventListener('click', function() {
            console.log(`Social link clicked: ${this.dataset.platform || 'unknown'}`);
        });
    });

    if (!document.querySelector('#ripple-styles')) {
        const style = document.createElement('style');
        style.id = 'ripple-styles';
        style.textContent = `@keyframes ripple-effect { to { transform: scale(4); opacity: 0; } }`;
        document.head.appendChild(style);
    }
}

function initStatsAnimation() {
    const statNumbers = document.querySelectorAll('.stat-number');
    const animateValue = (element, start, end, duration) => {
        let startTime = null;
        const animation = (currentTime) => {
            if (startTime === null) startTime = currentTime;
            const timeElapsed = currentTime - startTime;
            const progress = Math.min(timeElapsed / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = value;
            if (progress < 1) {
                requestAnimationFrame(animation);
            }
        };
        requestAnimationFrame(animation);
    };

    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const finalValue = parseInt(entry.target.textContent) || 3;
                animateValue(entry.target, 0, finalValue, 2000);
                statsObserver.unobserve(entry.target);
            }
        });
    });

    statNumbers.forEach(stat => statsObserver.observe(stat));
}

function initParallaxEffects() {
    const parallaxElements = document.querySelectorAll('.animated-heading');
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const rate = scrolled * -0.5;
        parallaxElements.forEach(element => {
            element.style.transform = `translateY(${rate}px)`;
        });
    });
}

function initTooltips() {
    const roles = document.querySelectorAll('.card-text');
    roles.forEach(role => {
        const roleText = role.textContent.trim();
        if (roleText) {
            role.setAttribute('title', `Click to learn more about ${roleText} responsibilities`);
            role.style.cursor = 'help';
        }
    });

    const socialIcons = document.querySelectorAll('.sweet-icons a');
    socialIcons.forEach(icon => {
        // Updated logic to directly check for the platform class
        let platform = 'Social';
        if (icon.classList.contains('facebook')) platform = 'Facebook';
        else if (icon.classList.contains('instagram')) platform = 'Instagram';
        else if (icon.classList.contains('linkedin')) platform = 'LinkedIn';
        icon.setAttribute('title', `Visit ${platform} profile`);
    });
}

function initSmoothScroll() {
    const internalLinks = document.querySelectorAll('a[href^="#"]');
    internalLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

function initKeyboardNavigation() {
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            const cards = document.querySelectorAll('.sweet-card');
            const focusedCard = document.querySelector('.sweet-card:focus');
            if (focusedCard) {
                e.preventDefault();
                const currentIndex = Array.from(cards).indexOf(focusedCard);
                let nextIndex = e.key === 'ArrowDown' ? (currentIndex + 1) % cards.length : (currentIndex - 1 + cards.length) % cards.length;
                cards[nextIndex].focus();
                cards[nextIndex].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });

    const cards = document.querySelectorAll('.sweet-card');
    cards.forEach((card, index) => {
        card.setAttribute('tabindex', index === 0 ? '0' : '-1');
        card.addEventListener('focus', function() {
            this.style.outline = '3px solid var(--secondary-color)';
            this.style.outlineOffset = '2px';
        });
        card.addEventListener('blur', function() {
            this.style.outline = 'none';
        });
    });
}

function debounce(func, wait, immediate) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            timeout = null;
            if (!immediate) func(...args);
        };
        const callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func(...args);
    };
}

const debouncedScrollHandler = debounce(() => {}, 10);
window.addEventListener('scroll', debouncedScrollHandler);

function initImageErrorHandling() {
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        img.addEventListener('error', function() {
            const name = this.alt || 'User';
            const initials = name.split(' ').map(n => n[0]).join('').substring(0, 2);
            const placeholder = document.createElement('div');
            placeholder.style.cssText = `width: 100%; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: bold; border-radius: 8px 8px 0 0;`;
            placeholder.textContent = initials;
            this.parentNode.replaceChild(placeholder, this);
        });
    });
}

function initPrintFeature() {
    const printButton = document.createElement('button');
    printButton.innerHTML = '<i class="fas fa-print me-2"></i>Print Team List';
    printButton.className = 'btn btn-outline-secondary btn-sm position-fixed';
    printButton.style.cssText = `bottom: 20px; right: 20px; z-index: 1000; border-radius: 25px; padding: 10px 20px; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);`;
    printButton.addEventListener('click', () => { window.print(); });
    document.body.appendChild(printButton);
}

</script>

<script>
    const toggle = document.querySelector('.toggle-dark');
    toggle.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    });
</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>


</html>