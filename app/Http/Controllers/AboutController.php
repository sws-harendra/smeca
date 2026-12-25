<?php

namespace App\Http\Controllers;

use App\Models\Director;
use App\Models\Milestone;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    /**
     * Display the About Us page.
     */
    public function index(): View
    {
        $directors = Director::query()->active()->get();
        $milestones = Milestone::query()->active()->get();
        $siteSettings = SiteSetting::allMap();

        return view('pages.about', compact('directors', 'milestones', 'siteSettings'));
    }
}
