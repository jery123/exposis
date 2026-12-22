<?php

namespace App\Notifications;

use App\Models\PublicProject;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CommunityProjectSubmitted extends Notification
{
    public function __construct(public PublicProject $project) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('[EXPOSIS] Projet communautaire à valider : :title', ['title' => $this->project->title]))
            ->line(__('Un membre a proposé « :title » pour publication.', ['title' => $this->project->title]))
            ->line(__('Domaine : :pole · Avancement : :status', [
                'pole' => __($this->project->pole),
                'status' => __($this->project->status),
            ]))
            ->action(__('Examiner la proposition'), route('admin.public-projects.edit', $this->project));
    }
}
