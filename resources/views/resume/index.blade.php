<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $name }} - CV</title>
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
        
        .auth-btn.edit {
            background: #27ae60;
        }
        
        .auth-btn.edit:hover {
            background: #229954;
        }
        
        .auth-btn.logout {
            background: #e74c3c;
        }
        
        .auth-btn.logout:hover {
            background: #c0392b;
        }

        body {
            padding-top: 0;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <!-- Top Bar with Login/Edit/Logout buttons -->
    <div class="top-bar">
        @guest
            <a href="{{ route('login') }}" class="auth-btn">Login</a>
        @endguest
        
        @auth
            <a href="{{ route('resume.edit') }}" class="auth-btn edit">Edit Resume</a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="auth-btn logout">Logout</button>
            </form>
        @endauth
    </div>

    <div class="container">
        @if(session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        <img src="{{ asset('images/bf010f7d-4a7b-4265-8bd4-cb458e2b845d.jpg') }}" alt="Profile Picture" class="profile-pic">

        <h1>{{ $name }}</h1>
        <p class="contact">
            {{ $contact['address'] }} | {{ $contact['phone'] }} | 
            <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>
        </p>

        <div class="section">
            <h2>Objective</h2>
            <p>{{ $objective }}</p>
        </div>

        <div class="section">
            <h2>Technical Skills</h2>
            <ul>
                @foreach($skills as $category => $skillset)
                    <li><strong>{{ $category }}:</strong> {{ $skillset }}</li>
                @endforeach
            </ul>
        </div>

        <div class="section">
            <h2>Education</h2>
            <p><strong>{{ $education['university'] }}</strong><br>
            {{ $education['degree'] }}<br>
            {{ $education['graduation'] }}</p>
        </div>

        <div class="section">
            <h2>Projects & Practical Experience</h2>
            <ul>
                @foreach($projects as $title => $desc)
                    <li><strong>{{ $title }}:</strong> {{ $desc }}</li>
                @endforeach
            </ul>
        </div>

        <div class="section">
            <h2>Workshops & Online Learning</h2>
            <ul>
                @foreach($workshops as $w)
                    <li>{{ $w }}</li>
                @endforeach
            </ul>
        </div>

        <div class="section">
            <h2>Organizations</h2>
            <ul>
                @foreach($organizations as $org)
                    <li>{{ $org }}</li>
                @endforeach
            </ul>
        </div>

        <button class="print-btn" onclick="window.print()">🖨️ Print Resume</button>
    </div>
</body>
</html>