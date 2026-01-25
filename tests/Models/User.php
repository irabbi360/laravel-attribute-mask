<?php

namespace Irabbi360\LaravelAttributeMask\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Irabbi360\LaravelAttributeMask\Concern\HasMaskedAttributes;

class User extends Model
{
    use HasMaskedAttributes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'ssn',
        'api_key',
    ];

    protected $table = 'users';

    public $timestamps = false;

    protected array $maskable = [
        'email',
        'phone',
        'ssn',
        'api_key',
    ];
}
