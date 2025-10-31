<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'complaint_type',
        'urgency_level',
        'incident_date',
        'title',
        'description',
        'involved_parties',
        'submitter_name',
        'submitter_email',
        // 'status' is not included here because it has a default value
        // and is not meant to be set by the user upon creation.
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'incident_date' => 'date',
    ];
}