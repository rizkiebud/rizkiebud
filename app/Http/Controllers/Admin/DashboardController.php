<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\About;
use App\Models\Service;
use App\Models\Project;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'services' => Service::count(),
            'projects' => Project::count(),
            'contacts' => Contact::where('status', 'unread')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
