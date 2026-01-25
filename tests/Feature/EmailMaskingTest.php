<?php

use Illuminate\Support\Facades\Schema;
use Irabbi360\LaravelAttributeMask\Tests\Models\User;
use Irabbi360\LaravelAttributeMask\Tests\TestCase;

describe('Email Masking', function () {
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

    test('masks email addresses with default config', function () {
        $user = User::create([
            'email' => 'john.doe@example.com',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->email)->toBe('j******e@example.com');
    });

    test('shows domain when configured', function () {
        config(['attribute-mask.email_masking.show_domain' => true]);

        $user = User::create([
            'email' => 'test@example.com',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->email)->toContain('@example.com');
    });

    test('masks domain when configured', function () {
        config(['attribute-mask.email_masking.show_domain' => false]);

        $user = User::create([
            'email' => 'john@example.com',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->email)->toBe('j**n@***********');
    });

    test('respects custom email start and end config', function () {
        config(['attribute-mask.email_masking.show_start' => 2]);
        config(['attribute-mask.email_masking.show_end' => 2]);

        $user = User::create([
            'email' => 'johndoe@example.com',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->email)->toBe('jo***oe@example.com');
    });

    test('handles single character email names', function () {
        $user = User::create([
            'email' => 'a@example.com',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->email)->toContain('@example.com');
    });

    test('uses custom mask character for emails', function () {
        config(['attribute-mask.mask_char' => '#']);

        $user = User::create([
            'email' => 'john.doe@example.com',
        ]);

        $retrieved = User::find($user->id);

        expect($retrieved->email)->toBe('j######e@example.com');
    });
});
