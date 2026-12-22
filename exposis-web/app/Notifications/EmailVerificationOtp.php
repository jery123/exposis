<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class EmailVerificationOtp extends Notification
{
    public function __construct(public string $code) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $logoUrl = asset('images/exposis-logo-orange.png');
        $safeCode = e($this->code);

        return (new MailMessage)
            ->from(config('mail.from.address'), 'EXPOSIS')
            ->subject(__('Votre code de vérification EXPOSIS :code', ['code' => $this->code]))
            ->line(new HtmlString(
                '<div style="text-align:center;margin-bottom:20px;">'
                .'<img src="'.e($logoUrl).'" alt="EXPOSIS" style="max-height:48px;width:auto;">'
                .'</div>'
            ))
            ->greeting(__('Bienvenue sur EXPOSIS'))
            ->line(__('Utilisez ou copiez le code suivant pour vérifier votre adresse e-mail :'))
            ->line(new HtmlString(
                '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:18px 0;">'
                .'<tr>'
                .'<td align="center" style="background:#f4f4f5;border:1px solid #e4e4e7;border-radius:8px;padding:16px 20px;">'
                .'<span style="font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;font-size:30px;font-weight:700;letter-spacing:6px;color:#111827;-webkit-user-select:all;-moz-user-select:all;-ms-user-select:all;user-select:all;display:inline-block;">'
                .$safeCode
                .'</span>'
                .'</td>'
                .'</tr>'
                .'</table>'
            ))
            ->line(__('Ce code expire dans 10 minutes.'));
    }
}
