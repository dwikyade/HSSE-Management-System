<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermitFormSubmission extends Model
{
    protected $fillable = ['permit_id', 'field_id', 'field_key', 'field_value'];
}
