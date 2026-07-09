<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PantryProduct extends Model
{
    use HasFactory;
    // protected $table = 'pantry_products';

    protected $fillable = [
        'product_name',
        'description',
        'price',
        'stock_qty',
        'image',
        'status',
    ];
}
