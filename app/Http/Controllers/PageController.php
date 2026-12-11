<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Contact;
use App\Models\EvacuationCenter;
use App\Models\Guide;
use Illuminate\View\View;

class PageController
{
    public function home(): View
    {
        $latestAnnouncement = Announcement::where('is_published', true)
            ->latest('created_at')->latest('id')->first();

        return view('pages.home', compact('latestAnnouncement'));
    }

    public function guides(): View
    {
        $guideGroups = Guide::where('is_published', true)
            ->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('pages.guides', compact('guideGroups'));
    }

    public function contacts(): View
    {
        $contacts = Contact::where('is_published', true)->orderBy('name')->get();

        return view('pages.contacts', compact('contacts'));
    }

    public function evacuation(): View
    {
        $centers = EvacuationCenter::where('is_published', true)->orderBy('name')->get();

        return view('pages.evacuation', compact('centers'));
    }

    public function announcements(): View
    {
        $announcements = Announcement::where('is_published', true)
            ->latest('created_at')->latest('id')->get();

        return view('pages.announcements', compact('announcements'));
    }
}
