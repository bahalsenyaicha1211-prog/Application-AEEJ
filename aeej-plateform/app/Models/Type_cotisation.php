<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Type_cotisation extends Model  
{
    use HasFactory;
    protected $table='type_cotisations';
    protected $primaryKey='id';
    public $timestamps=true;

    protected $fillable=[
        'nom',
        'idacti',
        'montant',
    ];

    
    public function activite()
    {
        return $this->belongsTo(Activite::class, 'idacti', 'idacti');
    }

    public function cotisations(){
        return $this->hasMany(Cotisation::class,'type_cotisation_id','id');
    }
}
