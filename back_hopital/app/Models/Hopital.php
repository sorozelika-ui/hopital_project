<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hopital extends Model
{
    protected $table = 'hopitaux';

    protected $fillable = [
        'code',
        'nom',
        'adresse',
        'telephone',
        'email',
        'ville',
        'commune',
        'pays',
        'actif'
    ]; 
    public function hopitalServices()
    {
        return $this->hasMany(HopitalService::class, 'hopital_id');
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'hopital_service', 'hopital_id', 'service_id')
                    ->withPivot('tarif', 'actif')
                    ->withTimestamps();
    }
}
