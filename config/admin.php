<?php

use App\Models\Announcement;
use App\Models\Contact;
use App\Models\EvacuationCenter;
use App\Models\Guide;

return [
    'sections' => [
        'guides' => [
            'label' => 'Guides and checklists',
            'description' => 'Preparedness instructions and household checklists.',
            'model' => Guide::class,
        ],
        'contacts' => [
            'label' => 'Emergency contacts',
            'description' => 'Hotlines for local offices and emergency services.',
            'model' => Contact::class,
        ],
        'evacuation-centers' => [
            'label' => 'Evacuation centers',
            'description' => 'Shelter locations, landmarks, and capacity details.',
            'model' => EvacuationCenter::class,
        ],
        'announcements' => [
            'label' => 'Announcements',
            'description' => 'Public notices and community preparedness reminders.',
            'model' => Announcement::class,
        ],
    ],
];
