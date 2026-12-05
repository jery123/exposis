<?php

use App\Models\User;
use App\Notifications\EmailVerificationOtp;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

test('verification code screen can be rendered', function () {
    $response = $this->get(route('verification.otp', ['email' => 'test@example.com'], absolute: false));

    $response->assertOk()
        ->assertSee('Vérifiez votre adresse e-mail.')
        ->assertSee('test@example.com')
        ->assertSee('name="code"', escape: false);
});

test('unverified users are told to validate their account before logging in', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertGuest();
    $response->assertRedirect('/login')
        ->assertSessionHasErrors([
            'email' => 'Votre compte n’a pas encore été validé. Veuillez valider votre adresse e-mail avant de vous connecter.',
        ])
        ->assertSessionHas('unverified_email', $user->email);

    $this->get('/login')
        ->assertSee('Votre compte n’est pas encore validé.')
        ->assertSee('Valider mon compte avec un code')
        ->assertSee(route('verification.otp', ['email' => $user->email], absolute: false), escape: false);
});

test('an incorrect password does not reveal that an account is unverified', function () {
    $user = User::factory()->unverified()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors([
        'email' => trans('auth.failed'),
    ]);

    $this->assertGuest();
    expect(session('unverified_email'))->toBeNull();
});

test('unverified users are redirected to verification before using protected pages', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertRedirect(route('verification.notice', absolute: false));
});

test('a valid code verifies the email and clears the stored code', function () {
    $user = User::factory()->unverified()->create();
    $user->forceFill([
        'email_verification_code' => Hash::make('123456'),
        'email_verification_expires_at' => now()->addMinutes(10),
    ])->save();
    Event::fake([Verified::class]);

    $response = $this->post(route('verification.otp.store', absolute: false), [
        'email' => $user->email,
        'code' => '123456',
    ]);

    $response->assertRedirect(route('login', absolute: false))
        ->assertSessionHas('status', 'Votre adresse e-mail a été validée. Vous pouvez maintenant vous connecter.');
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
    expect($user->fresh()->email_verification_code)->toBeNull();
    expect($user->fresh()->email_verification_expires_at)->toBeNull();
    Event::assertDispatched(Verified::class);
});

test('an incorrect code does not verify the email', function () {
    $user = User::factory()->unverified()->create();
    $user->forceFill([
        'email_verification_code' => Hash::make('123456'),
        'email_verification_expires_at' => now()->addMinutes(10),
    ])->save();

    $this->post(route('verification.otp.store', absolute: false), [
        'email' => $user->email,
        'code' => '654321',
    ])->assertSessionHasErrors([
        'code' => 'Le code est invalide ou a expiré. Demandez un nouveau code puis réessayez.',
    ]);

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('an expired code is rejected', function () {
    $user = User::factory()->unverified()->create();
    $user->forceFill([
        'email_verification_code' => Hash::make('123456'),
        'email_verification_expires_at' => now()->subMinute(),
    ])->save();

    $this->post(route('verification.otp.store', absolute: false), [
        'email' => $user->email,
        'code' => '123456',
    ])->assertSessionHasErrors('code');

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});

test('verification codes must contain six digits', function () {
    $response = $this->post(route('verification.otp.store', absolute: false), [
        'email' => 'test@example.com',
        'code' => '12345',
    ]);

    $response->assertSessionHasErrors([
        'code' => 'Le code doit contenir exactement 6 chiffres.',
    ]);
});

test('a new code is sent for an unverified email', function () {
    Notification::fake();
    $user = User::factory()->unverified()->create();

    $this->post(route('verification.otp.resend', absolute: false), [
        'email' => $user->email,
    ])->assertSessionHas(
        'status',
        'Si cette adresse correspond à un compte non validé, un nouveau code vient d’être envoyé.'
    );

    Notification::assertSentTo($user, EmailVerificationOtp::class, function (EmailVerificationOtp $notification) use ($user): bool {
        return preg_match('/^\d{6}$/', $notification->code) === 1
            && Hash::check($notification->code, $user->fresh()->email_verification_code);
    });
});

test('resending a code does not disclose whether an email belongs to an account', function () {
    Notification::fake();

    $this->post(route('verification.otp.resend', absolute: false), [
        'email' => 'unknown@example.com',
    ])->assertSessionHas(
        'status',
        'Si cette adresse correspond à un compte non validé, un nouveau code vient d’être envoyé.'
    );

    Notification::assertNothingSent();
});
