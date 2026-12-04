<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ObservationAttachment extends Model
{
    protected $fillable = ['safety_observation_id', 'file_name', 'file_path', 'mime_type', 'file_size'];
}
