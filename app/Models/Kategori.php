<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'kategori',
    ];

    public function beritas()
    {
        return $this->hasMany(Berita::class);
    }
}
