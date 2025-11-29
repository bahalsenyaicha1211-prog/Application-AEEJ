<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Finance extends Model
{
   use HasFactory;
   protected $table="finances";
   protected $primaryKey="idfinance";
   public $timestamps = true;

   protected $fillable = [
      'idacti',
      'montant',
      'dateFinancement', // si tu changes le nom dans migration; sinon 'dateFinancement'
  ];

   public function activite(){
    return $this->belongsTo(Activite::class,'idacti','idacti');
   }
}
