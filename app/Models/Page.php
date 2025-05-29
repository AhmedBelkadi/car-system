<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'banner_title',
        'banner_description',
        'main_content',
        'sections',
        'contact_info',
        'meta_title',
        'meta_description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sections' => 'array',
        'contact_info' => 'array',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getFormattedSections()
    {
        return is_array($this->sections) ? $this->sections : [];
    }

    public function getContactInfo()
    {
        return is_array($this->contact_info) ? $this->contact_info : [
            'address' => '',
            'phone' => '',
            'email' => '',
            'hours' => '',
        ];
    }
} 