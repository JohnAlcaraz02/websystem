<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ Auth::user()->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .nav-btn {
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .nav-btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .nav-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .nav-btn-secondary {
            background: #ecf0f1;
            color: #2c3e50;
        }

        .nav-btn-secondary:hover {
            background: #d5dbdb;
        }

        .nav-btn-danger {
            background: #e74c3c;
            color: white;
        }

        .nav-btn-danger:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        /* Welcome Section */
        .welcome-section {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 1.5rem;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: bold;
            flex-shrink: 0;
        }

        .avatar-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #667eea;
        }

        .welcome-text h1 {
            font-size: 1.8rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .welcome-text p {
            color: #7f8c8d;
            font-size: 1rem;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideDown 0.5s ease;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 1.8rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.2rem;
        }

        .card-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .card-icon-blue {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .card-icon-green {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .card-content {
            color: #7f8c8d;
            line-height: 1.6;
        }

        .card-content p {
            margin-bottom: 0.5rem;
        }

        .card-content strong {
            color: #2c3e50;
        }

        /* Public Link Card */
        .link-box {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            border: 2px dashed #dee2e6;
            margin-top: 1rem;
        }

        .link-input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            font-size: 0.9rem;
            background: white;
            margin-bottom: 0.5rem;
        }

        .link-hint {
            font-size: 0.85rem;
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Quick Actions */
        .actions-card {
            grid-column: 1 / -1;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .action-btn {
            padding: 1.2rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
            color: white;
        }

        .action-btn-edit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .action-btn-edit:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .action-btn-view {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }

        .action-btn-view:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(17, 153, 142, 0.4);
        }

        .action-icon {
            font-size: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
            }

            .nav-buttons {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }

            .container {
                padding: 0 1rem;
            }

            .welcome-section {
                flex-direction: column;
                text-align: center;
            }

            .welcome-text h1 {
                font-size: 1.5rem;
            }

            .cards-grid {
                grid-template-columns: 1fr;
            }

            .actions-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .nav-btn {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }

            .logo {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <div class="logo-icon">R</div>
            <span>Resume Manager</span>
        </div>
        <div class="nav-buttons">
            <a href="{{ route('resume.public', ['id' => Auth::id()]) }}" class="nav-btn nav-btn-secondary" target="_blank">
                👁️ View Resume
            </a>
            <a href="{{ route('resume.edit') }}" class="nav-btn nav-btn-primary">
                ✏️ Edit Resume
            </a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="nav-btn nav-btn-danger">
                    🚪 Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Container -->
    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            @if($resume->profile_picture)
                <img src="{{ asset('storage/' . $resume->profile_picture) }}" alt="Profile" class="avatar-img">
            @else
                <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
            @endif
            <div class="welcome-text">
                <h1>Welcome back, {{ Auth::user()->name }}! 👋</h1>
                <p>Manage your professional resume and share it with the world</p>
            </div>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
            <div class="alert alert-success">
                <span style="font-size: 1.5rem;">✅</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Error Alert -->
        @if(session('error'))
            <div class="alert alert-error">
                <span style="font-size: 1.5rem;">❌</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Cards Grid -->
        <div class="cards-grid">
            <!-- Public Resume Link Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon card-icon-blue">🔗</div>
                    <h2 class="card-title">Public Resume URL</h2>
                </div>
                <div class="card-content">
                    <div class="link-box">
                        <input 
                            type="text" 
                            class="link-input" 
                            value="{{ route('resume.public', ['id' => Auth::id()]) }}" 
                            readonly 
                            onclick="this.select()"
                        >
                        <div class="link-hint">
                            💡 Click to select and copy • Share this link with anyone!
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resume Summary Card -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon card-icon-green">📊</div>
                    <h2 class="card-title">Resume Summary</h2>
                </div>
                <div class="card-content">
                    <p><strong>Name:</strong> {{ $resume->name }}</p>
                    <p><strong>Email:</strong> {{ $resume->email }}</p>
                    <p><strong>Phone:</strong> {{ $resume->phone }}</p>
                    <p><strong>Last Updated:</strong> {{ $resume->updated_at->format('F d, Y h:i A') }}</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions Card -->
        <div class="card actions-card">
            <div class="card-header">
                <div class="card-icon card-icon-blue">⚡</div>
                <h2 class="card-title">Quick Actions</h2>
            </div>
            <div class="actions-grid">
                <a href="{{ route('resume.edit') }}" class="action-btn action-btn-edit">
                    <span class="action-icon">✏️</span>
                    <span>Edit Resume</span>
                </a>
                <a href="{{ route('resume.public', ['id' => Auth::id()]) }}" class="action-btn action-btn-view" target="_blank">
                    <span class="action-icon">👁️</span>
                    <span>Preview Resume</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);

        // Copy to clipboard with visual feedback
        document.querySelector('.link-input')?.addEventListener('click', function() {
            this.select();
            navigator.clipboard.writeText(this.value).then(() => {
                const hint = document.querySelector('.link-hint');
                const originalText = hint.innerHTML;
                hint.innerHTML = '✅ Copied to clipboard!';
                hint.style.color = '#28a745';
                
                setTimeout(() => {
                    hint.innerHTML = originalText;
                    hint.style.color = '#6c757d';
                }, 2000);
            });
        });
    </script>
</body>
</html>