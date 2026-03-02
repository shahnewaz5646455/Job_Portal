<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jobs extends Model
{
   protected $fillable = [
    'title', 'company_name', 'location', 'category', 
    'job_type', 'salary_range', 'description', 
    'requirements', 'contact_email', 'is_active'
];
}
