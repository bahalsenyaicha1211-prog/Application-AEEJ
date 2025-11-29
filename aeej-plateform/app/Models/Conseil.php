<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Conseil extends Model
{
    use HasFactory;
    protected $table='conseils';
    protected $primaryKey='idconseil';


    protected $fillable = [
        'matricule',
        'poste',
        'date_moni',
    ];
    
    public function membre(){
        return $this->belongsTo(Membre::class,'matricule','matricule');
    }

    //
}
