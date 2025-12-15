<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherFactory> */
    use HasFactory;
    protected $table = 'tbl_teachers';
    protected $primaryKey = 'tid';
    protected $fillable = ['name', 'tel'];
}
