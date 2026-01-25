<?php

use Illuminate\Support\Facades\Schema;
use Irabbi360\LaravelAttributeMask\Tests\Models\User;
use Irabbi360\LaravelAttributeMask\Tests\TestCase;

describe('Text Masking', function () {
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

    test('masks text values with default config', function () {
        $user = User::create([
            'name' => 'John Doe',
            'ssn' => '123456789',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->ssn)->toBe('123***789');
    });

    test('shows configured start and end characters', function () {
        config(['attribute-mask.text_masking.show_start' => 2]);
        config(['attribute-mask.text_masking.show_end' => 2]);

        $user = User::create([
            'ssn' => '123456789',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->ssn)->toBe('12*****89');
    });

    test('masks entire text if length is less than start plus end', function () {
        $user = User::create([
            'ssn' => 'abc',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->ssn)->toBe('***');
    });

    test('does not mask empty strings', function () {
        $user = User::create([
            'ssn' => '',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->ssn)->toBe('');
    });

    test('does not mask non-maskable attributes', function () {
        $user = User::create([
            'name' => 'John Doe',
            'ssn' => '123456789',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->name)->toBe('John Doe');
        expect($retrieved->ssn)->toBe('123***789');
    });

    test('uses custom mask character', function () {
        config(['attribute-mask.mask_char' => '#']);

        $user = User::create([
            'ssn' => '123456789',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->ssn)->toBe('123###789');
    });
}
);