<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'menu_id',
        'qty',
        'notes'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
