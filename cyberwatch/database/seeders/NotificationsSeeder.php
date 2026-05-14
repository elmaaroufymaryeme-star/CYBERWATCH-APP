<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\User;

class NotificationsSeeder extends Seeder
{
    public function run()
    {
        // Récupère le premier utilisateur existant (ou null si aucun)
        $user = User::first();

        $notifications = [
            [
                'type' => 'critical_cve',
                'title' => 'CVE-2025-1234 critique',
                'message' => 'Mettez à jour Log4j immédiatement.'
            ],
            [
                'type' => 'new_attack',
                'title' => 'Attaque DDoS détectée',
                'message' => 'Pic de trafic anormal vers le serveur web.'
            ],
            [
                'type' => 'ioc',
                'title' => 'Nouvel IOC : IP 185.130.5.253',
                'message' => 'Cette IP a été signalée dans plusieurs attaques.'
            ],
            [
                'type' => 'admin_message',
                'title' => 'Maintenance prévue',
                'message' => 'Le système sera indisponible le 15/05 à 02h00.'
            ],
            [
                'type' => 'critical_cve',
                'title' => 'CVE-2025-7890 activement exploitée',
                'message' => 'Patch disponible, appliquez d’urgence.'
            ],
        ];

        foreach ($notifications as $notif) {
            // Évite les doublons basés sur le titre et le message
            Notification::updateOrCreate(
                [
                    'title' => $notif['title'],
                    'message' => $notif['message'],
                ],
                [
                    'user_id' => $user ? $user->id : null,
                    'type'    => $notif['type'],
                    'is_read' => false,
                ]
            );
        }
    }
}