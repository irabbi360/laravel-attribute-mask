<?php

namespace Irabbi360\LaravelAttributeMask\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Irabbi360\LaravelAttributeMask\Concern\HasMaskedAttributes;

class Product extends Model
{
    use HasMaskedAttributes;

    protected $fillable = [
        'name',
        'sku',
        'price',
    ];

    protected $table = 'products';

    public $timestamps = false;

    /**
     * Using property-based maskable definition
     */
    protected array $maskable = [
        'sku',
        'price',
    ];
}
