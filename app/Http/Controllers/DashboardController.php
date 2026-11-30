<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Employee;
use App\Models\EmployeeFile;
use App\Models\Language;
use App\Models\LeaveRequest;
use App\Models\Member;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->isStaff()) {
            return redirect()->route('staff.index');
        }
        abort_unless($request->user()->isAuthor(), 403);

        $isAdmin = $request->user()->isAdmin();
        $people = [];

        if ($isAdmin) {
            $people = [
                ['label' => 'Employés', 'count' => Employee::count(), 'route' => 'employees.index', 'icon' => 'users', 'description' => 'Ouvrir le répertoire'],
                ['label' => 'Dossiers du personnel', 'count' => EmployeeFile::count(), 'route' => 'employee-files.index', 'icon' => 'folder-open', 'description' => 'Consulter les documents'],
                ['label' => 'Congés à traiter', 'count' => LeaveRequest::where('status', 'pending')->count(), 'route' => 'leave-requests.index', 'icon' => 'calendar-blank', 'description' => 'Voir les demandes'],
            ];
        }

        $content = [
            ['label' => 'Articles', 'count' => Post::count(), 'route' => 'post.index', 'icon' => 'article'],
        ];

        if ($isAdmin) {
            $content = array_merge($content, [
                ['label' => 'Projets', 'count' => Project::count(), 'route' => 'project.index', 'icon' => 'squares-four'],
                ['label' => 'Services', 'count' => Service::count(), 'route' => 'service.index', 'icon' => 'briefcase'],
                ['label' => 'Témoignages', 'count' => Testimonial::count(), 'route' => 'testimonial.index', 'icon' => 'quotes'],
                ['label' => 'Membres', 'count' => Member::count(), 'route' => 'member.index', 'icon' => 'identification-badge'],
                ['label' => 'Clients', 'count' => Client::count(), 'route' => 'client.index', 'icon' => 'buildings'],
            ]);
        }

        $contentLanguage = Language::where('is_default', 1)->value('code') ?? config('app.locale');

        return view('dashboard.index', compact('people', 'content', 'isAdmin', 'contentLanguage'));
    }
}
