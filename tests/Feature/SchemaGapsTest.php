<?php

use App\Models\RejectionReason;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('profile update ignores fields app_user_table has no column for', function () {
    $user = $this->member();

    $this->actingAs($user)
        ->patch('/settings/profile', ['email' => 'new@example.com', 'username' => 'someone', 'name' => 'Some One'])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect($user->refresh()->email)->toBe('new@example.com');
});

test('there are no email verification routes', function () {
    foreach (['verification.notice', 'verification.verify', 'verification.send'] as $name) {
        expect(Route::has($name))->toBeFalse();
    }
});

test('seeding twice leaves one of each rejection reason', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(RejectionReason::count())->toBe(6);
});
