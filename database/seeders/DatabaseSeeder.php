<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Contact;
use App\Models\EvacuationCenter;
use App\Models\Guide;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->hideOldDemoRecords();
        $this->seedGuides();
        $this->seedContacts();
        $this->seedEvacuationCenters();
        $this->seedAnnouncements();
    }

    private function hideOldDemoRecords(): void
    {
        Guide::where('title', 'Sample household checklist')
            ->where('content', 'Practice using the household checklist for this classroom demonstration.')
            ->where('is_published', true)->update(['is_published' => false]);
        Contact::where('name', 'Sample community office')->whereNull('telephone')->whereNull('mobile')
            ->where('is_published', true)->update(['is_published' => false]);
        EvacuationCenter::where('name', 'Sample evacuation center')->where('address', 'Demonstration address only')
            ->where('is_published', true)->update(['is_published' => false]);
        Announcement::where('title', 'Sample community preparedness activity')->where('posted_by', 'Classroom demonstration')
            ->where('is_published', true)->update(['is_published' => false]);
    }

    private function seedGuides(): void
    {
        Guide::firstOrCreate(['title' => 'Prepare your household for a typhoon'], [
            'category' => 'Typhoons',
            'content' => 'Check DOST-PAGASA bulletins for the areas covered, the wind signal and when strong winds may arrive. Follow instructions from Bato MDRRMO and barangay officials, especially if they advise your household to evacuate.',
            'checklist' => "Pack drinking water, ready-to-eat food, a flashlight and first-aid supplies.\nPlan how household members will contact each other.\nReview your evacuation route with your household.",
            'is_published' => true,
        ]);
        Guide::firstOrCreate(['title' => 'Respond to rising floodwater'], [
            'category' => 'Flooding',
            'content' => 'Monitor local flood warnings and move to a safe area early if you need to leave. Avoid walking or driving through floodwater. Roads and bridges can be unsafe even when they are familiar.',
            'checklist' => "Know the warning system used in your barangay.\nStore drinking water and move essential supplies above likely flood levels.\nIdentify a route to higher ground that avoids low crossings.",
            'is_published' => true,
        ]);
        Guide::firstOrCreate(['title' => 'Plan for a coastal storm surge'], [
            'category' => 'Storm surge',
            'content' => 'During a tropical cyclone, the sea can rise and flood low-lying coastal areas. Check PAGASA storm surge information and follow evacuation instructions from Bato MDRRMO or barangay officials.',
            'checklist' => "Find a safe route to higher ground or a location designated by the LGU.\nPlan how to help household members reach safety.\nBring your go-bag when instructed to evacuate.",
            'is_published' => true,
        ]);
        Guide::firstOrCreate(['title' => 'Duck, cover and hold during an earthquake'], [
            'category' => 'Earthquakes',
            'content' => 'If you are indoors when shaking starts, drop to the ground, shelter under a sturdy table if one is nearby and hold on until the shaking stops. If you cannot get to cover, protect your head and neck with your arms. Be alert for aftershocks.',
            'checklist' => "Identify sturdy cover away from windows and heavy objects.\nSecure furniture and objects that could fall.\nPractise duck, cover and hold with your household.",
            'is_published' => true,
        ]);
    }

    private function seedContacts(): void
    {
        Contact::firstOrCreate(['name' => 'Bato Municipal Disaster Risk Reduction and Management Office (MDRRMO)'], [
            'mobile' => '0977-631-1351',
            'is_published' => true,
        ]);
        Contact::firstOrCreate(['name' => 'Bato Bureau of Fire Protection (BFP)'], [
            'telephone' => '(052) 741-1334',
            'mobile' => '0946-868-4696',
            'is_published' => true,
        ]);
        Contact::firstOrCreate(['name' => 'Bato Municipal Police Station (PNP)'], [
            'mobile' => '0920-586-2583',
            'is_published' => true,
        ]);
        Contact::firstOrCreate(['name' => 'Bato Maternity and Children’s Hospital (BMCH)'], [
            'mobile' => '0948-199-5885',
            'is_published' => true,
        ]);
    }

    private function seedEvacuationCenters(): void
    {
        EvacuationCenter::firstOrCreate(['name' => 'Buenavista Evacuation Center'], [
            'address' => 'Barangay Buenavista, Bato, Catanduanes',
            'is_published' => true,
        ]);
        EvacuationCenter::firstOrCreate(['name' => 'Ilawod Poblacion Evacuation Center'], [
            'address' => 'Ilawod Poblacion, Bato, Catanduanes',
            'is_published' => true,
        ]);
    }

    private function seedAnnouncements(): void
    {
        Announcement::firstOrCreate(['title' => 'Check official typhoon bulletins for Bato'], [
            'body' => 'Use the DOST-PAGASA Tropical Cyclone Bulletin to check whether Catanduanes or Bato is covered. Follow Bato MDRRMO and barangay instructions for local evacuation or road updates.',
            'posted_by' => 'Buenavista Disaster Info project',
            'is_published' => true,
        ]);
        Announcement::firstOrCreate(['title' => 'Confirm your evacuation center with Bato MDRRMO'], [
            'body' => 'The Evacuation page lists centers named in public government records. For an active incident, confirm which center is open and which route to use with Bato MDRRMO or your barangay officials.',
            'posted_by' => 'Buenavista Disaster Info project',
            'is_published' => true,
        ]);
    }
}
