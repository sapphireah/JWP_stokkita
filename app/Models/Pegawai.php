<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'users';

    protected $fillable = ['id', 'name', 'email', 'password', 'role', 'email_verified_at','remember_token', 'created_at', 'updated_up'];
}
