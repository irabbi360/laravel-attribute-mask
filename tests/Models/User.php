<?php

namespace Irabbi360\LaravelAttributeMask\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Irabbi360\LaravelAttributeMask\Concern\HasMaskedAttributes;
use Irabbi360\LaravelAttributeMask\Concern\Maskable;

class User extends Model implements Maskable
{
    use HasMaskedAttributes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'phone_number',
        'mobile',
        'mobile_number',
        'telephone',
        'cell',
        'cell_phone',
        'ssn',
        'api_key',
    ];

    protected $table = 'users';

    public $timestamps = false;

    /**
     * Get the attributes that should be maskable.
     *
     * @return array<string, string>
     */
    public function maskables(): array
    {
        return [
            'email',
            'phone',
            'phone_number',
            'mobile',
            'mobile_number',
            'telephone',
            'cell',
            'cell_phone',
            'ssn',
            'api_key',
        ];
    }
}
