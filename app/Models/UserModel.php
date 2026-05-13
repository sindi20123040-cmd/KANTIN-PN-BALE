<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    // Sesuaikan dengan kolom di database kamu
    protected $allowedFields = ['username', 'password', 'role', 'nama', 'no_wa'];
}