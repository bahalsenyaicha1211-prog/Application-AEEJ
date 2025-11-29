<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Pays extends Model
{
    use HasFactory;
    
    protected $table='pays';
    protected $primaryKey='idpays';
    public $timestamps=true;
    
    protected $fillable = [
        'nom',
    ];

    public function membre(){
        return $this->hasMany(Membre::class,'idpays','idpays');
    }

}
