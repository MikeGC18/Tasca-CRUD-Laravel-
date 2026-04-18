<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    use HasFactory;


    protected $table = 'tasks'; 

   protected $fillable = [
    'title',        
    'description', 
    'user_id', 
    'category_id',
    'created_at',
    'due_date',
    ];

   
    public function user() 
    {
        return $this->belongsTo(User::class);
    }

    public function categoria() {
    return $this->belongsTo(Categoria::class, 'category_id');
    }
}