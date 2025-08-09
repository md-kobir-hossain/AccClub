<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Professional Profile</title>
    <!-- Essential for Laravel CSRF token in AJAX requests -->
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            overflow-x: hidden;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite linear;
        }

        .shape:nth-child(1) { width: 80px; height: 80px; left: 10%; animation-delay: 0s; }
        .shape:nth-child(2) { width: 120px; height: 120px; left: 20%; animation-delay: 2s; }
        .shape:nth-child(3) { width: 60px; height: 60px; left: 70%; animation-delay: 4s; }
        .shape:nth-child(4) { width: 100px; height: 100px; left: 80%; animation-delay: 6s; }
        .shape:nth-child(5) { width: 140px; height: 140px; left: 50%; animation-delay: 8s; }

        @keyframes float {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }

        .form-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 600px;
            position: relative;
            z-index: 10;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            animation: formAppear 1.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            max-height: 95vh;
            overflow-y: auto;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 0deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: borderRotate 10s linear infinite;
            z-index: -1;
        }

        @keyframes borderRotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes formAppear {
            0% {
                opacity: 0;
                transform: scale(0.8) rotateY(45deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotateY(0deg);
            }
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .form-header h1 {
            color: white;
            font-size: 2.8em;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            background: linear-gradient(45deg, #fff, #f0f0f0, #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: textShimmer 3s ease-in-out infinite;
        }

        @keyframes textShimmer {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .form-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1em;
            font-weight: 300;
        }

        .form-step {
            opacity: 0;
            transform: translateX(50px);
            animation: slideInForm 0.8s ease forwards;
        }

        .form-step:nth-child(2) { animation-delay: 0.1s; }
        .form-step:nth-child(3) { animation-delay: 0.2s; }
        .form-step:nth-child(4) { animation-delay: 0.3s; }
        .form-step:nth-child(5) { animation-delay: 0.4s; }
        .form-step:nth-child(6) { animation-delay: 0.5s; }
        .form-step:nth-child(7) { animation-delay: 0.6s; }

        @keyframes slideInForm {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
            font-size: 1em;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
        }

        .form-group label::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4);
            transition: width 0.3s ease;
        }

        .form-group.focused label::after {
            width: 100%;
        }

        .input-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
        }

        .form-group input[type="text"],
        .form-group input[type="url"],
        .form-group input[type="file"] {
            width: 100%;
            padding: 18px 25px;
            border: none;
            border-radius: 20px;
            font-size: 1em;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            backdrop-filter: blur(10px);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            outline: none;
            font-family: 'Poppins', sans-serif;
        }

        .form-group input[type="file"] {
            padding: 12px 25px;
            cursor: pointer;
        }

        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .form-group input:focus {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-5px) scale(1.02);
            box-shadow: 
                0 15px 35px rgba(0, 0, 0, 0.2),
                0 0 0 3px rgba(255, 255, 255, 0.3);
        }

        .input-glow {
            position: absolute;
            top: 50%;
            left: -100%;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.8), transparent);
            transition: left 0.5s ease;
            transform: translateY(-50%);
        }

        .form-group input:focus + .input-glow {
            left: 100%;
        }

        .profile-picture-preview {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.5);
            margin: 10px auto 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .profile-picture-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .profile-picture-preview .placeholder-icon {
            font-size: 2.5em;
            color: rgba(255, 255, 255, 0.7);
        }

        .social-section {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
        }

        .social-section::before {
            content: '✨';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            padding: 10px;
            border-radius: 50%;
            font-size: 1.2em;
            animation: sparkle 2s ease-in-out infinite;
        }

        @keyframes sparkle {
            0%, 100% { transform: translateX(-50%) scale(1) rotate(0deg); }
            50% { transform: translateX(-50%) scale(1.2) rotate(180deg); }
            100% { transform: translateX(-50%) scale(1) rotate(0deg); }
        }

        .social-section h3 {
            color: white;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 400;
            font-size: 1.2em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        .social-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 6px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .social-group::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .social-group:hover::before {
            left: 100%;
        }

        .social-group:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.2);
        }

        .social-icon {
            width: 50px;
            height: 50px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.6em;
            color: white;
            font-weight: bold;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .social-icon::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transition: all 0.3s ease;
            transform: translate(-50%, -50%);
        }

        .social-group:hover .social-icon::before {
            width: 100%;
            height: 100%;
        }

        .facebook { 
            background: linear-gradient(135deg, #1877f2, #42a5f5);
            box-shadow: 0 8px 16px rgba(24, 119, 242, 0.3);
        }
        .instagram { 
            background: linear-gradient(135deg, #e1306c, #fd1d1d, #fccc63);
            box-shadow: 0 8px 16px rgba(225, 48, 108, 0.3);
        }
        .linkedin { 
            background: linear-gradient(135deg, #0077b5, #00a0dc);
            box-shadow: 0 8px 16px rgba(0, 119, 181, 0.3);
        }

        .social-input {
            flex: 1;
            border: none !important;
            background: transparent !important;
            padding: 15px 20px !important;
            font-size: 0.95em;
            color: white !important;
            border-radius: 15px !important;
        }

        .social-input::placeholder {
            color: rgba(255, 255, 255, 0.7) !important;
        }

        .submit-btn {
            width: 100%;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 1.2em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-top: 30px;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 25px 50px rgba(102, 126, 234, 0.6);
        }

        .submit-btn:active {
            transform: translateY(-4px) scale(1.02);
        }

        .submit-btn.loading {
            pointer-events: none;
        }

        .submit-btn.loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            transform: translate(-50%, -50%);
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        .success-message {
            background: linear-gradient(135deg, #4caf50, #45a049, #81c784);
            color: white;
            padding: 20px;
            border-radius: 20px;
            margin-top: 25px;
            text-align: center;
            display: none;
            animation: successPulse 0.8s ease;
            box-shadow: 0 15px 35px rgba(76, 175, 80, 0.4);
            font-weight: 600;
            font-size: 1em;
        }

        @keyframes successPulse {
            0% { 
                opacity: 0; 
                transform: scale(0.8) rotateX(90deg); 
            }
            50% { 
                transform: scale(1.1) rotateX(0deg); 
            }
            100% { 
                opacity: 1; 
                transform: scale(1) rotateX(0deg); 
            }
        }

        .progress-bar {
            position: absolute;
            top: 0;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4);
            background-size: 400% 400%;
            animation: progressGlow 3s ease infinite;
            border-radius: 30px 30px 0 0;
            width: 0%;
            transition: width 0.3s ease;
        }

        @keyframes progressGlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .error-message {
            color: #ff6b6b; /* Changed to a more visible red */
            font-size: 0.85em;
            margin-top: 5px;
            text-align: left;
            opacity: 0;
            max-height: 0;
            overflow: hidden;
            transition: opacity 0.3s ease, max-height 0.3s ease;
        }

        .error-message.active {
            opacity: 1;
            max-height: 50px; /* Sufficient height to show message */
        }

        @media (max-width: 768px) {
            .form-container {
                padding: 25px 20px;
                margin: 5px;
                border-radius: 20px;
            }
            
            .form-header h1 {
                font-size: 2em;
            }
            
            .social-group {
                padding: 10px;
            }
            
            .social-icon {
                width: 45px;
                height: 45px;
                margin-right: 10px;
                font-size: 1.2em;
            }
            .form-group input[type="text"],
            .form-group input[type="url"],
            .form-group input[type="file"] {
                padding: 15px 20px;
                font-size: 0.9em;
            }
            .submit-btn {
                padding: 18px;
                font-size: 1.1em;
            }
            .success-message {
                padding: 18px;
                font-size: 0.95em;
            }
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            pointer-events: none;
            animation: particleFloat 3s ease-out forwards;
        }

        @keyframes particleFloat {
            0% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
            100% {
                opacity: 0;
                transform: translateY(-100px) scale(0);
            }
        }
    </style>
    <!-- SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>

<div class="progress">
    <div class="progress-bar" id="progressBar" style="width: 0%; height: 5px; background-color: #4CAF50;"></div>
</div>

<div class="form-container">
    <div class="form-header">
        <h1>✨ Creative Profile ✨</h1>
    </div>
    
    <!-- The action attribute should point to your Laravel route -->
    <form id="professionalForm" action="{{ route('uploadTeacherPanel') }}" method="POST" enctype="multipart/form-data">
        <!-- CSRF token for Laravel forms -->
        @csrf 
        <div class="error-message" id="formGeneralError"></div>

        <div class="form-group">
            <label for="name">🚀 Full Name</label>
            <div class="input-wrapper">
                <input type="text" id="name" name="name" placeholder="Enter your amazing name" required>
            </div>
            <div class="error-message" id="nameError"></div>
        </div>

        <div class="form-group">
            <label for="role">💼 Role</label>
            <div class="input-wrapper">
                <input type="text" id="role" name="role" placeholder="What's your superpower?" required>
            </div>
            <div class="error-message" id="roleError"></div>
        </div>

        <div class="form-group">
            <label for="department">🏢 Department</label>
            <div class="input-wrapper">
                <input type="text" id="department" name="department" placeholder="Your professional domain" required>
            </div>
            <div class="error-message" id="departmentError"></div>
        </div>

        <div class="form-group">
            <label for="session">⏰ Session Preference</label>
            <div class="input-wrapper">
                <!-- Name attribute changed to 'timeperiod' to match Laravel backend example -->
                <input type="text" id="session" name="timeperiod" placeholder="When do you shine brightest? [2023-2024]" required>
            </div>
            <div class="error-message" id="sessionError"></div>
        </div>

        <div class="form-group">
            <label for="profilePicture">📸 Profile Picture (Max 2MB)</label>
            <div class="input-wrapper">
                <input type="file" id="profilePicture" name="image" accept="image/*" required>
            </div>
            <div class="profile-picture-preview" id="profilePicturePreview">
                <span class="placeholder-icon">🖼️</span>
                <img id="previewImage" src="#" alt="Profile Picture Preview" style="display: none;">
            </div>
            <div class="error-message" id="profilePictureError"></div>
        </div>

        <div class="social-section">
            <h3>🌐 Connect Across Dimensions</h3>
            
            <div class="social-group">
                <div class="social-icon facebook">f</div>
                <input type="url" class="social-input" name="facebook" placeholder="https://facebook.com/yourawesome">
                <div class="error-message" id="facebookError"></div>
            </div>

            <div class="social-group">
                <div class="social-icon instagram">📸</div>
                <input type="url" class="social-input" name="instagram" placeholder="https://instagram.com/yourvibes">
                <div class="error-message" id="instagramError"></div>
            </div>

            <div class="social-group">
                <div class="social-icon linkedin">in</div>
                <input type="url" class="social-input" name="linkedin" placeholder="https://linkedin.com/in/yournetwork">
                <div class="error-message" id="linkedinError"></div>
            </div>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn">
            🚀 Upload Profile
        </button>
        
        <div class="success-message" id="successMessage">
            🎉 Fantastic! Your profile has been launched into the digital cosmos! 
            Welcome to the future of networking! ✨
        </div>
    </form>
</div>

<!-- SweetAlert JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    const MAX_IMAGE_SIZE = 2 * 1024 * 1024; // 2MB
    const form = document.getElementById('professionalForm');
    const progressBar = document.getElementById('progressBar');
    const profilePictureInput = document.getElementById('profilePicture');
    const previewImage = document.getElementById('previewImage');
    const placeholderIcon = document.querySelector('.placeholder-icon');
    const successMessage = document.getElementById('successMessage');
    const submitBtn = document.getElementById('submitBtn');

    // Image preview functionality
    profilePictureInput.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            // Validate image size
            if (file.size > MAX_IMAGE_SIZE) {
                showSweetAlert('Oops!', 'Image size must be less than 2MB', 'error');
                showError('profilePictureError', 'Image size must be less than 2MB');
                this.value = ''; // Clear the file input
                previewImage.style.display = 'none';
                placeholderIcon.style.display = 'inline';
                return;
            }

            // Validate image type
            const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!validTypes.includes(file.type)) {
                showSweetAlert('Oops!', 'Please upload a valid image (JPEG, PNG, GIF, or WEBP)', 'error');
                showError('profilePictureError', 'Please upload a valid image (JPEG, PNG, GIF, or WEBP)');
                this.value = ''; // Clear the file input
                previewImage.style.display = 'none';
                placeholderIcon.style.display = 'inline';
                return;
            }

            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewImage.style.display = 'block';
                placeholderIcon.style.display = 'none';
                hideError('profilePictureError');
            }
            reader.readAsDataURL(file);
        } else {
            previewImage.style.display = 'none';
            placeholderIcon.style.display = 'inline';
        }

        updateProgress();
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Clear all previous errors before validating
        document.querySelectorAll('.error-message').forEach(el => {
            el.textContent = '';
            el.classList.remove('active');
        });

        if (validateForm()) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="loading-text">Uploading...</span>';

            // Create FormData object to send files
            const formData = new FormData(form);

            // Send data to server using fetch API
            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        // This header is crucial for Laravel's CSRF protection
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        // 'Accept': 'application/json' is important for Laravel to return JSON errors
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        // If response is not OK, try to parse JSON error data
                        return response.json().then(errorData => {
                            throw new Error(JSON.stringify(errorData)); // Throw error with data
                        });
                    }
                    return response.json(); // Parse successful JSON response
                })
                .then(data => {
                    // Handle successful response from the server
                    showSweetAlert('Success!', 'Your profile has been created successfully!', 'success');
                    successMessage.style.display = 'block';
                    submitBtn.innerHTML = '🚀 Upload Profile';
                    submitBtn.disabled = false;

                    // Reset form after 3 seconds
                    setTimeout(function() {
                        form.reset();
                        previewImage.style.display = 'none';
                        placeholderIcon.style.display = 'inline';
                        successMessage.style.display = 'none';
                        document.querySelectorAll('.error-message').forEach(el => {
                            el.textContent = '';
                            el.classList.remove('active');
                        });
                        progressBar.style.width = '0%';
                    }, 3000);
                })
                .catch(error => {
                    // Handle any errors during the fetch operation
                    console.error('Fetch Error:', error);
                    submitBtn.innerHTML = '🚀 Upload Profile';
                    submitBtn.disabled = false;

                    try {
                        const errorDetails = JSON.parse(error.message);
                        if (errorDetails.errors) {
                            // Display specific validation errors from backend
                            for (const field in errorDetails.errors) {
                                // Map 'timeperiod' error to 'sessionError' if that's your frontend ID
                                const errorId = (field === 'timeperiod' ? 'session' : field) + 'Error';
                                showError(errorId, errorDetails.errors[field][0]);
                            }
                            showSweetAlert('Validation Error!', 'Please correct the highlighted fields.', 'error');
                        } else {
                            // General error message from backend
                            showSweetAlert('Error!', 'An error occurred: ' + (errorDetails.message || 'Unknown error'), 'error');
                        }
                    } catch (parseError) {
                        // Fallback for unexpected error formats
                        showSweetAlert('Error!', 'An unexpected error occurred. Please try again.', 'error');
                    }
                });
        }
    });

    // Real-time validation and progress tracking
    form.querySelectorAll('input').forEach(input => {
        input.addEventListener('input', function() {
            const errorId = this.id + 'Error';
            if (errorId !== 'profilePictureError') { // Skip image input
                hideError(errorId);
            }
            updateProgress();
        });

        // Validate on blur for required fields, but exclude social media URLs from URL format validation
        input.addEventListener('blur', function() {
            if (this.required && this.value.trim() === '') {
                showError(this.id + 'Error', 'This field is required');
            } else if (this.type === 'url' && !['facebook', 'instagram', 'linkedin'].includes(this.name) && this.value.trim() !== '' && !isValidUrl(this.value)) {
                // Only validate URL format if it's not one of the social media fields AND it's not empty
                showError(this.id + 'Error', 'Please enter a valid URL');
            }
        });
    });

    function validateForm() {
        let isValid = true;
        hideError('formGeneralError');

        // Validate required fields
        // Note: 'timeperiod' for backend, 'session' for frontend ID
        const requiredFields = ['name', 'role', 'department', 'session', 'profilePicture'];
        requiredFields.forEach(fieldId => {
            const input = document.getElementById(fieldId);
            if (!input) return; // Skip if element not found

            if (input.type === 'file') {
                if (!input.files.length) {
                    showError(`${fieldId}Error`, 'This field is required');
                    isValid = false;
                }
            } else if (input.value.trim() === '') {
                showError(`${fieldId}Error`, 'This field is required');
                isValid = false;
            }
        });

        // Specific image validation (size and type)
        if (profilePictureInput.files.length) {
            const file = profilePictureInput.files[0];
            if (file.size > MAX_IMAGE_SIZE) {
                showError('profilePictureError', 'Image size must be less than 2MB');
                isValid = false;
            }

            const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!validTypes.includes(file.type)) {
                showError('profilePictureError', 'Please upload a valid image (JPEG, PNG, GIF, or WEBP)');
                isValid = false;
            }
        }

        // Validate other URL fields (if any, excluding social media)
        // Ensure 'linkedin' is added back to urlFields if it's still intended to be a URL input in the HTML
        const urlFieldsToValidate = ['other_website_url']; // Add any other URL fields you want to strictly validate
        urlFieldsToValidate.forEach(field => {
            const input = form.querySelector(`[name="${field}"]`);
            if (input && input.value.trim() !== '' && !isValidUrl(input.value)) {
                showError(`${field}Error`, 'Please enter a valid URL');
                isValid = false;
            }
        });


        if (!isValid) {
            showSweetAlert('Oops!', 'Please fill in all required fields correctly', 'error');
            showError('formGeneralError', 'Please correct the errors in the form');
        }

        return isValid;
    }

    function updateProgress() {
        // Collect all relevant inputs for progress calculation
        const inputs = Array.from(form.querySelectorAll('input[type="text"], input[type="url"], input[type="file"]'));
        const totalInputs = inputs.length;
        let filledCount = 0;

        inputs.forEach(input => {
            if (input.type === 'file') {
                if (input.files.length > 0) {
                    filledCount++;
                }
            } else {
                if (input.value.trim() !== '') {
                    filledCount++;
                }
            }
        });

        const progress = (filledCount / totalInputs) * 100;
        progressBar.style.width = progress + '%';
    }

    function showError(id, message) {
        const errorElement = document.getElementById(id);
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.add('active');
        }
    }

    function hideError(id) {
        const errorElement = document.getElementById(id);
        if (errorElement) {
            errorElement.textContent = '';
            errorElement.classList.remove('active');
        }
    }

    function isValidUrl(string) {
        try {
            new URL(string);
            return true;
        } catch (_) {
            return false;
        }
    }

    function showSweetAlert(title, text, icon) {
        Swal.fire({
            title: title,
            text: text,
            icon: icon,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK',
            customClass: {
                popup: 'animated tada'
            }
        });
    }

    // Add floating particles animation
    function createParticles() {
        const colors = ['#ff6b6b', '#4ecdc4', '#45b7d1', '#96ceb4', '#ffcc5c'];

        setInterval(() => {
            const particle = document.createElement('div');
            particle.classList.add('particle');

            // Random properties
            const size = Math.random() * 10 + 5;
            const posX = Math.random() * window.innerWidth;
            const color = colors[Math.floor(Math.random() * colors.length)];

            particle.style.width = `${size}px`;
            particle.style.height = `${size}px`;
            particle.style.left = `${posX}px`;
            particle.style.bottom = '0';
            particle.style.backgroundColor = color;

            document.body.appendChild(particle);

            // Remove particle after animation
            setTimeout(() => {
                particle.remove();
            }, 3000);
        }, 300);
    }

    // Start particle animation
    createParticles();

    // Initial progress update on load
    updateProgress();
});

</script>
</body>
</html>
