<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $table = 'departments';
    protected $primaryKey = 'dept_id';
    public $timestamps = false;

    protected $fillable = ['dept_name', 'location'];

    // Relasi: 1 Departemen punya banyak Karyawan
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'dept_id', 'dept_id');
    }
}
