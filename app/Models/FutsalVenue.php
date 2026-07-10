<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FutsalVenue extends Model
{
    protected $fillable = [
        'name',
        'description',
        'address',
        'whatsapp_admin',
        'image_path',
    ];

    public function fields()
    {
        return $this->hasMany(Field::class);
    }
}
