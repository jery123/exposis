<?php

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectSubmitted extends Notification
{
    public function __construct(public Project $project) {}

    public function via($n): array
    {
        return ['mail'];
    }

    public function toMail($n): MailMessage
    {
        $p = $this->project->loadMissing('user');
        $email = $p->user?->email ?? $p->submitter_email;
        $name = $p->user?->organization_name ?: $p->user?->name ?: $p->submitter_organization ?: $p->submitter_name;

        return (new MailMessage)
            ->subject(__('[EXPOSIS] Nouveau projet :reference : :title', ['reference' => $p->reference, 'title' => $p->title]))
            ->replyTo($email, $name)
            ->line(__('Contact : :name (:email)', ['name' => $name, 'email' => $email]))
            ->line(__('Type : :type', ['type' => $p->typeLabel()]).($p->confidential ? ' '.__('(confidentiel)') : ''))
            ->action(__('Examiner le projet'), route('admin.projects.show', $p));
    }
}
