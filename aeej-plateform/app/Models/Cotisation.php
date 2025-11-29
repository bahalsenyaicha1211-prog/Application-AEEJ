<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotisation extends Model
{
    use HasFactory;
    protected $table='cotisations';
    protected $primaryKey='idcotisation';
    public  $timestamps=true;

    protected $fillable = [
        'matricule',
        'idacti',
        'type_coisation_id',
        'montant',
        'paye',
        'reste',
        'date_paye',
    ];


    public function membre(){
    return $this->belongsTo(Membre::class,'matricule','matricule');
    }

    public function type_cotisation(){
        return $this->belongsTo(Type_cotisation::class,'type_cotisation_id','id');
}

public function activite()
    {
        return $this->belongsTo(Activite::class, 'idacti', 'idacti');
    }
}