<?php

namespace Irabbi360\LaravelAttributeMask\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Irabbi360\LaravelAttributeMask\LaravelAttributeMask
 */
class LaravelAttributeMask extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Irabbi360\LaravelAttributeMask\LaravelAttributeMask::class;
    }
}
