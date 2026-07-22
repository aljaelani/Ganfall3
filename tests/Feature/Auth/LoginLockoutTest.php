<?php

use App\Livewire\Customer\Auth\Login;
use App\Models\User;
use Livewire\Livewire;

test('a user can log in with correct credentials and failed attempts is reset to 0', function () {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
        'failed_attempts' => 2,
    ]);

    Livewire::test(Login::class)
        ->set('email', 'test@example.com')
        ->set('password', 'password123')
        ->call('login')
        ->assertRedirect('/');

    expect($user->fresh()->failed_attempts)->toBe(0);
});

test('a user failed attempt increments failed_attempts and locks after 3 attempts', function () {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
    ]);

    // 1st failed attempt
    Livewire::test(Login::class)
        ->set('email', 'test@example.com')
        ->set('password', 'wrong-password')
        ->call('login')
        ->assertHasNoErrors()
        ->assertSee('Email atau password salah!');

    expect($user->fresh()->failed_attempts)->toBe(1);
    expect($user->fresh()->is_locked)->toBe(false);

    // 2nd failed attempt
    Livewire::test(Login::class)
        ->set('email', 'test@example.com')
        ->set('password', 'wrong-password')
        ->call('login')
        ->assertHasNoErrors()
        ->assertSee('Email atau password salah!');

    expect($user->fresh()->failed_attempts)->toBe(2);
    expect($user->fresh()->is_locked)->toBe(false);

    // 3rd failed attempt
    Livewire::test(Login::class)
        ->set('email', 'test@example.com')
        ->set('password', 'wrong-password')
        ->call('login')
        ->assertHasNoErrors()
        ->assertSee('Akun anda telah di Non Aktif Ganfall Barbershop, Mohon hubungi admin.');

    expect($user->fresh()->failed_attempts)->toBe(3);
    expect($user->fresh()->is_locked)->toBe(true);
});

test('a locked user cannot login and receives error message immediately', function () {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => bcrypt('password123'),
        'is_locked' => true,
    ]);

    Livewire::test(Login::class)
        ->set('email', 'test@example.com')
        ->set('password', 'password123')
        ->call('login')
        ->assertHasNoErrors()
        ->assertSee('Akun anda telah di Non Aktif Ganfall Barbershop, Mohon hubungi admin.');
});
