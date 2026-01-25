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

        expect($retrieved->phone)->toBe('123****890');
    });

    test('uses custom mask character for phones', function () {
        config(['attribute-mask.mask_char' => '#']);

        $user = User::create([
            'phone' => '1234567890',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->phone)->toBe('123####890');
    });
});
