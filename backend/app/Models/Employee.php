<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'emp_id';
    public $timestamps = false;

    protected $fillable = ['nip', 'full_name', 'dept_id', 'salary', 'hire_date'];

    // Lengkapi relasi belongsTo agar setiap Karyawan tahu Departemennya
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'dept_id', 'dept_id');
    }
}
