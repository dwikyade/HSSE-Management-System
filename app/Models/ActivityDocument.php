<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityDocument extends Model
{
    protected $fillable = ['safety_activity_id', 'document_type', 'file_name', 'file_path', 'uploaded_by'];
}
