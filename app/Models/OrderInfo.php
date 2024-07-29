<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'type_of_paper',
        'type_of_service',
        'urgency',
        'quality_level',
        'no_of_pages',
        'software_service',
        'plagiarism_report',
        'subject_area',
        'your_topic',
        'attach_files',
        'academic_level',
        'writing_style',
        'preferred_language',
        'required_references',
        'detailed_instructions',
        'find_us',
    ];

    protected $casts = [
        'attach_files' => 'array',
    ];

    public function order() {
        return $this->belongsTo(Order::class);
    }
}
