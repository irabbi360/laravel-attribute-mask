<?php

use Illuminate\Support\Facades\Schema;
use Irabbi360\LaravelAttributeMask\Tests\Models\Product;
use Irabbi360\LaravelAttributeMask\Tests\Models\User;
use Irabbi360\LaravelAttributeMask\Tests\TestCase;

describe('Maskable Definition Methods', function () {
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

        Schema::create('products', function ($table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('sku')->nullable();
            $table->string('price')->nullable();
        });
    });

    test('maskables method works', function () {
        $user = User::create([
            'email' => 'john@example.com',
            'ssn' => '123456789',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->email)->not()->toBe('john@example.com');
        expect($retrieved->ssn)->not()->toBe('123456789');
    });

    test('maskable property works', function () {
        $product = Product::create([
            'name' => 'Laptop',
            'sku' => 'SKU12345678',
            'price' => '999.99',
        ]);

        $retrieved = Product::find($product->id);

        // Non-maskable attribute
        expect($retrieved->name)->toBe('Laptop');

        // Maskable attributes
        expect($retrieved->sku)->not()->toBe('SKU12345678');
        expect($retrieved->price)->not()->toBe('999.99');
    });

    test('maskables method takes precedence over property', function () {
        // Create a user which uses maskables() method
        $user = User::create([
            'email' => 'test@example.com',
            'phone' => '1234567890',
        ]);

        $retrieved = User::find($user->id);

        // Both should be masked via maskables() method
        expect($retrieved->email)->not()->toBe('test@example.com');
        expect($retrieved->phone)->not()->toBe('1234567890');
    });
});
