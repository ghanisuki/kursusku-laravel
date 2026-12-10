<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public const ACTIONS = ['create' => 'CREATE', 'update' => 'UPDATE', 'delete' => 'DELETE'];

    public const MODULES = ['Course', 'Participant', 'Enrollment', 'Staff'];

    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'action',
        'module',
        'record_id',
        'description',
        'ip_address',
    ];
}
