<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UsefulSite;

class UsefulSitesSeeder extends Seeder
{
    public function run()
    {
        $sites = [
            ['name' => 'VirusTotal', 'url' => 'https://www.virustotal.com', 'description' => 'Analyse de fichiers et URLs par 70+ antivirus.', 'category' => 'Analyse de malwares'],
            ['name' => 'Shodan', 'url' => 'https://www.shodan.io', 'description' => 'Moteur de recherche pour appareils connectés.', 'category' => 'OSINT'],
            ['name' => 'Censys', 'url' => 'https://search.censys.io', 'description' => 'Scanner de surface d’attaque.', 'category' => 'OSINT'],
            ['name' => 'AbuseIPDB', 'url' => 'https://www.abuseipdb.com', 'description' => 'Base de données d’IPs malveillantes.', 'category' => 'Threat Intel'],
            ['name' => 'GreyNoise', 'url' => 'https://greynoise.io', 'description' => 'Filtre le bruit des scanners internet.', 'category' => 'Threat Intel'],
            ['name' => 'MITRE ATT&CK', 'url' => 'https://attack.mitre.org', 'description' => 'Base des techniques d’attaques.', 'category' => 'Frameworks'],
            ['name' => 'OWASP Top 10', 'url' => 'https://owasp.org/www-project-top-ten/', 'description' => 'Risques majeurs des applications web.', 'category' => 'Sécurité web'],
            ['name' => 'Have I Been Pwned', 'url' => 'https://haveibeenpwned.com', 'description' => 'Vérifier si un email a été compromis.', 'category' => 'OSINT'],
            ['name' => 'URLScan.io', 'url' => 'https://urlscan.io', 'description' => 'Analyse de sites web suspects.', 'category' => 'Analyse de malwares'],
            ['name' => 'ANY.RUN', 'url' => 'https://any.run', 'description' => 'Sandbox interactif pour malwares.', 'category' => 'Analyse de malwares'],
        ];
        foreach ($sites as $site) {
            UsefulSite::updateOrCreate(['name' => $site['name']], $site);
        }
    }
}