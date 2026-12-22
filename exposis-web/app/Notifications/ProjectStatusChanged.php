<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectStatusChanged extends Notification
{
    public function __construct(public Project $project) {}

    public function via($n): array
    {
        return ['mail'];
    }

    public function toMail($n): MailMessage
    {
        $mail = (new MailMessage)
            ->subject(__('Votre projet :reference : :status', [
                'reference' => $this->project->reference,
                'status' => $this->project->statusLabel(),
            ]))
            ->line(__('Le statut de votre projet « :title » est maintenant : :status.', [
                'title' => $this->project->title,
                'status' => $this->project->statusLabel(),
            ]))
            ->line(__('Conservez cette référence pour tout échange avec EXPOSIS : :reference.', ['reference' => $this->project->reference]));

        return $this->project->user
            ? $mail->action(__('Voir mon projet'), route('projects.show', $this->project))
            : $mail;
    }
}
