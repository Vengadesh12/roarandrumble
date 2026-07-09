<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'name',
        'duration',
        'price',
        'grace_time',
        'is_active',
    ];

    public function sessions()
    {
        return $this->hasMany(Session::class);
    }
}
