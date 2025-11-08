<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;
use App\Models\Service;
use App\Models\Project;
use App\Models\Contact;

class FrontendController extends Controller
{
    public function index()
    {
        $about = About::first();
        $services = Service::take(6)->get();
        $projects = Project::latest()->take(6)->get();

        return view('frontend.index', compact('about', 'services', 'projects'));
    }

    public function about()
    {
        $about = About::first();
        return view('frontend.about', compact('about'));
    }

    public function services()
    {
        $services = Service::paginate(9);
        return view('frontend.services', compact('services'));
    }

    public function projects()
    {
        $projects = Project::latest()->paginate(9);
        return view('frontend.projects', compact('projects'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'subject' => 'required|string|max:255',
            'message' => 'required',
        ]);

        Contact::create($validated);

        return redirect()->back()
            ->with('success', 'Your message has been sent successfully!');
    }
}
