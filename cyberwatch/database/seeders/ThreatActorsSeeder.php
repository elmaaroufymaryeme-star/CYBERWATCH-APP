<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ThreatActor;

class ThreatActorsSeeder extends Seeder
{
    public function run()
    {
        $actors = [
            ['name' => 'APT28 (Fancy Bear)', 'country' => 'Russie', 'description' => 'Espionnage politique, olympiques 2018.', 'malware_used' => ['Sofacy', 'Zebrocy'], 'techniques' => ['T1566', 'T1071'], 'targets' => ['Gouvernements', 'Think tanks'], 'status' => 'active'],
            ['name' => 'APT29 (Cozy Bear)', 'country' => 'Russie', 'description' => 'Attaque SolarWinds.', 'malware_used' => ['WellMess', 'WellMail'], 'techniques' => ['T1190', 'T1133'], 'targets' => ['Informatique', 'Diplomatie'], 'status' => 'active'],
            ['name' => 'Lazarus Group', 'country' => 'Corée du Nord', 'description' => 'Vol de fonds, ransomware.', 'malware_used' => ['Herpferd', 'AppleJews'], 'techniques' => ['T1486', 'T1588'], 'targets' => ['Banques', 'Cryptomonnaies'], 'status' => 'active'],
            ['name' => 'LockBit', 'country' => 'Russie', 'description' => 'Ransomware‑as‑a‑service.', 'malware_used' => ['LockBit 3.0'], 'techniques' => ['T1486', 'T1490'], 'targets' => ['Entreprises', 'Hôpitaux'], 'status' => 'active'],
            ['name' => 'Conti', 'country' => 'Russie', 'description' => 'Groupe de ransomware (disparu en 2022).', 'malware_used' => ['Conti Ransomware'], 'techniques' => ['T1566', 'T1059'], 'targets' => ['Secteur public', 'Industrie'], 'status' => 'inactive'],
            ['name' => 'TA505', 'country' => 'Russie', 'description' => 'Campagnes de spam et Dridex.', 'malware_used' => ['Dridex', 'Locky'], 'techniques' => ['T1190', 'T1566'], 'targets' => ['Banques', 'Finance'], 'status' => 'active'],
            ['name' => 'Sandworm', 'country' => 'Russie', 'description' => 'Attaques contre les infrastructures critiques.', 'malware_used' => ['BlackEnergy', 'Industroyer'], 'techniques' => ['T848', 'T883'], 'targets' => ['Énergie', 'Télécoms'], 'status' => 'active'],
        ];
        foreach ($actors as $actor) {
            ThreatActor::updateOrCreate(['name' => $actor['name']], $actor);
        }
    }
}