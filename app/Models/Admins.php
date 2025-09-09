<?php

namespace App\Models;

use CodeIgniter\Model;

class Admins extends Model
{
    protected $table         = 'admins';
    protected $primaryKey    = 'admin_id';
    protected $allowedFields = ['name', 'email', 'password', 'created_at', 'updated_at'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}