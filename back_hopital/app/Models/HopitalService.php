<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HopitalService extends Model
{
    protected $table = 'hopital_service';

    protected $fillable = [
        'hopital_id',
        'service_id',
        'tarif',
        'actif'
    ];
    public function hopital()
    {
        return $this->belongsTo(Hopital::class, 'hopital_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
