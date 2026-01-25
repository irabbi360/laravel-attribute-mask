<?php

namespace Irabbi360\LaravelAttributeMask;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Irabbi360\LaravelAttributeMask\Commands\LaravelAttributeMaskCommand;

class LaravelAttributeMaskServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('laravel-attribute-mask')
            ->hasConfigFile()
            ->hasCommand(LaravelAttributeMaskCommand::class);
    }
}
