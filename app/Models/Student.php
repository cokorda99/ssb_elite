<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'student_code', 'full_name', 'gender', 'birth_date', 'age_group_id',
        'monthly_spp', 'parent_name', 'parent_whatsapp', 'parent_password', 'joined_at', 'status',
        'photo_path', 'kia_number', 'birth_certificate_number',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'joined_at' => 'date',
        'monthly_spp' => 'integer',
    ];

    public function ageGroup(): BelongsTo
    {
        return $this->belongsTo(AgeGroup::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(SppInvoice::class);
    }
}
