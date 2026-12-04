<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermitAttachment extends Model
{
    protected $fillable = ['permit_id', 'document_type', 'file_name', 'file_path', 'mime_type', 'file_size', 'uploaded_by'];
}
