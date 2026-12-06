<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';

    protected $fillable = [
        'code',
        'nom',
        'description',
        'actif'
    ];
    public function hopitalServices()
    {
        return $this->hasMany(HopitalService::class, 'service_id');
    }

    public function hopitaux()
    {
        return $this->belongsToMany(Hopital::class, 'hopital_service', 'service_id', 'hopital_id')
                    ->withPivot('tarif', 'actif')
                    ->withTimestamps();
    }
}
