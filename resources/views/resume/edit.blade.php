<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resume - {{ $resume->name }}</title>
    <link rel="stylesheet" href="{{ asset('css/resume.css') }}">
    <style>
        .top-bar {
            background: #2c3e50;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-bar h1 {
            margin: 0;
            font-size: 24px;
            color: white;
        }
        
        .top-bar-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn-save {
            padding: 12px 24px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-save:hover {
            background: #229954;
        }

        .btn-cancel {
            padding: 12px 24px;
            background: #95a5a6;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
        }

        .btn-cancel:hover {
            background: #7f8c8d;
        }

        /* Profile Picture Upload Styles */
        .profile-pic-upload {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .profile-pic-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #3498db;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .upload-controls {
            flex: 1;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
        }

        .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: inline-block;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .file-input-label:hover {
            background: #2980b9;
        }

        .file-name {
            margin-top: 10px;
            font-size: 14px;
            color: #666;
        }

        .upload-hint {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <h1>✏️ Edit Resume</h1>
        <div class="top-bar-buttons">
            <a href="{{ route('dashboard') }}" class="btn btn-primary">← Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <form method="POST" action="{{ route('resume.update') }}" enctype="multipart/form-data">
            @csrf

            <div class="section">
                <h2>Profile Picture</h2>
                <div class="profile-pic-upload">
                    <img 
                        src="{{ $resume->profile_picture ? asset('storage/' . $resume->profile_picture) : asset('images/default-avatar.png') }}" 
                        alt="Profile Picture" 
                        class="profile-pic-preview"
                        id="profilePreview"
                    >
                    <div class="upload-controls">
                        <div class="file-input-wrapper">
                            <label for="profile_picture" class="file-input-label">
                                📷 Choose Photo
                            </label>
                            <input 
                                type="file" 
                                id="profile_picture" 
                                name="profile_picture" 
                                accept="image/jpeg,image/jpg,image/png,image/gif"
                                onchange="previewImage(this)"
                            >
                        </div>
                        <div class="file-name" id="fileName">No file chosen</div>
                        <div class="upload-hint">Accepted formats: JPG, PNG, GIF (Max 2MB)</div>
                        @error('profile_picture')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="section">
                <h2>Personal Information</h2>
                
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $resume->name) }}" required>
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Address *</label>
                    <input type="text" name="address" value="{{ old('address', $resume->address) }}" required>
                    @error('address')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Phone *</label>
                    <input type="text" name="phone" value="{{ old('phone', $resume->phone) }}" required>
                    @error('phone')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" value="{{ old('email', $resume->email) }}" required>
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="section">
                <h2>Objective</h2>
                <div class="form-group">
                    <textarea name="objective" required>{{ old('objective', $resume->objective) }}</textarea>
                    @error('objective')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="section">
                <h2>Technical Skills</h2>
                @foreach($resume->skills as $category => $skillset)
                    <div class="form-group">
                        <label>{{ $category }}</label>
                        <input type="text" name="skills[{{ $category }}]" value="{{ old('skills.'.$category, $skillset) }}">
                    </div>
                @endforeach
            </div>

            <div class="section">
                <h2>Education</h2>
                
                <div class="form-group">
                    <label>University *</label>
                    <input type="text" name="university" value="{{ old('university', $resume->university) }}" required>
                    @error('university')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Degree *</label>
                    <input type="text" name="degree" value="{{ old('degree', $resume->degree) }}" required>
                    @error('degree')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Graduation *</label>
                    <input type="text" name="graduation" value="{{ old('graduation', $resume->graduation) }}" required>
                    @error('graduation')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="section">
                <h2>Projects & Practical Experience</h2>
                <p style="color: #666; font-size: 14px; margin-bottom: 15px;">Add your projects (one per line in format: "Project Name: Description")</p>
                <div class="form-group">
                    <textarea name="projects" rows="6" placeholder="E-commerce Website: Built using Laravel, MySQL, and Bootstrap&#10;Mobile App: Developed Android app using Java and Firebase&#10;Data Analysis Tool: Created Python script for data visualization">{{ old('projects', is_array($resume->projects) ? implode("\n", array_map(fn($k, $v) => "$k: $v", array_keys($resume->projects), $resume->projects)) : '') }}</textarea>
                </div>
            </div>

            <div class="section">
                <h2>Workshops & Online Learning</h2>
                <p style="color: #666; font-size: 14px; margin-bottom: 15px;">Add workshops and courses (one per line)</p>
                <div class="form-group">
                    <textarea name="workshops" rows="6" placeholder="Web Development Bootcamp - Udemy (2024)&#10;AWS Certified Cloud Practitioner - Amazon (2024)&#10;Python for Data Science - Coursera (2023)">{{ old('workshops', is_array($resume->workshops) ? implode("\n", $resume->workshops) : '') }}</textarea>
                </div>
            </div>

            <div class="section">
                <h2>Organizations</h2>
                <p style="color: #666; font-size: 14px; margin-bottom: 15px;">Add organizations and roles (one per line)</p>
                <div class="form-group">
                    <textarea name="organizations" rows="6" placeholder="Computer Science Society - Vice President (2023-2024)&#10;Google Developer Student Club - Member (2023-Present)&#10;Volunteer Coding Instructor - Local Community Center (2022-2023)">{{ old('organizations', is_array($resume->organizations) ? implode("\n", $resume->organizations) : '') }}</textarea>
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-save">💾 Save Changes</button>
                <a href="{{ route('dashboard') }}" class="btn-cancel">✖ Cancel</a>
            </div>
        </form>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('profilePreview');
            const fileName = document.getElementById('fileName');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                
                reader.readAsDataURL(input.files[0]);
                fileName.textContent = input.files[0].name;
            } else {
                fileName.textContent = 'No file chosen';
            }
        }
    </script>
</body>
</html>