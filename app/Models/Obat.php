<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $guarded = [];

    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    }
}
