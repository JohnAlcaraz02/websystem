<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Resume;
use App\Models\User;

class ResumeController extends Controller
{
    /**
     * Public view - anyone can access with URL like /resume/{id}
     */
    public function publicView($id)
    {
        $user = User::findOrFail($id);
        $resume = $user->resume;

        if (!$resume) {
            abort(404, 'Resume not found');
        }

        return view('resume.public', [
            'resume' => $resume,
            'userId' => $id
        ]);
    }

    /**
     * Dashboard - logged in users only
     */
    public function dashboard()
    {
        $resume = Auth::user()->resume;

        if (!$resume) {
            $resume = $this->createDefaultResume();
        }

        return view('resume.dashboard', ['resume' => $resume]);
    }

    /**
     * Edit page - logged in users only
     */
    public function edit()
    {
        $resume = Auth::user()->resume;

        if (!$resume) {
            $resume = $this->createDefaultResume();
        }

        return view('resume.edit', ['resume' => $resume]);
    }

    /**
     * Update resume - with validation and filters
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|regex:/^[A-Za-z\s\.]+$/',
            'address' => 'required|string|max:255',
            'phone' => [
                'required',
                'regex:/^(09|\+639)\d{9}$/', // PH number format only
            ],
            'email' => 'required|email|max:100',
            'objective' => 'required|string|min:30|max:500',
            'university' => 'required|string|max:150',
            'degree' => 'required|string|max:150',
            'graduation' => 'required|string|max:50',
            'skills' => 'nullable|array',
            'skills.*' => 'nullable|string|max:100',
            'profile_picture' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'projects' => 'nullable|string|max:1000',
            'workshops' => 'nullable|string|max:1000',
            'organizations' => 'nullable|string|max:1000',
        ], [
            'name.regex' => 'The name should only contain letters, spaces, and periods.',
            'phone.regex' => 'Phone number must start with 09 or +639 and have 11 digits.',
            'objective.min' => 'Please write at least 30 characters for your objective.',
            'profile_picture.max' => 'Profile picture size must not exceed 2MB.',
        ]);

        // Trim all input values
        // $validated = array_map('trim', $validated);

        $resume = Auth::user()->resume;

        if (!$resume) {
            return redirect()->route('dashboard')->with('error', 'Resume not found');
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            if ($resume->profile_picture) {
                \Storage::delete($resume->profile_picture);
            }
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        // Convert text areas into arrays
        $projects = $this->convertLinesToKeyValue($validated['projects'] ?? '');
        $workshops = $this->convertLinesToArray($validated['workshops'] ?? '');
        $organizations = $this->convertLinesToArray($validated['organizations'] ?? '');

        // Update resume data
        $resume->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'objective' => $validated['objective'],
            'university' => $validated['university'],
            'degree' => $validated['degree'],
            'graduation' => $validated['graduation'],
            'skills' => $validated['skills'] ?? $resume->skills,
            'profile_picture' => $validated['profile_picture'] ?? $resume->profile_picture,
            'projects' => $projects,
            'workshops' => $workshops,
            'organizations' => $organizations,
        ]);

        return redirect()->route('dashboard')->with('success', 'Resume updated successfully!');
    }

    /**
     * Helper: Convert textarea to array (for workshops, orgs)
     */
    private function convertLinesToArray($text)
    {
        return array_values(array_filter(array_map('trim', explode("\n", $text))));
    }

    /**
     * Helper: Convert textarea to key:value pairs (for projects)
     */
    private function convertLinesToKeyValue($text)
    {
        $result = [];
        foreach (explode("\n", $text) as $line) {
            $line = trim($line);
            if (!empty($line)) {
                $parts = explode(':', $line, 2);
                $result[trim($parts[0])] = $parts[1] ?? '';
            }
        }
        return $result;
    }

    /**
     * Create default resume template for new users
     */
    private function createDefaultResume()
    {
        return Resume::create([
            'user_id' => Auth::id(),
            'name' => Auth::user()->name,
            'address' => 'Click Edit to add your address',
            'phone' => '+63 XXX XXX XXXX',
            'email' => Auth::user()->email,
            'objective' => 'Add your career objective or professional summary here. Describe what you’re looking for and what makes you unique.',
            'skills' => [
                'Programming Languages' => 'e.g., Python, Java, JavaScript, PHP',
                'Web Development' => 'e.g., HTML, CSS, Laravel, React',
                'Database' => 'e.g., MySQL, PostgreSQL, MongoDB',
                'Tools & Technologies' => 'e.g., Git, Docker, VS Code',
            ],
            'university' => 'Your University Name',
            'degree' => 'Bachelor of Science in Computer Science',
            'graduation' => 'Expected: Month Year',
            'projects' => [
                'Project Name 1' => 'Brief description of what you built and technologies used',
                'Project Name 2' => 'Brief description of what you built and technologies used',
            ],
            'workshops' => [
                'Workshop/Course Name - Provider (Year)',
                'Certification Name - Issuing Organization (Year)',
            ],
            'organizations' => [
                'Organization Name - Role (Year)',
                'Club/Society Name - Position (Year)',
            ],
        ]);
    }
}
