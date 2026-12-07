<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Product;
use App\Models\Gallery;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProject = Project::count();
        $totalArticle = Article::count();
        $totalCompanyProfile = CompanyProfile::count();
        $totalProduct = Product::count();
        $totalGallery = Gallery::count();

        return view('admin.dashboard', compact(
            'totalProject',
            'totalArticle',
            'totalCompanyProfile',
            'totalProduct',
            'totalGallery'
        ));
    }
}
