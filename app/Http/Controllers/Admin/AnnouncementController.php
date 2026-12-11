<?php

namespace App\Http\Controllers\Admin;

use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController
{
    public function index(): View
    {
        return view('admin.records', [
            'section' => 'announcements',
            'title' => 'Announcements',
            'label' => 'announcement',
            'nameField' => 'title',
            'records' => Announcement::latest('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Announcement);
    }

    public function store(Request $request): RedirectResponse
    {
        Announcement::create($this->validateInput($request));

        return to_route('admin.announcements.index')->with('status', 'Announcement added.');
    }

    public function edit(Announcement $announcement): View
    {
        return $this->form($announcement);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($this->validateInput($request));

        return to_route('admin.announcements.index')->with('status', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return to_route('admin.announcements.index')->with('status', 'Announcement deleted.');
    }

    private function form(Announcement $announcement): View
    {
        return view('admin.form', [
            'section' => 'announcements',
            'label' => 'announcement',
            'record' => $announcement,
        ]);
    }

    private function validateInput(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:4000'],
            'posted_by' => ['required', 'string', 'max:120'],
            'is_published' => ['required', 'boolean'],
        ]);
    }
}
