<?php

use Illuminate\Support\Facades\Schema;
use Irabbi360\LaravelAttributeMask\Tests\Models\User;
use Irabbi360\LaravelAttributeMask\Tests\TestCase;

describe('Phone Masking', function () {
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

    test('detects and masks phone numbers', function () {
        $user = User::create([
            'phone' => '+1234567890',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->phone)->toBe('+123*****90');
    });

    test('masks phone with dashes', function () {
        $user = User::create([
            'phone' => '123-456-7890',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->phone)->toContain('-');
        expect($retrieved->phone)->toBe('123-***-**90');
    });

    test('masks phone with parentheses', function () {
        $user = User::create([
            'phone' => '(123) 456-7890',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->phone)->toContain('(');
        expect($retrieved->phone)->toContain(')');
    });

    test('respects custom phone start and end config', function () {
        config(['attribute-mask.phone_masking.show_start' => 2]);
        config(['attribute-mask.phone_masking.show_end' => 3]);

        $user = User::create([
            'phone' => '1234567890',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->phone)->toBe('12*****890');
    });

    test('uses custom mask character for phones', function () {
        config(['attribute-mask.mask_char' => '#']);

        $user = User::create([
            'phone' => '1234567890',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->phone)->toBe('123#####90');
    });

    test('auto-detects phone_number column', function () {
        $user = User::create([
            'phone_number' => '+1234567890',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->phone_number)->not()->toBe('+1234567890');
        expect($retrieved->phone_number)->toMatch('/\*{2,}/');
    });

    test('auto-detects mobile column', function () {
        $user = User::create([
            'mobile' => '9876543210',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->mobile)->not()->toBe('9876543210');
    });

    test('auto-detects mobile_number column', function () {
        $user = User::create([
            'mobile_number' => '5551234567',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->mobile_number)->not()->toBe('5551234567');
    });

    test('auto-detects telephone column', function () {
        $user = User::create([
            'telephone' => '(555) 987-6543',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->telephone)->toContain('(');
    });

    test('auto-detects cell column', function () {
        $user = User::create([
            'cell' => '+1-555-123-4567',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->cell)->not()->toBe('+1-555-123-4567');
    });

    test('auto-detects cell_phone column', function () {
        $user = User::create([
            'cell_phone' => '555.123.4567',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->cell_phone)->not()->toBe('555.123.4567');
    });
});
