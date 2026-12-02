<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PortalController extends Controller
{
    /**
     * Display the company portal homepage.
     */
    public function home(): View
    {
        Log::info('Company portal homepage visited.', [
            'app' => config('app.name'),
            'env' => app()->environment(),
        ]);

        return view('home');
    }

    /**
     * Display the About Us page.
     */
    public function about(): View
    {
        return view('about');
    }

    /**
     * Display the Services page.
     */
    public function services(): View
    {
        return view('services');
    }

    /**
     * Display the Contact Us page.
     */
    public function contact(): View
    {
        Log::info('Contact Us page visited.');

        return view('contact');
    }
}
