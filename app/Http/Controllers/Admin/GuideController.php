<?php

namespace App\Http\Controllers\Admin;

use App\Models\Guide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuideController
{
    public function index(): View
    {
        return view('admin.records', [
            'section' => 'guides',
            'title' => 'Guides and checklists',
            'label' => 'guide',
            'nameField' => 'title',
            'records' => Guide::latest('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Guide);
    }

    public function store(Request $request): RedirectResponse
    {
        Guide::create($this->validateInput($request));

        return to_route('admin.guides.index')->with('status', 'Guide added.');
    }

    public function edit(Guide $guide): View
    {
        return $this->form($guide);
    }

    public function update(Request $request, Guide $guide): RedirectResponse
    {
        $guide->update($this->validateInput($request));

        return to_route('admin.guides.index')->with('status', 'Guide updated.');
    }

    public function destroy(Guide $guide): RedirectResponse
    {
        $guide->delete();

        return to_route('admin.guides.index')->with('status', 'Guide deleted.');
    }

    private function form(Guide $guide): View
    {
        return view('admin.form', [
            'section' => 'guides',
            'label' => 'guide',
            'record' => $guide,
        ]);
    }

    private function validateInput(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'content' => ['required', 'string', 'max:4000'],
            'checklist' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['required', 'boolean'],
        ]);
    }
}
