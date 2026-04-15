<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'nama_kategori',
        'pj_divisi'
    ];


    public function items()
    {
        return $this->hasMany(Item::class, 'kategori', 'id');
    }
}
