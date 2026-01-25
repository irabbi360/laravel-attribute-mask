<?php

namespace Irabbi360\LaravelAttributeMask\Tests;

use Irabbi360\LaravelAttributeMask\LaravelAttributeMaskServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app)
    {
        return [
            LaravelAttributeMaskServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        config()->set('database.default', 'testing');

        config()->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
        ]);

        config()->set('attribute-mask', [
            'mask_char' => '*',
            'text_masking' => [
                'show_start' => 3,
                'show_end' => 3,
            ],
            'email_masking' => [
                'show_domain' => true,
                'show_start' => 1,
                'show_end' => 1,
            ],
            'phone_masking' => [
                'show_start' => 3,
                'show_end' => 2,
                'patterns' => [
                    'phone',
                    'phone_number',
                    'mobile',
                    'mobile_number',
                    'telephone',
                    'cell',
                    'cell_phone',
                ],
            ],
            'url_masking' => [
                'show_protocol' => true,
                'show_domain' => true,
            ],
            'enabled' => true,
        ]);
    }
}
