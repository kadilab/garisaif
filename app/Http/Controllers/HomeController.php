<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Service;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $gallery = Gallery::where('type', 'image')->where('is_active', true)->latest()->take(6)->get();
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        return view('frontend.home', compact('services', 'gallery', 'settings'));
    }

    public function about()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('frontend.about', compact('settings'));
    }

    public function services()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('frontend.services', compact('services', 'settings'));
    }

    public function serviceDetail($slug)
    {
        $service = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $otherServices = Service::where('is_active', true)->where('id', '!=', $service->id)->take(4)->get();
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('frontend.service-detail', compact('service', 'otherServices', 'settings'));
    }

    public function gallery()
    {
        $images = Gallery::where('type', 'image')->where('is_active', true)->orderByDesc('created_at')->get();
        $videos = Gallery::where('type', 'video')->where('is_active', true)->orderByDesc('created_at')->get();
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('frontend.gallery', compact('images', 'videos', 'settings'));
    }

    public function contact()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('frontend.contact', compact('settings'));
    }
}
