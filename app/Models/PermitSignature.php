<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermitSignature extends Model
{
    protected $fillable = ['permit_id', 'user_id', 'role_name', 'signer_name', 'signed_at', 'signature_hash'];

    protected $casts = ['signed_at' => 'datetime'];
}
