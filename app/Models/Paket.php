<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $guarded = [];

    const KATEGORI = ['komplit' => 'Cuci Komplit', 'dry_clean' => 'Dry Clean', 'satuan' => 'Cuci Satuan'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
