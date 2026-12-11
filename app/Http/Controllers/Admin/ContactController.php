<?php

namespace App\Http\Controllers\Admin;

use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController
{
    public function index(): View
    {
        return view('admin.records', [
            'section' => 'contacts',
            'title' => 'Contacts',
            'label' => 'contact',
            'nameField' => 'name',
            'records' => Contact::latest('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Contact);
    }

    public function store(Request $request): RedirectResponse
    {
        Contact::create($this->validateInput($request));

        return to_route('admin.contacts.index')->with('status', 'Contact added.');
    }

    public function edit(Contact $contact): View
    {
        return $this->form($contact);
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $contact->update($this->validateInput($request));

        return to_route('admin.contacts.index')->with('status', 'Contact updated.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return to_route('admin.contacts.index')->with('status', 'Contact deleted.');
    }

    private function form(Contact $contact): View
    {
        return view('admin.form', [
            'section' => 'contacts',
            'label' => 'contact',
            'record' => $contact,
        ]);
    }

    private function validateInput(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'telephone' => ['nullable', 'required_without:mobile', 'string', 'max:30', 'regex:/^\+?(?=(?:\D*\d){7})[0-9 ()-]+$/'],
            'mobile' => ['nullable', 'required_without:telephone', 'string', 'max:30', 'regex:/^\+?(?=(?:\D*\d){7})[0-9 ()-]+$/'],
            'is_published' => ['required', 'boolean'],
        ], [
            'telephone.required_without' => 'Enter a telephone or mobile number.',
            'mobile.required_without' => 'Enter a mobile or telephone number.',
            'telephone.regex' => 'Enter a valid telephone number.',
            'mobile.regex' => 'Enter a valid mobile number.',
        ]);
    }
}
