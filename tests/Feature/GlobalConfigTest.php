<?php

use Illuminate\Support\Facades\Schema;
use Irabbi360\LaravelAttributeMask\Tests\Models\User;
use Irabbi360\LaravelAttributeMask\Tests\TestCase;

describe('Global Configuration', function () {
    beforeEach(function () {
        Schema::create('users', function ($table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('mobile')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('telephone')->nullable();
            $table->string('cell')->nullable();
            $table->string('cell_phone')->nullable();
            $table->string('ssn')->nullable();
            $table->string('api_key')->nullable();
        });
    });

    test('disables masking when enabled is false', function () {
        config(['attribute-mask.enabled' => false]);

        $user = User::create([
            'email' => 'john@example.com',
            'ssn' => '123456789',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->email)->toBe('john@example.com');
        expect($retrieved->ssn)->toBe('123456789');
    });

    test('enables masking when enabled is true', function () {
        config(['attribute-mask.enabled' => true]);

        $user = User::create([
            'email' => 'john@example.com',
            'ssn' => '123456789',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->email)->not()->toBe('john@example.com');
        expect($retrieved->ssn)->not()->toBe('123456789');
    });

    test('applies custom mask character globally', function () {
        config(['attribute-mask.mask_char' => '•']);

        $user = User::create([
            'email' => 'john@example.com',
            'ssn' => '123456789',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->email)->toContain('•');
        expect($retrieved->ssn)->toContain('•');
    });

    test('all attributes can be masked', function () {
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '+1234567890',
            'ssn' => '123456789',
            'api_key' => 'secret_key_12345',
        ]);

        $retrieved = User::find($user->id);

        // Only maskable attributes should be masked
        expect($retrieved->name)->toBe('John Doe');
        expect($retrieved->email)->not()->toBe('john@example.com');
        expect($retrieved->phone)->not()->toBe('+1234567890');
        expect($retrieved->ssn)->not()->toBe('123456789');
        expect($retrieved->api_key)->not()->toBe('secret_key_12345');
    });
});
