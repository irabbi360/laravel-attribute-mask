<?php

namespace Irabbi360\LaravelAttributeMask\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Irabbi360\LaravelAttributeMask\Concern\HasMaskedAttributes;
use Irabbi360\LaravelAttributeMask\Concern\PropertyMaskable;

class Product extends Model implements PropertyMaskable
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
