<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bureau extends Model
{
    use HasFactory;
    protected $table='bureaux';
    protected $primaryKey='idposte';
    public $timestamps=true;

    protected $fillable=[
        'matricule',
        'poste',
        'annee_fonction'
    ];


    public function membre()
    {
        return $this->belongsTo(Membre::class, 'matricule', 'matricule');
    }


}