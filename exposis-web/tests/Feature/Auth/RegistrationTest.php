<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertOk()
        ->assertSee('Faisons connaissance.')
        ->assertSee('name="organization_name"', escape: false)
        ->assertSee('action="/register"', escape: false)
        ->assertSee('href="/login"', escape: false);
});

use App\Models\Role;
use App\Models\User;
use App\Notifications\EmailVerificationOtp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

test('new users can register', function () {
    Notification::fake();

    $response = $this->post('/register', [
        'name' => 'Test User',
        'organization_name' => 'Test Organization',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertGuest();
    $response->assertRedirect(route('verification.otp', ['email' => 'test@example.com'], absolute: false));

    $visitorRole = Role::where('slug', 'visitor')->firstOrFail();
    $user = User::where('email', 'test@example.com')->firstOrFail();

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'role' => 'visitor',
        'role_id' => $visitorRole->id,
    ]);
    expect($user->email_verified_at)->toBeNull();
    Notification::assertSentTo($user, EmailVerificationOtp::class, function (EmailVerificationOtp $notification) use ($user): bool {
        return preg_match('/^\d{6}$/', $notification->code) === 1
            && Hash::check($notification->code, $user->email_verification_code);
    });
});
