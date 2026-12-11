<?php

namespace App\Http\Controllers\Admin;

use Illuminate\View\View;

class DashboardController
{
    public function __invoke(): View
    {
        $sections = config('admin.sections');

        foreach ($sections as $key => $section) {
            $sections[$key]['counts'] = $section['model']::query()
                ->selectRaw('COUNT(*) as total, COUNT(CASE WHEN is_published = ? THEN 1 END) as published', [true])
                ->first();
        }

        return view('admin.home', ['sections' => $sections]);
    }
}
