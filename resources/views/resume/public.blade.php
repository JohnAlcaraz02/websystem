<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $resume->name }} - CV</title>
    <link rel="stylesheet" href="{{ asset('css/resume.css') }}">
    <style>
        .top-bar {
            position: fixed;
            top: 0;
            right: 0;
            padding: 20px;
            z-index: 1000;
            display: flex;
            gap: 10px;
        }
        
        .auth-btn {
            padding: 10px 20px;
            background: #3498db;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: background 0.3s;
        }
        
        .auth-btn:hover {
            background: #2980b9;
        }
        
        .auth-btn.dashboard {
            background: #27ae60;
        }
        
        .auth-btn.dashboard:hover {
            background: #229954;
        }
    </style>
</head>
<body>
    <!-- Top Bar with Login/Dashboard button -->
    <div class="top-bar">
        @guest
            <a href="{{ route('login') }}" class="auth-btn">Login</a>
        @endguest
        
        @auth
            @if(Auth::id() == $userId)
                <a href="{{ route('dashboard') }}" class="auth-btn dashboard">Dashboard</a>
            @endif
        @endauth
    </div>

    <div class="container">
        {{-- Display user's uploaded picture or default avatar --}}
        <img 
            src="{{ $resume->profile_picture ? asset('storage/' . $resume->profile_picture) : asset('images/default-avatar.png') }}" 
            alt="Profile Picture" 
            class="profile-pic"
        >

        <h1>{{ $resume->name }}</h1>
        <p class="contact">
            {{ $resume->address }} | {{ $resume->phone }} | 
            <a href="mailto:{{ $resume->email }}">{{ $resume->email }}</a>
        </p>

        <div class="section">
            <h2>Objective</h2>
            <p>{{ $resume->objective }}</p>
        </div>

        <div class="section">
            <h2>Technical Skills</h2>
            <ul>
                @foreach($resume->skills as $category => $skillset)
                    <li><strong>{{ $category }}:</strong> {{ $skillset }}</li>
                @endforeach
            </ul>
        </div>

        <div class="section">
            <h2>Education</h2>
            <p><strong>{{ $resume->university }}</strong><br>
            {{ $resume->degree }}<br>
            {{ $resume->graduation }}</p>
        </div>

        @if($resume->projects && count($resume->projects) > 0)
        <div class="section">
            <h2>Projects & Practical Experience</h2>
            <ul>
                @foreach($resume->projects as $title => $desc)
                    <li><strong>{{ $title }}:</strong> {{ $desc }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if($resume->workshops && count($resume->workshops) > 0)
        <div class="section">
            <h2>Workshops & Online Learning</h2>
            <ul>
                @foreach($resume->workshops as $w)
                    <li>{{ $w }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if($resume->organizations && count($resume->organizations) > 0)
        <div class="section">
            <h2>Organizations</h2>
            <ul>
                @foreach($resume->organizations as $org)
                    <li>{{ $org }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <button class="print-btn" onclick="window.print()">🖨️ Print Resume</button>
    </div>
</body>
</html>