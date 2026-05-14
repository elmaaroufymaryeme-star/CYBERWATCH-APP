<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Vulnerability;
use Illuminate\Support\Facades\Http;

class FetchCVEs extends Command
{
    protected $signature = 'cve:fetch';
    protected $description = 'Récupère les CVE depuis NVD';

    public function handle()
    {
        $this->info('Récupération des CVE...');

        $startDate = now()->subDays(7)->format('Y-m-d\TH:i:s\Z');
        $endDate = now()->format('Y-m-d\TH:i:s\Z');

        $response = Http::withHeaders([
            'User-Agent' => 'CyberWatchBot/1.0'
        ])->get('https://services.nvd.nist.gov/rest/json/cves/2.0', [
            'resultsPerPage' => 20,
            'startIndex' => 0,
            'pubStartDate' => $startDate,
            'pubEndDate' => $endDate,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $vulnerabilities = $data['vulnerabilities'] ?? [];
            $count = 0;

            foreach ($vulnerabilities as $vuln) {
                $cve = $vuln['cve'];

                // Récupération du score CVSS (supporte v31, v30, v2)
                $cvssScore = 0;
                if (isset($cve['metrics']['cvssMetricV31'][0]['cvssData']['baseScore'])) {
                    $cvssScore = $cve['metrics']['cvssMetricV31'][0]['cvssData']['baseScore'];
                } elseif (isset($cve['metrics']['cvssMetricV30'][0]['cvssData']['baseScore'])) {
                    $cvssScore = $cve['metrics']['cvssMetricV30'][0]['cvssData']['baseScore'];
                } elseif (isset($cve['metrics']['cvssMetricV2'][0]['cvssData']['baseScore'])) {
                    $cvssScore = $cve['metrics']['cvssMetricV2'][0]['cvssData']['baseScore'];
                }

                $description = $cve['descriptions'][0]['value'] ?? 'Description non disponible';

                Vulnerability::updateOrCreate(
                    ['cve_id' => $cve['id']],
                    [
                        'cvss_score' => $cvssScore,
                        'description' => $description,
                        'affected_machine' => 'Générique',
                        'status' => 'open',
                    ]
                );
                $count++;
            }

            $this->info("$count CVEs importées.");
        } else {
            $this->error('Erreur API NVD : ' . $response->status());
            $this->error('Détail : ' . $response->body());
            // Si le corps est vide, afficher un message générique
            if (empty($response->body())) {
                $this->error('Aucune réponse détaillée. Vérifiez votre connexion ou l\'URL de l\'API.');
            }
        }
    }
}