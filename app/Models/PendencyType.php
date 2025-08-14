<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendencyType extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category',
        'priority_default',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function patientPendencies()
    {
        return $this->hasMany(PatientPendency::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
