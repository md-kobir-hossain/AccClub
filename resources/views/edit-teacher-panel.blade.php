<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfect Professional Profile Card</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            margin-top: -1px;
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

        .edit-button {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: var(--border-radius-md);
            padding: 12px 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-fast);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .edit-button:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(118, 75, 162, 0.5);
        }

        .edit-button i {
            font-size: 1.1rem;
        }

        /* Modal Specific Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 30px;
            width: 90%;
            max-width: 600px;
            transform: translateY(-50px);
            opacity: 0;
            transition: transform 0.3s ease, opacity 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-overlay.active .modal {
            transform: translateY(0);
            opacity: 1;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
        }

        .modal-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .close-button {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--text-secondary);
            cursor: pointer;
            transition: color var(--transition-fast);
        }

        .close-button:hover {
            color: var(--primary-color);
        }

        .modal-body {
            flex-grow: 1;
            padding-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            font-size: 1rem;
            color: var(--text-primary);
            transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        .form-row {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .form-row .form-group {
            flex: 1;
            min-width: 200px;
        }

        .image-upload {
            border: 2px dashed var(--border-color);
            border-radius: var(--border-radius-sm);
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color var(--transition-fast), background-color var(--transition-fast);
            background-color: var(--background-light);
        }

        .image-upload:hover {
            border-color: var(--primary-color);
            background-color: rgba(102, 126, 234, 0.05);
        }

        .image-upload input[type="file"] {
            display: none;
        }

        .upload-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .upload-text {
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            border-top: 1px solid var(--border-color);
            padding-top: 20px;
            margin-top: 20px;
        }

        .btn-primary, .btn-secondary {
            padding: 10px 20px;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition-fast);
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
            border: none;
            box-shadow: 0 4px 10px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            background: var(--secondary-color);
            box-shadow: 0 6px 15px rgba(118, 75, 162, 0.4);
        }

        .btn-secondary {
            background: #e2e8f0;
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover {
            background: #cbd5e1;
        }

        .badge-timeperiod {
            margin-top: 20px;
            margin-bottom: 20px;
            display: inline-block;
            background-color: var(--primary-color);
            color: white;
            font-size: 1.25rem;
            padding: 0.5rem 1.5rem;
            border-radius: 50rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            font-weight: bold;
            text-align: center;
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
        .social-link:focus, .edit-button:focus, .close-button:focus, .btn-primary:focus, .btn-secondary:focus, .form-input:focus {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }

        /* High contrast mode support */
        @media (prefers-contrast: high) {
            .profile-card, .modal {
                border: 2px solid var(--text-primary);
            }
            .modal-overlay {
                background: rgba(0, 0, 0, 0.9);
            }
        }

        .is-invalid {
    border-color: #dc3545 !important;
}

.has-error .form-label {
    color: #dc3545;
}

.error-message {
    color: #dc3545;
    font-size: 0.875rem;
    display: none;
    margin-top: 0.25rem;
}
    </style>
</head>

<body>
    <nav id="main-navbar" class="navbar navbar-expand-lg px-3 fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/acclogo.jpg') }}" alt="Accounting Wizard Logo" width="40" height="40" class="d-inline-block align-text-top me-2 img-fluid">
                Accounting Wizard
            </a>
            <div class="text-center">
                <p class="h5 fw-bold text-white bg-primary py-2 px-4 rounded shadow-sm d-inline-block">
                    Faculty Panel for Edit
                </p>
            </div>
        </div>
    </nav>

    {{-- Loop through data to display each faculty profile --}}
    @if(!empty($data) && count($data) > 0)
        @foreach ($data as $item)
            <div class="text-center my-3">
                <div class="badge-timeperiod">
                    {{ $item->timeperiod }}
                </div>
            </div>

            <div class="profile-container">
                <div class="profile-card">
                    <div class="status-indicator" title="Online" role="status" aria-label="User is online"></div>
                    <div class="card-header">
                        <img src="{{ asset('images/' . $item->image) }}" class="card-img-top" alt="{{ $item->name }}">
                    </div>

                    <div class="card-body">
                        <h3 class="profile-name">{{ $item->name ?? 'Faculty Name' }}</h3>
                        <p class="profile-title">{{ $item->role ?? 'Faculty Role' }}</p>
                        <p class="profile-department">Dept: {{ $item->department ?? 'Department' }}</p>


                        <div class="social-links" role="list">
                            @if(!empty($item->facebook))
                                <a href="{{ $item->facebook }}" class="social-link facebook" role="listitem" title="Facebook Profile" aria-label="Visit Facebook profile" target="_blank" rel="noopener noreferrer">
                                    <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                </a>
                            @endif

                            @if(!empty($item->instagram))
                                <a href="{{ $item->instagram }}" class="social-link instagram" role="listitem" title="Instagram Profile" aria-label="Visit Instagram profile" target="_blank" rel="noopener noreferrer">
                                    <i class="fab fa-instagram" aria-hidden="true"></i>
                                </a>
                            @endif

                            @if(!empty($item->linkedin))
                                <a href="{{ $item->linkedin }}" class="social-link linkedin" role="listitem" title="LinkedIn Profile" aria-label="Visit LinkedIn profile" target="_blank" rel="noopener noreferrer">
                                    <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                                </a>
                            @endif
                        </div>

                        <button class="edit-button" onclick="openModal({{ $item->id }})">
                            <i class="fas fa-edit"></i>
                            <span>Edit Profile</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- MODAL STRUCTURE FOR EACH FACULTY MEMBER --}}
            <div class="modal-overlay" id="editModal-{{ $item->id }}">
                <div class="modal">
                    <div class="modal-header">
                        <h3 class="modal-title">Edit Profile</h3>
                        <button class="close-button" onclick="closeModal({{ $item->id }})" aria-label="Close modal">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <div class="modal-body">
                        <form id="profileForm-{{ $item->id }}" action="{{ route('faculty.profile.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label class="form-label" for="imageUpload-{{ $item->id }}">Profile Picture</label>
                                <div class="image-upload" onclick="document.getElementById('imageUpload-{{ $item->id }}').click()">
                                    <input type="file" id="imageUpload-{{ $item->id }}" name="image" accept="image/*" onchange="handleImageUpload(event, {{ $item->id }})">
                                    <div class="upload-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <div class="upload-text">Click to upload profile picture</div>
                                    <img id="imagePreview-{{ $item->id }}" src="{{ isset($item->image) ? asset('storage/' . $item->image) : '' }}" alt="Image Preview" style="max-width: 100%; max-height: 150px; margin-top: 15px; display: {{ isset($item->image) ? 'block' : 'none' }}; border-radius: 8px;">
                                </div>
                                @error("image")
                                    <span class="error-message" data-error-for="image-{{ $item->id }}">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="name-{{ $item->id }}">Full Name *</label>
                                <input type="text" id="name-{{ $item->id }}" name="name" class="form-input" value="{{ old('name', $item->name) }}" placeholder="Enter your full name" required>
                                @error("name")
                                    <span class="error-message" data-error-for="name-{{ $item->id }}">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="role-{{ $item->id }}">Role *</label>
                                <input type="text" id="role-{{ $item->id }}" name="role" class="form-input" value="{{ old('role', $item->role) }}" placeholder="Enter your job title" required>
                                @error("role")
                                    <span class="error-message" data-error-for="role-{{ $item->id }}">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="department-{{ $item->id }}">Department *</label>
                                <input type="text" id="department-{{ $item->id }}" name="department" class="form-input" value="{{ old('department', $item->department) }}" placeholder="Enter your department" required>
                                @error("department")
                                    <span class="error-message" data-error-for="department-{{ $item->id }}">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="timeperiod-{{ $item->id }}">Time Period *</label>
                                <input type="text" id="timeperiod-{{ $item->id }}" name="timeperiod" class="form-input" value="{{ old('timeperiod', $item->timeperiod) }}" placeholder="e.g., Spring 2023 - Fall 2024" required>
                                @error("timeperiod")
                                    <span class="error-message" data-error-for="timeperiod-{{ $item->id }}">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="facebook-{{ $item->id }}">Facebook URL</label>
                                <input type="url" id="facebook-{{ $item->id }}" name="facebook" class="form-input" value="{{ old('facebook', $item->facebook) }}" placeholder="https://facebook.com/username">
                                @error("facebook")
                                    <span class="error-message" data-error-for="facebook-{{ $item->id }}">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="instagram-{{ $item->id }}">Instagram URL</label>
                                <input type="url" id="instagram-{{ $item->id }}" name="instagram" class="form-input" value="{{ old('instagram', $item->instagram) }}" placeholder="https://instagram.com/username">
                                @error("instagram")
                                    <span class="error-message" data-error-for="instagram-{{ $item->id }}">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="linkedin-{{ $item->id }}">LinkedIn URL</label>
                                <input type="url" id="linkedin-{{ $item->id }}" name="linkedin" class="form-input" value="{{ old('linkedin', $item->linkedin) }}" placeholder="https://linkedin.com/in/username">
                                @error("linkedin")
                                    <span class="error-message" data-error-for="linkedin-{{ $item->id }}">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn-secondary" onclick="closeModal({{ $item->id }})">Cancel</button>
                                <button type="submit" class="btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <p class="text-white text-center mt-5 fs-4">No faculty data available to display.</p>
    @endif

@if(session('success'))
    <div data-success-message="{{ session('success') }}"></div>
@endif

@if(session('error'))
    <div data-error-message="{{ session('error') }}"></div>
@endif

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Initialize all modals and forms
    initFacultyEditForms();
    
    // Handle success/error messages
    showAlertMessages();
});

function initFacultyEditForms() {
    // Attach event listeners to all edit buttons
    document.querySelectorAll('.edit-button').forEach(button => {
        const id = button.getAttribute('onclick').match(/\d+/)[0];
        button.addEventListener('click', () => openModal(id));
    });
    
    // Attach form validation to all forms
    document.querySelectorAll('[id^="profileForm-"]').forEach(form => {
        const id = form.id.split('-')[1];
        form.addEventListener('submit', (e) => validateForm(e, id));
    });
    
    // Attach image upload handlers
    document.querySelectorAll('[id^="imageUpload-"]').forEach(input => {
        const id = input.id.split('-')[1];
        input.addEventListener('change', (e) => handleImageUpload(e, id));
    });
}

function openModal(id) {
    document.getElementById(`editModal-${id}`).classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById(`editModal-${id}`).classList.remove('active');
    document.body.style.overflow = 'auto';
}

function validateForm(e, id) {
    e.preventDefault();
    
    // Get form elements
    const form = document.getElementById(`profileForm-${id}`);
    const name = document.getElementById(`name-${id}`).value.trim();
    const role = document.getElementById(`role-${id}`).value.trim();
    const department = document.getElementById(`department-${id}`).value.trim();
    const timeperiod = document.getElementById(`timeperiod-${id}`).value.trim();
    const imageInput = document.getElementById(`imageUpload-${id}`);
    
    // Clear previous error highlights
    clearErrorHighlights(id);
    
    // Validate required fields
    let isValid = true;
    
    if (!name) {
        markFieldError(`name-${id}`, 'Full name is required');
        isValid = false;
    }
    
    if (!role) {
        markFieldError(`role-${id}`, 'Role is required');
        isValid = false;
    }
    
    if (!department) {
        markFieldError(`department-${id}`, 'Department is required');
        isValid = false;
    }
    
    if (!timeperiod) {
        markFieldError(`timeperiod-${id}`, 'Time period is required');
        isValid = false;
    }
    
    // Validate social media links - must be complete URLs if provided
    const facebook = document.getElementById(`facebook-${id}`).value.trim();
    const instagram = document.getElementById(`instagram-${id}`).value.trim();
    const linkedin = document.getElementById(`linkedin-${id}`).value.trim();
    
if (!facebook) {
    markFieldError(`facebook-${id}`, 'Facebook URL is required');
    isValid = false;
} else if (!isValidUrl(facebook) || !isCompleteUrl(facebook)) {
    markFieldError(`facebook-${id}`, 'Please enter a complete Facebook URL (including https://)');
    isValid = false;
} else if (!facebook.includes('facebook.com')) {
    markFieldError(`facebook-${id}`, 'Please enter a valid Facebook URL');
    isValid = false;
}

if (!instagram) {
    markFieldError(`instagram-${id}`, 'Instagram URL is required');
    isValid = false;
} else if (!isValidUrl(instagram) || !isCompleteUrl(instagram)) {
    markFieldError(`instagram-${id}`, 'Please enter a complete Instagram URL (including https://)');
    isValid = false;
} else if (!instagram.includes('instagram.com')) {
    markFieldError(`instagram-${id}`, 'Please enter a valid Instagram URL');
    isValid = false;
}

    
if (!linkedin) {
    markFieldError(`linkedin${id}`, 'Instagram URL is required');
    isValid = false;
}
    
    // Validate image if a new one is being uploaded
    if (imageInput.files.length > 0) {
        const file = imageInput.files[0];
        
        // Validate file size (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            markFieldError(`imageUpload-${id}`, 'Image must be smaller than 2MB');
            isValid = false;
        }
        
        // Validate file type
        const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            markFieldError(`imageUpload-${id}`, 'Please upload a JPEG, PNG, JPG, or GIF image');
            isValid = false;
        }
    }
    
    if (!isValid) {
        // Scroll to the first error
        const firstErrorField = document.querySelector(`.has-error`);
        if (firstErrorField) {
            firstErrorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return;
    }
    
    // If all validations pass, submit the form
    form.submit();
}

function handleImageUpload(event, id) {
    const file = event.target.files[0];
    const imagePreview = document.getElementById(`imagePreview-${id}`);
    const errorElement = document.getElementById(`imageError-${id}`);
    
    // Clear previous error
    if (errorElement) errorElement.textContent = '';
    clearFieldError(`imageUpload-${id}`);
    
    if (!file) return;
    
    // Validate file size (max 2MB)
    if (file.size > 2 * 1024 * 1024) {
        markFieldError(`imageUpload-${id}`, 'Image must be smaller than 2MB');
        event.target.value = '';
        return;
    }
    
    // Validate file type
    const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
    if (!validTypes.includes(file.type)) {
        markFieldError(`imageUpload-${id}`, 'Please upload a JPEG, PNG, JPG, or GIF image');
        event.target.value = '';
        return;
    }
    
    // Preview image
    const reader = new FileReader();
    reader.onload = function(e) {
        imagePreview.src = e.target.result;
        imagePreview.style.display = 'block';
    };
    reader.readAsDataURL(file);
}

function isValidUrl(string) {
    try {
        new URL(string);
        return true;
    } catch (_) {
        return false;
    }
}

function isCompleteUrl(string) {
    return string.startsWith('http://') || string.startsWith('https://');
}

function markFieldError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorElement = document.getElementById(`${fieldId}-error`) || 
                         document.querySelector(`[data-error-for="${fieldId}"]`);
    
    // Highlight the field
    field.classList.add('is-invalid');
    field.closest('.form-group').classList.add('has-error');
    
    // Show error message
    if (errorElement) {
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }
}

function clearFieldError(fieldId) {
    const field = document.getElementById(fieldId);
    const errorElement = document.getElementById(`${fieldId}-error`) || 
    document.querySelector(`[data-error-for="${fieldId}"]`);
    
    if (field) {
        field.classList.remove('is-invalid');
        field.closest('.form-group').classList.remove('has-error');
    }
    
    if (errorElement) {
        errorElement.textContent = '';
        errorElement.style.display = 'none';
    }
}

function clearErrorHighlights(id) {
    // Clear all error highlights for this form
    const form = document.getElementById(`profileForm-${id}`);
    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    form.querySelectorAll('.has-error').forEach(el => el.classList.remove('has-error'));
    form.querySelectorAll('.error-message').forEach(el => {
        el.textContent = '';
        el.style.display = 'none';
    });
}

function showError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Validation Error',
        text: message,
    });
}

function showAlertMessages() {
    // Check for success/error messages in the session
    const successMessage = document.querySelector('[data-success-message]')?.dataset.successMessage;
    const errorMessage = document.querySelector('[data-error-message]')?.dataset.errorMessage;
    
    if (successMessage) {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: successMessage,
            timer: 3000,
            showConfirmButton: false
        });
    }
    
    if (errorMessage) {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: errorMessage,
        });
    }
    
    // Handle validation errors from server
    const errorElements = document.querySelectorAll('[data-error-for]');
    if (errorElements.length > 0) {
        const errorList = Array.from(errorElements)
            .filter(el => el.textContent.trim() !== '')
            .map(el => el.textContent)
            .join('<br>');
        
        if (errorList) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Errors',
                html: errorList,
            });
        }
        
        // Open the modal for the first error if it's from a form
        const firstError = errorElements[0];
        if (firstError.textContent.trim() !== '') {
            const fieldId = firstError.dataset.errorFor;
            const idMatch = fieldId.match(/-(\d+)$/);
            
            if (idMatch && idMatch[1]) {
                openModal(idMatch[1]);
            }
        }
    }
}
</script>
</body>
</html>