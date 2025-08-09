<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Accounting Wizard Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" crossorigin="anonymous" />

    <link rel="stylesheet" href="{{ url('CSS/style-for-frontpage.css') }}">
    <link rel="stylesheet" href="{{ url('CSS/admin-team.css') }}">
    <link rel="stylesheet" href="{{ url('CSS/style-for-current-std-admin.css') }}">
</head>

<style>


:root {
    --primary-color: #4e73df;
    --secondary-color: #f8f9fc;
    --accent-color: #2e59d9;
    --gold-color: #FFD700; /* Added for navbar border */
}

body {
    background-color: var(--secondary-color);
    font-family: 'Nunito', sans-serif;
}

/* Navbar specific styles */


#main-navbar .navbar-brand {
    font-weight: 700;
    color: var(--primary-color);
}

/* Admin Panel Header */
.admin-header {
    margin-top: 3rem; /* Spacing below the navbar */
}

.animated-heading {
    color: var(--primary-color);
    font-weight: 800;
    letter-spacing: 1px;
    animation: fadeInDown 1s ease-out;
}

.lead-text {
    color: #6c757d;
    font-style: italic;
    animation: fadeInUp 1s ease-out;
    animation-delay: 0.2s;
}

/* Floating Icons */
.floating-icons {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: -1;
}

.floating-icon {
    position: absolute;
    color: rgba(78, 115, 223, 0.05); /* Very light primary color */
    animation: float 10s infinite ease-in-out;
}

.floating-icon:nth-child(1) { top: 10%; left: 5%; font-size: 3em; animation-delay: 0s; }
.floating-icon:nth-child(2) { top: 50%; left: 80%; font-size: 2.5em; animation-delay: 2s; }
.floating-icon:nth-child(3) { top: 80%; left: 20%; font-size: 3.5em; animation-delay: 4s; }

@keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(10deg); }
}

@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Executive Team Header */
.executive-header {
    position: relative;
    padding-bottom: 20px;
}

.executive-title {
    color: var(--primary-color);
    font-weight: 700;
    margin-bottom: 10px;
    animation: scaleIn 0.8s ease-out;
}

.executive-subtitle {
    color: #6c757d;
    font-size: 1.1rem;
    animation: fadeIn 1s ease-out;
    animation-delay: 0.3s;
}

.session-badge {
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translate(-50%, 50%);
    background-color: #f39c12 !important; /* Orange-yellow for badge */
    color: white !important;
    font-weight: 600;
    padding: 8px 15px;
    border-radius: 20px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    animation: bounceIn 0.8s ease-out;
    animation-delay: 0.5s;
}

@keyframes scaleIn {
    from { opacity: 0; transform: scale(0.8); }
    to { opacity: 1; transform: scale(1); }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes bounceIn {
    0% { transform: translate(-50%, -100%) scale(0.5); opacity: 0; }
    60% { transform: translate(-50%, 50%) scale(1.1); }
    100% { transform: translate(-50%, 50%) scale(1); opacity: 1; }
}


.sweet-card {
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: none;
    background: linear-gradient(145deg, #fdfdfc, #faf4f4, #fce9ec);
    display: flex; /* Added for better height management in columns */
    flex-direction: column; /* Added for better height management in columns */
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); /* Default shadow */
}

.sweet-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

.card-img-top {
    height: 250px;
    object-fit: cover;
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease; /* Smooth image scaling */
}

.sweet-card:hover .card-img-top {
    transform: scale(1.05); /* Slightly zoom image on hover */
}

.sweet-icons {
    flex-grow: 1; /* Pushes content to the bottom if space allows */
    display: flex;
    justify-content: center;
    align-items: flex-end; /* Align icons to the bottom of the content area */
    padding-bottom: 15px; /* Add some padding below icons */
}

.social-icon {
    color: #6c757d;
    transition: all 0.3s ease;
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.05);
    text-decoration: none; /* Ensure no underline */
    position: relative; /* For ripple effect */
    overflow: hidden; /* For ripple effect */
}

.social-icon:hover {
    transform: scale(1.1);
}

.facebook:hover {
    color: white;
    background: #3b5998;
}

.instagram:hover {
    color: white;
    background: #e4405f;
}

.linkedin:hover {
    color: white;
    background: #0077b5;
}

.btn-edit {
    background: red;
    border: none;
    border-radius: 50px;
    padding: 8px 20px;
    transition: all 0.3s;
}

.btn-edit:hover {
    background: var(--accent-color);
    transform: translateY(-2px);
}

/* Modal Styling */
.modal-content {
    border-radius: 15px;
    border: none;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.modal-header {
    background: var(--primary-color);
    color: white;
    border-radius: 15px 15px 0 0;
    border-bottom: none; /* Remove default header border */
    padding: 1.5rem; /* More generous padding */
}

.modal-header .btn-close {
    filter: invert(1); /* Makes the close button white */
    margin-right: -0.5rem; /* Adjust close button position */
}

#imagePreview {
    max-width: 100%;
    max-height: 200px;
    margin-top: 10px;
    border-radius: 10px;
    object-fit: contain;
    border: 1px solid #ddd;
}

.current-image {
    max-width: 100%;
    max-height: 200px;
    border-radius: 10px;
    margin-bottom: 15px;
    object-fit: contain; /* Ensure image fits without cropping */
    border: 1px solid #ddd; /* Subtle border for current image */
}

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
}

/* Custom invalid feedback style */
.form-control.is-invalid ~ .invalid-feedback {
    display: block;
}

/* Scroll Animations */
.scroll-fade {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

.scroll-fade.visible {
    opacity: 1;
    transform: translateY(0);
}

/* For staggered card animation */
.sweet-card.visible {
    animation: fadeInScaleUp 0.6s ease-out forwards;
}

@keyframes fadeInScaleUp {
    from { opacity: 0; transform: translateY(20px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

/* Ripple effect for social icons */
@keyframes ripple-effect {
    to {
        transform: scale(4);
        opacity: 0;
    }
}
.ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.6);
    transform: scale(0);
    animation: ripple-effect 0.6s linear;
    pointer-events: none;
}


.is-valid {
    border-color: #28a745 !important;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    padding-right: 2.25rem;
}

.is-invalid {
    border-color: #dc3545 !important;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%23dc3545' viewBox='0 0 12 12'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    padding-right: 2.25rem;
}

.valid-feedback {
    display: none;
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875em;
    color: #28a745;
}

.invalid-feedback {
    display: none;
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875em;
    color: #dc3545;
}

.is-valid ~ .valid-feedback,
.is-invalid ~ .invalid-feedback {
    display: block;
}

/* Add this for file input validation */
.file-error {
    color: #dc3545;
    font-size: 0.875em;
    margin-top: 0.25rem;
    display: none;
}
</style>
<body>
    <nav id="main-navbar" class="navbar navbar-expand-lg px-3 mb-3 fixed-top" style="border-bottom: 3px solid #FFD700; background-color: var(--bs-body-bg);">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/acclogo.jpg') }}" alt="Accounting Wizard Logo" width="40" height="40" class="d-inline-block align-text-top me-2 img-fluid">
                Accounting Wizard
            </a>
            </div>
    </nav>

    <div class="container-fluid py-4" style="margin-top: 80px;"> {{-- Added margin-top to account for fixed navbar --}}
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
                    <span class="session-badge badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <span>Session: {{ $data->timeperiod }}</span>
                    </span>
                </div>

                <div class="d-flex justify-content-center align-items-center mb-5">
                    <div class="card sweet-card shadow-lg" style="width: 18rem;">
                        <img src="{{ asset('images/' . $data->image1) }}" class="card-img-top img-fluid" alt="President Image" />
                        <div class="card-body text-center d-flex flex-column">
                            <h4 class="card-title fw-bold">{{ $data->name1 }}</h4>
                            <p class="card-text text-muted">{{ $data->role1 }}</p>
                            <div class="sweet-icons mt-auto mb-4"> {{-- Added mb-4 for consistency with other cards --}}
                                @if($data->facebook1)
                                <a href="{{ $data->facebook1 }}" target="_blank" rel="noopener noreferrer" class="social-icon facebook mx-2"><i class="fab fa-facebook-f fa-lg"></i></a>
                                @endif
                                @if($data->instagram1)
                                <a href="{{ $data->instagram1 }}" target="_blank" rel="noopener noreferrer" class="social-icon instagram mx-2"><i class="fab fa-instagram fa-lg"></i></a>
                                @endif
                                @if($data->linkedin1)
                                <a href="{{ $data->linkedin1 }}" target="_blank" rel="noopener noreferrer" class="social-icon linkedin mx-2"><i class="fab fa-linkedin-in fa-lg"></i></a>
                                @endif
                            </div>
                            <!-- Trigger Button for Member 1 -->
                            <button class="btn btn-outline-primary mt-3" data-bs-toggle="modal" data-bs-target="#editExecutiveModal1">
                                <i class="fas fa-edit me-2"></i> Edit Profile 
                            </button>
                        </div>
                    </div>
                </div>

                <div class="container president-part mb-5">
                    <div class="row justify-content-center g-4">
                        <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-center">
                            <div class="card sweet-card shadow-sm" style="width: 18rem;">
                                <img src="{{ asset('images/' . $data->image2) }}" class="card-img-top img-fluid" alt="Team Member Image 2" />
                                <div class="card-body text-center d-flex flex-column">
                                    <h4 class="card-title fw-bold">{{ $data->name2 }}</h4>
                                    <p class="card-text text-muted">{{ $data->role2 }}</p>
                                    <div class="sweet-icons mt-auto mb-4">
                                        @if($data->facebook2)
                                        <a href="{{ $data->facebook2 }}" target="_blank" rel="noopener noreferrer" class="social-icon facebook mx-2"><i class="fab fa-facebook-f fa-lg"></i></a>
                                        @endif
                                        @if($data->instagram2)
                                        <a href="{{ $data->instagram2 }}" target="_blank" rel="noopener noreferrer" class="social-icon instagram mx-2"><i class="fab fa-instagram fa-lg"></i></a>
                                        @endif
                                        @if($data->linkedin2)
                                        <a href="{{ $data->linkedin2 }}" target="_blank" rel="noopener noreferrer" class="social-icon linkedin mx-2"><i class="fab fa-linkedin-in fa-lg"></i></a>
                                        @endif
                                    </div>
                                    {{-- Edit Button for Executive Team Member 2 --}}
                                    <button class="btn btn-outline-primary mt-3" data-bs-toggle="modal" data-bs-target="#editExecutiveModal2">
                                        <i class="fas fa-edit me-2"></i> Edit Profile 
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-4 d-flex justify-content-center">
                            <div class="card sweet-card shadow-sm" style="width: 18rem;">
                                <img src="{{ asset('images/' . $data->image3) }}" class="card-img-top img-fluid" alt="Placeholder Image" />
                                <div class="card-body text-center d-flex flex-column">
                                    <h4 class="card-title fw-bold">{{ $data->name3 }}</h4>
                                    <p class="card-text text-muted">{{ $data->role3 }}</p>
                                    <div class="sweet-icons mt-auto mb-4">
                                        @if($data->facebook3)
                                        <a href="{{ $data->facebook3 }}" target="_blank" rel="noopener noreferrer" class="social-icon facebook mx-2"><i class="fab fa-facebook-f fa-lg"></i></a>
                                        @endif
                                        @if($data->instagram3)
                                        <a href="{{ $data->instagram3 }}" target="_blank" rel="noopener noreferrer" class="social-icon instagram mx-2"><i class="fab fa-instagram fa-lg"></i></a>
                                        @endif
                                        @if($data->linkedin3)
                                        <a href="{{ $data->linkedin3 }}" target="_blank" rel="noopener noreferrer" class="social-icon linkedin mx-2"><i class="fab fa-linkedin-in fa-lg"></i></a>
                                        @endif
                                    </div>
                                    {{-- Edit Button for Executive Team Member 3 --}}
                                    <button class="btn btn-outline-primary mt-3" data-bs-toggle="modal" data-bs-target="#editExecutiveModal3">
                                        <i class="fas fa-edit me-2"></i> Edit Profile 
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="nodata text-center py-5">
                    <p class="lead text-muted">No executive team data found.</p>
                </div>
            @endif
        </div> {{-- Closes admin-container --}}

        ---

        <h2 class="text-center mb-5 fw-bold text-primary">Our Team Members</h2>
        <div class="row justify-content-center">
            @foreach ($member as $item)
                <div class="col-md-4 mb-4">
                    <div class="card sweet-card h-100">
                        <img src="{{ asset('images/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}">
                        <div class="card-body text-center d-flex flex-column">
                            <h4 class="card-title fw-bold">{{ $item->name }}</h4>
                            <p class="card-text text-muted">{{ $item->role }}</p>
                            <div class="sweet-icons mt-auto mb-4">
                                @if($item->facebook)
                                    <a href="{{ $item->facebook }}" target="_blank" rel="noopener noreferrer" class="social-icon facebook mx-2"><i class="fab fa-facebook-f"></i></a>
                                @endif
                                @if($item->instagram)
                                    <a href="{{ $item->instagram }}" target="_blank" rel="noopener noreferrer" class="social-icon instagram mx-2"><i class="fab fa-instagram"></i></a>
                                @endif
                                @if($item->linkedin)
                                    <a href="{{ $item->linkedin }}" target="_blank" rel="noopener noreferrer" class="social-icon linkedin mx-2"><i class="fab fa-linkedin-in"></i></a>
                                @endif
                            </div>
                            <button class="btn btn-outline-primary mt-3" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}">
                                <i class="fas fa-edit me-2"></i> Edit Profile 
                            </button>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel{{ $item->id }}">Edit {{ $item->name }}'s Profile</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form id="editForm{{ $item->id }}" action="{{ route('members.update', $item->id) }}" method="POST" enctype="multipart/form-data" novalidate>
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="text-center mb-4">
                                                <p class="fw-bold text-muted">Current Image</p>
                                                <img src="{{ asset('images/' . $item->image) }}" class="current-image" alt="Current Image">
                                            </div>

                                            <div class="mb-3">
                                                <label for="image{{ $item->id }}" class="form-label">Update Image</label>
                                                <input type="file" class="form-control" id="image{{ $item->id }}" name="image" accept="image/jpeg, image/png" onchange="previewImage(this, 'imagePreview{{ $item->id }}')">
                                                <div class="form-text text-muted">JPEG or PNG only, max 2MB. Leave blank to keep current image.</div>
                                                <div class="invalid-feedback">Please upload a valid image (JPEG/PNG, max 2MB).</div>
                                                <img id="imagePreview{{ $item->id }}" class="mt-2" style="display: none;">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="name{{ $item->id }}" class="form-label">Full Name</label>
                                                <input type="text" class="form-control" id="name{{ $item->id }}" name="name" value="{{ $item->name }}" required>
                                                <div class="invalid-feedback">Please enter the member's full name.</div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="role{{ $item->id }}" class="form-label">Role/Position</label>
                                                <input type="text" class="form-control" id="role{{ $item->id }}" name="role" value="{{ $item->role }}" required>
                                                <div class="invalid-feedback">Please enter the member's role or position.</div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="facebook{{ $item->id }}" class="form-label">Facebook URL</label>
                                                <input type="url" class="form-control" id="facebook{{ $item->id }}" name="facebook" value="{{ $item->facebook }}" placeholder="https://facebook.com/username">
                                                <div class="invalid-feedback">Please enter a valid Facebook URL.</div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="instagram{{ $item->id }}" class="form-label">Instagram URL</label>
                                                <input type="url" class="form-control" id="instagram{{ $item->id }}" name="instagram" value="{{ $item->instagram }}" placeholder="https://instagram.com/username">
                                                <div class="invalid-feedback">Please enter a valid Instagram URL.</div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="linkedin{{ $item->id }}" class="form-label">LinkedIn URL</label>
                                                <input type="url" class="form-control" id="linkedin{{ $item->id }}" name="linkedin" value="{{ $item->linkedin }}" placeholder="https://linkedin.com/in/username">
                                                <div class="invalid-feedback">Please enter a valid LinkedIn URL.</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div> {{-- Closes container-fluid --}}


    @include('footer') {{-- Assuming you have a footer partial --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ url('JS/admin-panel-interactions.js') }}"></script> {{-- New JS file for custom scripts --}}



<!-- Edit Modal for Member 1 -->
<div class="modal fade" id="editExecutiveModal1" tabindex="-1" aria-labelledby="editExecutiveModal1Label" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editExecutiveModal2Label">Edit Executive Team Member 2</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin-member.update',$data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="profile" value="1">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="text-center mb-4">
                                <p class="fw-bold text-muted">Current Image</p>
                                <img src="{{ asset('images/' . $data->image1) }}" class="current-image img-fluid" alt="Current Image">
                            </div>
                            <div class="mb-3">
                                <label for="image1" class="form-label">Update Image</label>
                                <input type="file" class="form-control" id="image1" name="image1" accept="image/jpeg, image/png">
                                <div class="form-text text-muted">JPEG or PNG only, max 2MB. Leave blank to keep current image.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name1" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name1" name="name1" value="{{ $data->name1 }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="role1" class="form-label">Role/Position</label>
                                <input type="text" class="form-control" id="role1" name="role1" value="{{ $data->role1 }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="facebook1" class="form-label">Facebook URL</label>
                                <input type="url" class="form-control" id="facebook1" name="facebook1" value="{{ $data->facebook1 }}" placeholder="https://facebook.com/username">
                            </div>
                            <div class="mb-3">
                                <label for="instagram1" class="form-label">Instagram URL</label>
                                <input type="url" class="form-control" id="instagram1" name="instagram1" value="{{ $data->instagram1 }}" placeholder="https://instagram.com/username">
                            </div>
                            <div class="mb-3">
                                <label for="linkedin1" class="form-label">LinkedIn URL</label>
                                <input type="url" class="form-control" id="linkedin1" name="linkedin1" value="{{ $data->linkedin1 }}" placeholder="https://linkedin.com/in/username">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal for Member 2 -->
<div class="modal fade" id="editExecutiveModal2" tabindex="-1" aria-labelledby="editExecutiveModal2Label" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editExecutiveModal2Label">Edit Executive Team Member 2</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin-member.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="profile" value="2">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="text-center mb-4">
                                <p class="fw-bold text-muted">Current Image</p>
                                <img src="{{ asset('images/' . $data->image2) }}" class="current-image img-fluid" alt="Current Image">
                            </div>
                            <div class="mb-3">
                                <label for="image2" class="form-label">Update Image</label>
                                <input type="file" class="form-control" id="image2" name="image2" accept="image/jpeg, image/png">
                                <div class="form-text text-muted">JPEG or PNG only, max 2MB. Leave blank to keep current image.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name2" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name2" name="name2" value="{{ $data->name2 }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="role2" class="form-label">Role/Position</label>
                                <input type="text" class="form-control" id="role2" name="role2" value="{{ $data->role2 }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="facebook2" class="form-label">Facebook URL</label>
                                <input type="url" class="form-control" id="facebook2" name="facebook2" value="{{ $data->facebook2 }}" placeholder="https://facebook.com/username">
                            </div>
                            <div class="mb-3">
                                <label for="instagram2" class="form-label">Instagram URL</label>
                                <input type="url" class="form-control" id="instagram2" name="instagram2" value="{{ $data->instagram2 }}" placeholder="https://instagram.com/username">
                            </div>
                            <div class="mb-3">
                                <label for="linkedin2" class="form-label">LinkedIn URL</label>
                                <input type="url" class="form-control" id="linkedin2" name="linkedin2" value="{{ $data->linkedin2 }}" placeholder="https://linkedin.com/in/username">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal for Member 3 -->
<div class="modal fade" id="editExecutiveModal3" tabindex="-1" aria-labelledby="editExecutiveModal3Label" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editExecutiveModal3Label">Edit Executive Team Member 3</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin-member.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="profile" value="3">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="text-center mb-4">
                                <p class="fw-bold text-muted">Current Image</p>
                                <img src="{{ asset('images/' . $data->image3) }}" class="current-image img-fluid" alt="Current Image">
                            </div>
                            <div class="mb-3">
                                <label for="image3" class="form-label">Update Image</label>
                                <input type="file" class="form-control" id="image3" name="image3" accept="image/jpeg, image/png">
                                <div class="form-text text-muted">JPEG or PNG only, max 2MB. Leave blank to keep current image.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name3" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name3" name="name3" value="{{ $data->name3 }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="role3" class="form-label">Role/Position</label>
                                <input type="text" class="form-control" id="role3" name="role3" value="{{ $data->role3 }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="facebook3" class="form-label">Facebook URL</label>
                                <input type="url" class="form-control" id="facebook3" name="facebook3" value="{{ $data->facebook3 }}" placeholder="https://facebook.com/username">
                            </div>
                            <div class="mb-3">
                                <label for="instagram3" class="form-label">Instagram URL</label>
                                <input type="url" class="form-control" id="instagram3" name="instagram3" value="{{ $data->instagram3 }}" placeholder="https://instagram.com/username">
                            </div>
                            <div class="mb-3">
                                <label for="linkedin3" class="form-label">LinkedIn URL</label>
                                <input type="url" class="form-control" id="linkedin3" name="linkedin3" value="{{ $data->linkedin3 }}" placeholder="https://linkedin.com/in/username">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- Only change the script section at the bottom -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Enhanced validation script that works with your existing HTML
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize all tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        // Visual feedback);

        // Image preview function
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            const file = input.files[0];
            
            if (file) {
                // Validate file first
                const validTypes = ['image/jpeg', 'image/png'];
                const maxSize = 2 * 1024 * 1024; // 2MB
                
                // Clear previous errors
                const errorElement = input.nextElementSibling.nextElementSibling;
                if (errorElement && errorElement.classList.contains('file-error')) {
                    errorElement.style.display = 'none';
                }
                
                // Validate type
                if (!validTypes.includes(file.type)) {
                    showFileError(input, 'Only JPEG or PNG images are allowed');
                    input.value = '';
                    return;
                }
                
                // Validate size
                if (file.size > maxSize) {
                    showFileError(input, 'Image must be less than 2MB');
                    input.value = '';
                    return;
                }
                
                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }
        
        function showFileError(input, message) {
            let errorElement = input.nextElementSibling.nextElementSibling;
            if (!errorElement || !errorElement.classList.contains('file-error')) {
                errorElement = document.createElement('div');
                errorElement.className = 'file-error';
                input.parentNode.insertBefore(errorElement, input.nextElementSibling.nextElementSibling);
            }
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }

        // URL validation
        function validateUrl(url) {
            try {
                new URL(url);
                return true;
            } catch (e) {
                return false;
            }
        }

        // Form validation - ensures no field can be null/empty
        function validateForm(form) {
            let isValid = true;
            const inputs = form.querySelectorAll('input, select, textarea');
            
            inputs.forEach(input => {
                // Skip hidden inputs and submit buttons
                if (input.type === 'hidden' || input.type === 'submit' || input.type === 'button') {
                    return;
                }
                
                if (!validateInput(input)) {
                    isValid = false;
                }
            });
            
            // Additional validation for URLs
            form.querySelectorAll('input[type="url"]').forEach(input => {
                if (input.value && !validateUrl(input.value)) {
                    markInvalid(input, 'Please enter a valid URL (e.g., https://example.com)');
                    isValid = false;
                }
            });
            
            return isValid;
        }

        // Input validation - no field can be null/empty
        function validateInput(input) {
            // Skip hidden inputs and buttons
            if (input.type === 'hidden' || input.type === 'submit' || input.type === 'button') {
                return true;
            }
            
            const value = input.value.trim();
            
            // Check if field is empty or null
            if (!value || value === '' || value === null) {
                let fieldName = input.name || input.id || 'This field';
                fieldName = fieldName.charAt(0).toUpperCase() + fieldName.slice(1);
                markInvalid(input, `${fieldName} cannot be empty`);
                return false;
            }
            
            // Special validation for select elements
            if (input.tagName.toLowerCase() === 'select' && (input.value === '' || input.value === null)) {
                let fieldName = input.name || input.id || 'This field';
                fieldName = fieldName.charAt(0).toUpperCase() + fieldName.slice(1);
                markInvalid(input, `Please select a ${fieldName.toLowerCase()}`);
                return false;
            }
            
            // File inputs are optional - images can be null
            // No validation needed for file inputs as they are optional
            
            markValid(input);
            return true;
        }


        function markInvalid(input, message) {
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');
            
            let feedback = input.nextElementSibling;
            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                input.parentNode.insertBefore(feedback, input.nextSibling);
            }
            feedback.textContent = message;
        }

        function markValid(input) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        }

        // Real-time validation on blur
        document.querySelectorAll('input, select, textarea').forEach(input => {
            input.addEventListener('blur', function() {
                validateInput(this);
                
                // Special handling for URLs
                if (this.type === 'url' && this.value) {
                    if (!validateUrl(this.value)) {
                        markInvalid(this, 'Please enter a valid URL (e.g., https://example.com)');
                    } else {
                        markValid(this);
                    }
                }
            });
            
            // Real-time validation on input for immediate feedback
            input.addEventListener('input', function() {
                // Clear invalid state when user starts typing
                if (this.classList.contains('is-invalid') && this.value.trim()) {
                    this.classList.remove('is-invalid');
                    const feedback = this.nextElementSibling;
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.style.display = 'none';
                    }
                }
            });
        });

        // Form submission handling
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!validateForm(this)) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Focus on first invalid field
                    const firstInvalid = this.querySelector('.is-invalid');
                    if (firstInvalid) {
                        firstInvalid.focus();
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
                // If validation passes, form will submit normally without any alerts or messages
            }, false);
        });

        // Initialize all image preview handlers
        document.querySelectorAll('input[type="file"]').forEach(input => {
            const onchange = input.getAttribute('onchange');
            if (onchange && onchange.includes('previewImage')) {
                const previewId = onchange.match(/previewImage\(this, '(.*?)'\)/)[1];
                input.addEventListener('change', function() {
                    previewImage(this, previewId);
                });
            }
        });

        // Additional validation for checkboxes and radio buttons
        document.querySelectorAll('input[type="checkbox"], input[type="radio"]').forEach(input => {
            input.addEventListener('change', function() {
                // For grouped radio buttons, validate the group
                if (this.type === 'radio') {
                    const radioGroup = document.querySelectorAll(`input[name="${this.name}"]`);
                    const isChecked = Array.from(radioGroup).some(radio => radio.checked);
                    
                    radioGroup.forEach(radio => {
                        if (isChecked) {
                            markValid(radio);
                        } else {
                            markInvalid(radio, 'Please select an option');
                        }
                    });
                }
            });
        });
    });

    // Enhanced validation script that works with your existing HTML
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize all tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        // Success message function
        function showSuccessMessage(message = 'Successfully updated!') {
            // Remove any existing success messages
            const existingMessage = document.querySelector('.success-message');
            if (existingMessage) {
                existingMessage.remove();
            }
            
            // Create success message element
            const successDiv = document.createElement('div');
            successDiv.className = 'alert alert-success success-message';
            successDiv.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            successDiv.innerHTML = `
                <strong>Success!</strong> ${message}
                <button type="button" class="btn-close float-end" aria-label="Close"></button>
            `;
            
            document.body.appendChild(successDiv);
            
            // Add close functionality
            successDiv.querySelector('.btn-close').addEventListener('click', function() {
                successDiv.remove();
            });
            
            // Auto-remove after 3 seconds
            setTimeout(() => {
                if (document.contains(successDiv)) {
                    successDiv.remove();
                }
            }, 3000);
        }

        // Visual feedback);

        // Image preview function
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            const file = input.files[0];
            
            if (file) {
                // Validate file first
                const validTypes = ['image/jpeg', 'image/png'];
                const maxSize = 2 * 1024 * 1024; // 2MB
                
                // Clear previous errors
                const errorElement = input.nextElementSibling.nextElementSibling;
                if (errorElement && errorElement.classList.contains('file-error')) {
                    errorElement.style.display = 'none';
                }
                
                // Validate type
                if (!validTypes.includes(file.type)) {
                    showFileError(input, 'Only JPEG or PNG images are allowed');
                    input.value = '';
                    return;
                }
                
                // Validate size
                if (file.size > maxSize) {
                    showFileError(input, 'Image must be less than 2MB');
                    input.value = '';
                    return;
                }
                
                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }
        
        function showFileError(input, message) {
            let errorElement = input.nextElementSibling.nextElementSibling;
            if (!errorElement || !errorElement.classList.contains('file-error')) {
                errorElement = document.createElement('div');
                errorElement.className = 'file-error';
                input.parentNode.insertBefore(errorElement, input.nextElementSibling.nextElementSibling);
            }
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }

        // URL validation
        function validateUrl(url) {
            try {
                new URL(url);
                return true;
            } catch (e) {
                return false;
            }
        }

        // Form validation - ensures no field can be null/empty
        function validateForm(form) {
            let isValid = true;
            const inputs = form.querySelectorAll('input, select, textarea');
            
            inputs.forEach(input => {
                // Skip hidden inputs and submit buttons
                if (input.type === 'hidden' || input.type === 'submit' || input.type === 'button') {
                    return;
                }
                
                if (!validateInput(input)) {
                    isValid = false;
                }
            });
            
            // Additional validation for URLs
            form.querySelectorAll('input[type="url"]').forEach(input => {
                if (input.value && !validateUrl(input.value)) {
                    markInvalid(input, 'Please enter a valid URL (e.g., https://example.com)');
                    isValid = false;
                }
            });
            
            return isValid;
        }

        // Input validation - no field can be null/empty
        function validateInput(input) {
            // Skip hidden inputs and buttons
            if (input.type === 'hidden' || input.type === 'submit' || input.type === 'button') {
                return true;
            }
            
            const value = input.value.trim();
            
            // Check if field is empty or null
            if (!value || value === '' || value === null) {
                let fieldName = input.name || input.id || 'This field';
                fieldName = fieldName.charAt(0).toUpperCase() + fieldName.slice(1);
                markInvalid(input, `${fieldName} cannot be empty`);
                return false;
            }
            
            // Special validation for select elements
            if (input.tagName.toLowerCase() === 'select' && (input.value === '' || input.value === null)) {
                let fieldName = input.name || input.id || 'This field';
                fieldName = fieldName.charAt(0).toUpperCase() + fieldName.slice(1);
                markInvalid(input, `Please select a ${fieldName.toLowerCase()}`);
                return false;
            }
            
            // File inputs are optional - images can be null
            // No validation needed for file inputs as they are optional
            
            markValid(input);
            return true;
        }


        function markInvalid(input, message) {
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');
            
            let feedback = input.nextElementSibling;
            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                input.parentNode.insertBefore(feedback, input.nextSibling);
            }
            feedback.textContent = message;
        }

        function markValid(input) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        }

        // Real-time validation on blur
        document.querySelectorAll('input, select, textarea').forEach(input => {
            input.addEventListener('blur', function() {
                validateInput(this);
                
                // Special handling for URLs
                if (this.type === 'url' && this.value) {
                    if (!validateUrl(this.value)) {
                        markInvalid(this, 'Please enter a valid URL (e.g., https://example.com)');
                    } else {
                        markValid(this);
                    }
                }
            });
            
            // Real-time validation on input for immediate feedback
            input.addEventListener('input', function() {
                // Clear invalid state when user starts typing
                if (this.classList.contains('is-invalid') && this.value.trim()) {
                    this.classList.remove('is-invalid');
                    const feedback = this.nextElementSibling;
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.style.display = 'none';
                    }
                }
            });
        });

        // Form submission handling
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!validateForm(this)) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Focus on first invalid field
                    const firstInvalid = this.querySelector('.is-invalid');
                    if (firstInvalid) {
                        firstInvalid.focus();
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                } else {
                    // Form is valid, show success message
                    e.preventDefault(); // Prevent actual submission for demo
                    
                    // Show success message
                    showSuccessMessage('Successfully updated!');
                    
                    // You can add your actual form submission logic here
                    // For example: this.submit(); or use AJAX to submit
                }
            }, false);
        });

        // Initialize all image preview handlers
        document.querySelectorAll('input[type="file"]').forEach(input => {
            const onchange = input.getAttribute('onchange');
            if (onchange && onchange.includes('previewImage')) {
                const previewId = onchange.match(/previewImage\(this, '(.*?)'\)/)[1];
                input.addEventListener('change', function() {
                    previewImage(this, previewId);
                });
            }
        });

        // Additional validation for checkboxes and radio buttons
        document.querySelectorAll('input[type="checkbox"], input[type="radio"]').forEach(input => {
            input.addEventListener('change', function() {
                // For grouped radio buttons, validate the group
                if (this.type === 'radio') {
                    const radioGroup = document.querySelectorAll(`input[name="${this.name}"]`);
                    const isChecked = Array.from(radioGroup).some(radio => radio.checked);
                    
                    radioGroup.forEach(radio => {
                        if (isChecked) {
                            markValid(radio);
                        } else {
                            markInvalid(radio, 'Please select an option');
                        }
                    });
                }
            });
        });
    });
</script>
</html>