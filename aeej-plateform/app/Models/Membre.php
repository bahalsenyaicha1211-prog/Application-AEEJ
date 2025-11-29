<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membre extends Model
{
    use HasFactory;
    protected $table ='membres';
    protected $primaryKey="matricule";

    public $incrementing = false; // la clé n'est pas auto-incrémentée
    protected $keyType = 'string'; // le type est une chaîne de caractères
    public $timestamps = true;



   // Liste des champs autorisés à l'insert/update (mass assignable)
    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'sexe',
        'iddep',
        'idpays',
        'promotion', 
        'adresse',
        'telephone',
        'email',
    ];  


          public function bureau()
    {
        return $this->hasOne(Bureau::class, 'matricule', 'matricule');
    }



        public function conseil(){
            return $this->hasOne(Conseil::class,'matricule','matricule');
            }

        public function cotisations(){
            return $this->hasMany(Cotisation::class,'matricule','matricule');
            }

        public function departement(){
            return $this->belongsTo(Departement::class,'iddep','iddep');
            }

        public function pays(){
            return $this->belongsTo(Pays::class,'idpays','idpays');
            }

         public function user(){
            return $this->hasOne(User::class,'matricule','matricule');
         }
}  


