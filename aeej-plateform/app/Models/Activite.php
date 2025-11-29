<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activite extends Model
{
   use HasFactory;
    protected $table='activites';
    protected $primaryKey='idacti';
    public $timestamps=true;

    protected $fillable = [
      'libelle', // tu peux renommer en 'libelle' si tu changes la migration
      'categorie',
      'date',
    ];

    
     public function finances(){
        return $this->hasMany(Finance::class,'idacti','idacti');
     }
     
     public function typeCotisations(){
        return $this->hasMany(Type_cotisation::class,'idacti','idacti');
     }
     
     public function cotisations(){
        return $this->hasMany(Cotisation::class,'idacti','idacti');
     }
}

