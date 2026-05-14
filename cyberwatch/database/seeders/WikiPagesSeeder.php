<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WikiPage;

class WikiPagesSeeder extends Seeder
{
    public function run()
    {
        $pages = [
            ['title' => 'Attaque DDoS – Comprendre et se protéger', 'slug' => 'ddos', 'content' => 'Une attaque DDoS (Distributed Denial of Service) vise à saturer une cible de requêtes pour la rendre indisponible. Les types courants : volumétrique, couche application, protocole.', 'category' => 'Attaques', 'tags' => ['ddos', 'attaque']],
            ['title' => 'Ransomware : fonctionnement et prévention', 'slug' => 'ransomware', 'content' => 'Les ransomwares chiffrent les données et demandent une rançon. Exemples : WannaCry, LockBit. Prévention : backups hors ligne, MFA, audits.', 'category' => 'Malwares', 'tags' => ['ransomware', 'cryptolocker']],
            ['title' => 'MITRE ATT&CK framework', 'slug' => 'mitre', 'content' => 'Base de connaissances des tactiques et techniques utilisées par les adversaires. Utile pour la modélisation des menaces.', 'category' => 'Frameworks', 'tags' => ['mitre', 'tactic']],
            ['title' => 'Bonnes pratiques de sécurité pour entreprises', 'slug' => 'best-practices', 'content' => 'MFA, mises à jour régulières, sauvegardes, segmentation réseau, sensibilisation des utilisateurs.', 'category' => 'Recommandations', 'tags' => ['best-practices', 'entreprise']],
            ['title' => 'Incident Response – Plan d’action', 'slug' => 'ir', 'content' => 'Processus en 6 étapes : préparation, détection, analyse, confinement, éradication, retour d’expérience.', 'category' => 'Gestion de crise', 'tags' => ['ir', 'soc']],
            ['title' => 'Introduction à l’OSINT', 'slug' => 'osint', 'content' => 'Recherche d’informations à partir de sources ouvertes. Outils : Shodan, Maltego, TheHarvester.', 'category' => 'OSINT', 'tags' => ['osint', 'recon']],
            ['title' => 'Analyse de malwares – Sandboxing', 'slug' => 'malware-analysis', 'content' => 'Utiliser des environnements isolés (Cuckoo, ANY.RUN) pour analyser des fichiers suspects sans risque.', 'category' => 'Forensic', 'tags' => ['malware', 'sandbox']],
            ['title' => 'Durcissement Linux (CIS benchmarks)', 'slug' => 'linux-hardening', 'content' => 'Désactiver les services inutiles, configurer SSH, appliquer les mises à jour, utiliser SELinux/AppArmor.', 'category' => 'Sysadmin', 'tags' => ['linux', 'hardening']],
        ];
        foreach ($pages as $page) {
            WikiPage::updateOrCreate(['slug' => $page['slug']], $page);
        }
    }
}