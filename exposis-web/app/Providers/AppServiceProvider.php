<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $resetUrl = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            $logoUrl = asset('images/exposis-logo-orange.png');
            $userName = e($notifiable->name ?? '');
            $userEmail = e($notifiable->getEmailForPasswordReset());
            $expireMinutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);

            return (new MailMessage)
                ->from(config('mail.from.address'), 'EXPOSIS')
                ->subject('Réinitialisation de votre mot de passe EXPOSIS')
                ->line(new HtmlString(
                    '<div style="text-align:center;margin-bottom:20px;">'
                    . '<img src="' . e($logoUrl) . '" alt="EXPOSIS" style="max-height:48px;width:auto;">'
                    . '</div>'
                ))
                ->greeting($userName !== '' ? "Bonjour {$userName}," : 'Bonjour,')
                ->line(new HtmlString(
                    "Nous avons reçu une demande de réinitialisation du mot de passe pour votre compte EXPOSIS associé à l'adresse <strong>{$userEmail}</strong>."
                ))
                ->action('Réinitialiser mon mot de passe', $resetUrl)
                ->line("Ce lien de sécurité est à usage unique et expirera automatiquement dans {$expireMinutes} minutes.")
                ->line(new HtmlString(
                    '<div style="background:#f9fafb;border-left:3px solid #f97316;padding:12px 14px;margin:16px 0;font-size:13px;color:#374151;">'
                    . '<strong>Vous n’êtes pas à l’origine de cette demande ?</strong><br>'
                    . 'Aucune action n’est requise : votre mot de passe actuel reste inchangé et votre compte est sécurisé.'
                    . '</div>'
                ))
                ->salutation(new HtmlString("Cordialement,<br><strong>L’équipe sécurité EXPOSIS</strong>"));
        });
    }
}