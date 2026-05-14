<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class LiveFeedsController extends Controller
{
    public function index()
    {
        $feeds = [
            'The Hacker News' => 'https://thehackernews.com/feeds/posts/default',
            'Krebs on Security' => 'https://krebsonsecurity.com/feed/',
            'BleepingComputer' => 'https://www.bleepingcomputer.com/feed/',
            'Schneier on Security' => 'https://www.schneier.com/feed/atom/',
            'CISA Alerts' => 'https://us-cert.cisa.gov/sites/default/files/feeds/feeds/news.xml',
        ];
        $allItems = [];
        foreach ($feeds as $source => $url) {
            try {
                $response = Http::timeout(5)->get($url);
                if ($response->successful()) {
                    $xml = simplexml_load_string($response->body());
                    if ($xml && isset($xml->channel->item)) {
                        $items = array_slice(iterator_to_array($xml->channel->item), 0, 6);
                        foreach ($items as $item) {
                            $allItems[] = [
                                'source' => $source,
                                'title' => (string) $item->title,
                                'link' => (string) $item->link,
                                'description' => (string) $item->description,
                                'pubDate' => date('d/m/Y H:i', strtotime((string) $item->pubDate)),
                            ];
                        }
                    }
                }
            } catch (\Exception $e) {
                continue;
            }
        }
        if (empty($allItems)) {
            $allItems = [
                ['source' => 'Démo', 'title' => 'Exemple d’article', 'link' => '#', 'description' => 'Impossible de charger les flux.', 'pubDate' => date('d/m/Y H:i')]
            ];
        }
        usort($allItems, function($a, $b) { return strtotime($b['pubDate']) - strtotime($a['pubDate']); });
        $allItems = array_slice($allItems, 0, 30);
        return view('live-feeds', compact('allItems'));
    }
}