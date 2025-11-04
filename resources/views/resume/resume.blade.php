<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $name }} - CV</title>
    <link rel="stylesheet" href="{{ asset('css/resume.css') }}">
</head>
<body>
    <div class="container">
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
        
        <form method="POST" action="{{ route('logout') }}" style="margin-top: 10px;">
            @csrf
            <button type="submit" class="print-btn">Logout</button>
        </form>
    </div>
</body>
</html>