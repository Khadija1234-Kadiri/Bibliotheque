<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';
    protected $fillable = ['titre', 'auteur', 'description','image','categorie', 'disponible'];
   
   
    protected function casts() : array {

       return [ 'disponible' => 'boolean']; 
    }

}