<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    protected $table = 'departemen';
    protected $primaryKey = 'kode_dept';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_dept',
        'nama_dept'
    ];

    public $timestamps = false;
}