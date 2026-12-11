<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Spa extends Model
{
    protected $fillable = [
        'user_id',
        'business_name',
        'business_type',
        'owner_name',
        'business_contact_number',
        'business_email',
        'region',
        'province',
        'city',
        'address',
        'google_maps_location',
        'description',
        'treatment_rooms',
        'operating_hours',
        'business_logo_path',
        'business_photo_paths',
        'dti_sec_registration_path',
        'business_permit_path',
        'owner_valid_id_path',
        'bir_registration_path',
        'additional_permit_paths',
        'verification_status',
    ];

    protected function casts(): array
    {
        return [
            'business_photo_paths' => 'array',
            'additional_permit_paths' => 'array',
            'treatment_rooms' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
