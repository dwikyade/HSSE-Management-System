<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionAttachment extends Model
{
    protected $fillable = ['inspection_id', 'file_name', 'file_path', 'caption', 'uploaded_by'];
}
