<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Product::where('status', 'Aktif')
            ->latest()
            ->paginate(5);

        return view('page.project', compact('projects'));
    }

    public function show($id)
    {
        $project = Product::findOrFail($id);

        return view('page.project-detail', compact('project'));
    }
}
