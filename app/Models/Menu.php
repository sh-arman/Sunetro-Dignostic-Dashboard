<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'menu_name',
        'icon',
        'submenu',
        'url',
        'status',
    ];
    public function menu()
    {
        return $this->hasOne(Menu::class,'id', 'id');
    }
}
