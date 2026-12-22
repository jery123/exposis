<?php

namespace App\Models;

use App\Notifications\EmailVerificationOtp;
use Database\Factories\UserFactory;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

#[Fillable(['name', 'email', 'password', 'organization_name', 'phone', 'role', 'role_id'])]
#[Hidden(['password', 'remember_token', 'email_verification_code', 'email_verification_expires_at'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, MustVerifyEmailTrait, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email_verification_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sendEmailVerificationNotification(): void
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $this->forceFill([
            'email_verification_code' => Hash::make($code),
            'email_verification_expires_at' => now()->addMinutes(10),
        ])->save();

        $this->notify(new EmailVerificationOtp($code));
    }

    public function hasValidEmailVerificationCode(string $code): bool
    {
        return $this->email_verification_code !== null
            && $this->email_verification_expires_at?->isFuture()
            && Hash::check($code, $this->email_verification_code);
    }

    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
            'email_verification_code' => null,
            'email_verification_expires_at' => null,
        ])->save();
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function publicProjects(): HasMany
    {
        return $this->hasMany(PublicProject::class);
    }

    public function accessRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function hasPermissionTo(string $permission): bool
    {
        $role = $this->accessRole;

        if ($role) {
            return $role->permissions->contains('slug', $permission);
        }

        return $this->role === 'admin' && $permission === 'admin.access';
    }

    public function roleLabel(): string
    {
        return $this->accessRole?->name ?? __(match ($this->role) {
            'admin' => 'Administrateur',
            'visitor' => 'Visiteur',
            default => 'Membre',
        });
    }
}
