<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    protected $fillable = ['title', 'category', 'content', 'checklist', 'is_published'];

    public function checklistItems(): array
    {
        $lines = preg_split('/\R/', $this->checklist ?? '');

        return array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
    }
}
