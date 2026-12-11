<?php

namespace App\Http\Controllers\Admin;

use App\Models\EvacuationCenter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EvacuationCenterController
{
    public function index(): View
    {
        return view('admin.records', [
            'section' => 'evacuation-centers',
            'title' => 'Evacuation centers',
            'label' => 'evacuation center',
            'nameField' => 'name',
            'records' => EvacuationCenter::latest('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return $this->form(new EvacuationCenter);
    }

    public function store(Request $request): RedirectResponse
    {
        EvacuationCenter::create($this->validateInput($request));

        return to_route('admin.evacuation-centers.index')->with('status', 'Evacuation center added.');
    }

    public function edit(EvacuationCenter $center): View
    {
        return $this->form($center);
    }

    public function update(Request $request, EvacuationCenter $center): RedirectResponse
    {
        $center->update($this->validateInput($request));

        return to_route('admin.evacuation-centers.index')->with('status', 'Evacuation center updated.');
    }

    public function destroy(EvacuationCenter $center): RedirectResponse
    {
        $center->delete();

        return to_route('admin.evacuation-centers.index')->with('status', 'Evacuation center deleted.');
    }

    private function form(EvacuationCenter $center): View
    {
        return view('admin.form', [
            'section' => 'evacuation-centers',
            'label' => 'evacuation center',
            'record' => $center,
        ]);
    }

    private function validateInput(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:999999'],
            'is_published' => ['required', 'boolean'],
        ]);
    }
}
