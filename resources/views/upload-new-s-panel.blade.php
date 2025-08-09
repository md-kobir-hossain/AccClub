<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Team Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            padding: 40px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .form-container {
            padding: 40px;
        }

        .executive-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .executive-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .executive-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .executive-card:hover::before {
            transform: scaleX(1);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .role-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }

        .president { background: linear-gradient(135deg, #667eea, #764ba2); }
        .vice-president { background: linear-gradient(135deg, #f093fb, #f5576c); }
        .treasurer { background: linear-gradient(135deg, #4facfe, #00f2fe); }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .form-group {
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #4a5568;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f8fafc;
            color: #2d3748;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .form-input:hover {
            border-color: #cbd5e0;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 20px;
            background: linear-gradient(135deg, #f7fafc, #edf2f7);
            border: 2px dashed #cbd5e0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #4a5568;
            font-weight: 500;
        }

        .file-input-label:hover {
            background: linear-gradient(135deg, #edf2f7, #e2e8f0);
            border-color: #667eea;
            transform: translateY(-2px);
        }

        .social-links {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .social-input {
            position: relative;
        }

        .social-input::before {
            content: attr(data-platform);
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            z-index: 2;
            color: #718096;
        }

        .social-input .form-input {
            padding-left: 50px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 18px 40px;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: block;
            margin: 40px auto 0;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .social-links {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 2rem;
            }

            .container {
                margin: 10px;
                border-radius: 16px;
            }
        }

        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .floating-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }

        .floating-circle:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-circle:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }

        .floating-circle:nth-child(3) {
            width: 60px;
            height: 60px;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }

        .error-message {
            color: #f56565;
            font-size: 0.875rem;
            margin-top: 5px;
            display: none;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .file-size-info {
            font-size: 0.75rem;
            color: #718096;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="floating-elements">
        <div class="floating-circle"></div>
        <div class="floating-circle"></div>
        <div class="floating-circle"></div>
    </div>

    <div class="container">
        <div class="header">
            <h1>Executive Team Management</h1>
            <p>Configure your organization's leadership team with professional profiles</p>
        </div>

        <div class="form-container">
            <form action="{{ route('uploadStudentPanel') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- Global Session Input -->
                <div class="executive-card">
                    <div class="card-title">
                        <div class="role-icon" style="background: linear-gradient(135deg, #ffd89b, #19547b);">📅</div>
                        Session Information
                    </div>
                    <div class="form-group">
                        <label for="session">Session Period</label>
                        <input type="text" name="timeperiod" id="session" class="form-input" placeholder="Enter session (e.g., 2024-2025)" required>
                        <div class="error-message" id="error-session"></div>
                    </div>
                </div>
                
                <!-- President Card -->
                <div class="executive-card">
                    <div class="card-title">
                        <div class="role-icon president">P</div>
                        President
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" name="name" id="name" class="form-input" placeholder="Enter full name" required>
                            <div class="error-message" id="error-name"></div>
                        </div>
                        <div class="form-group">
                            <label for="role">Position</label>
                            <select class="form-input" id="role" name="role" required>
                                <option value="President">President</option>
                            </select>
                            <div class="error-message" id="error-role"></div>
                        </div>
                        <div class="form-group">
                            <label for="image">Profile Image</label>
                            <div class="file-input-wrapper">
                                <input type="file" name="image" id="image" class="file-input" accept="image/*" required>
                                <label for="image" class="file-input-label">
                                    📸 Choose Profile Photo
                                </label>
                            </div>
                            <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                            <div class="error-message" id="error-image"></div>
                        </div>
                    </div>
                    <div class="form-group" style="margin-top: 20px;">
                        <label>Social Media Links</label>
                        <div class="social-links">
                            <div class="social-input" data-platform="📘">
                                <input type="url" name="facebook" id="facebook" class="form-input" placeholder="Facebook URL" required>
                                <div class="error-message" id="error-facebook"></div>
                            </div>
                            <div class="social-input" data-platform="📷">
                                <input type="url" name="instagram" id="instagram" class="form-input" placeholder="Instagram URL" required>
                                <div class="error-message" id="error-instagram"></div>
                            </div>
                            <div class="social-input" data-platform="💼">
                                <input type="url" name="linkedin" id="linkedin" class="form-input" placeholder="LinkedIn URL" required>
                                <div class="error-message" id="error-linkedin"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vice President Card -->
                <div class="executive-card">
                    <div class="card-title">
                        <div class="role-icon vice-president">VP</div>
                        Vice President
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name2">Full Name</label>
                            <input type="text" name="name2" id="name2" class="form-input" placeholder="Enter full name" required>
                            <div class="error-message" id="error-name2"></div>
                        </div>
                        <div class="form-group">
                            <label for="role2">Position</label>
                            <select class="form-input" id="role2" name="role2" required>
                                <option value="Vice President">Vice President</option>
                            </select>
                            <div class="error-message" id="error-role2"></div>
                        </div>
                        <div class="form-group">
                            <label for="image2">Profile Image</label>
                            <div class="file-input-wrapper">
                                <input type="file" name="image2" id="image2" class="file-input" accept="image/*" required>
                                <label for="image2" class="file-input-label">
                                    📸 Choose Profile Photo
                                </label>
                            </div>
                            <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                            <div class="error-message" id="error-image2"></div>
                        </div>
                    </div>
                    <div class="form-group" style="margin-top: 20px;">
                        <label>Social Media Links</label>
                        <div class="social-links">
                            <div class="social-input" data-platform="📘">
                                <input type="url" name="facebook2" id="facebook2" class="form-input" placeholder="Facebook URL" required>
                                <div class="error-message" id="error-facebook2"></div>
                            </div>
                            <div class="social-input" data-platform="📷">
                                <input type="url" name="instagram2" id="instagram2" class="form-input" placeholder="Instagram URL" required>
                                <div class="error-message" id="error-instagram2"></div>
                            </div>
                            <div class="social-input" data-platform="💼">
                                <input type="url" name="linkedin2" id="linkedin2" class="form-input" placeholder="LinkedIn URL" required>
                                <div class="error-message" id="error-linkedin2"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Treasurer Card -->
                <div class="executive-card">
                    <div class="card-title">
                        <div class="role-icon treasurer">T</div>
                        Treasurer
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name3">Full Name</label>
                            <input type="text" name="name3" id="name3" class="form-input" placeholder="Enter full name" required>
                            <div class="error-message" id="error-name3"></div>
                        </div>
                        <div class="form-group">
                            <label for="role3">Position</label>
                            <select class="form-input" id="role3" name="role3" required>
                                <option value="Treasurer">Treasurer</option>
                            </select>
                            <div class="error-message" id="error-role3"></div>
                        </div>
                        <div class="form-group">
                            <label for="image3">Profile Image</label>
                            <div class="file-input-wrapper">
                                <input type="file" name="image3" id="image3" class="file-input" accept="image/*" required>
                                <label for="image3" class="file-input-label">
                                    📸 Choose Profile Photo
                                </label>
                            </div>
                            <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                            <div class="error-message" id="error-image3"></div>
                        </div>
                    </div>
                    <div class="form-group" style="margin-top: 20px;">
                        <label>Social Media Links</label>
                        <div class="social-links">
                            <div class="social-input" data-platform="📘">
                                <input type="url" name="facebook3" id="facebook3" class="form-input" placeholder="Facebook URL" required>
                                <div class="error-message" id="error-facebook3"></div>
                            </div>
                            <div class="social-input" data-platform="📷">
                                <input type="url" name="instagram3" id="instagram3" class="form-input" placeholder="Instagram URL" required>
                                <div class="error-message" id="error-instagram3"></div>
                            </div>
                            <div class="social-input" data-platform="💼">
                                <input type="url" name="linkedin3" id="linkedin3" class="form-input" placeholder="LinkedIn URL" required>
                                <div class="error-message" id="error-linkedin3"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    Save Executive Team
                </button>
            </form>
        </div>
    </div>

    <script>
        // File size validation function
        function validateFileSize(input, maxSizeMB = 2) {
            const file = input.files[0];
            const errorElement = document.getElementById(`error-${input.id}`);
            const label = input.nextElementSibling;
            
            if (file) {
                const fileSizeMB = file.size / (1024 * 1024);
                
                if (fileSizeMB > maxSizeMB) {
                    // Show error
                    errorElement.textContent = `File size (${fileSizeMB.toFixed(2)}MB) exceeds the 2MB limit. Please choose a smaller image.`;
                    errorElement.style.display = 'block';
                    
                    // Reset file input
                    input.value = '';
                    label.innerHTML = '📸 Choose Profile Photo';
                    label.style.background = 'linear-gradient(135deg, #f7fafc, #edf2f7)';
                    label.style.color = '#4a5568';
                    label.style.borderColor = '#cbd5e0';
                    
                    // Add error styling
                    label.style.borderColor = '#f56565';
                    label.style.background = 'linear-gradient(135deg, #fed7d7, #feb2b2)';
                    
                    return false;
                } else {
                    // Hide error and show success
                    errorElement.style.display = 'none';
                    label.innerHTML = `✅ ${file.name} (${fileSizeMB.toFixed(2)}MB)`;
                    label.style.background = 'linear-gradient(135deg, #48bb78, #38a169)';
                    label.style.color = 'white';
                    label.style.borderColor = '#48bb78';
                    
                    return true;
                }
            }
            return true;
        }

        // Add interactive file upload feedback with validation
        document.querySelectorAll('.file-input').forEach(input => {
            input.addEventListener('change', function() {
                validateFileSize(this);
            });
        });

        // Add form validation feedback
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.required && !this.value) {
                    this.style.borderColor = '#f56565';
                    this.style.boxShadow = '0 0 0 3px rgba(245, 101, 101, 0.1)';
                } else if (this.value) {
                    this.style.borderColor = '#48bb78';
                    this.style.boxShadow = '0 0 0 3px rgba(72, 187, 120, 0.1)';
                }
            });
        });

        // Form submission validation
        document.querySelector('form').addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validate all file inputs
            document.querySelectorAll('.file-input').forEach(input => {
                if (input.files.length > 0) {
                    if (!validateFileSize(input)) {
                        isValid = false;
                    }
                }
            });
            
            // Validate required fields
            document.querySelectorAll('.form-input[required]').forEach(input => {
                if (!input.value.trim()) {
                    input.style.borderColor = '#f56565';
                    input.style.boxShadow = '0 0 0 3px rgba(245, 101, 101, 0.1)';
                    isValid = false;
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                // Scroll to first error
                const firstError = document.querySelector('.error-message[style*="block"]') || 
                                 document.querySelector('.form-input[style*="#f56565"]');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                
                // Reset submit button
                const submitBtn = document.querySelector('.submit-btn');
                submitBtn.innerHTML = 'Save Executive Team';
                
                return false;
            }
        });

        // Smooth scroll animation for form submission
        document.querySelector('.submit-btn').addEventListener('click', function(e) {
            // Add loading animation only if form is valid
            const form = document.querySelector('form');
            if (form.checkValidity()) {
                this.innerHTML = '<span style="display: inline-block; animation: spin 1s linear infinite;">⏳</span> Processing...';
            }
        });

        // Add CSS for spin animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>