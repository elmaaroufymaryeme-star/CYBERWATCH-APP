<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class NewsController extends Controller
{
    public function index()
    {
        $feeds = [
            'The Hacker News' => 'https://thehackernews.com/feeds/posts/default',
            'Krebs on Security' => 'https://krebsonsecurity.com/feed/',
            'BleepingComputer' => 'https://www.bleepingcomputer.com/feed/',
            'CISA Alerts' => 'https://us-cert.cisa.gov/sites/default/files/feeds/feeds/news.xml',
        ];

        $allArticles = [];

        foreach ($feeds as $source => $url) {
            try {
                $response = Http::timeout(10)->get($url);
                if ($response->successful()) {
                    $xml = simplexml_load_string($response->body());
                    if ($xml && isset($xml->channel->item)) {
                        $items = $xml->channel->item;
                        foreach ($items as $item) {
                            $allArticles[] = [
                                'source' => $source,
                                'title' => (string) $item->title,
                                'link' => (string) $item->link,
                                'description' => (string) $item->description,
                                'pubDate' => strtotime((string) $item->pubDate),
                                'pubDateFormatted' => date('d/m/Y H:i', strtotime((string) $item->pubDate)),
                            ];
                        }
                    }
                }
            } catch (\Exception $e) {
                // Ignorer une source si elle est inaccessible
                continue;
            }
        }

        // Trier par date (du plus récent au plus ancien)
        usort($allArticles, function ($a, $b) {
            return $b['pubDate'] - $a['pubDate'];
        });

        // Garder les 30 articles les plus récents
        $articles = array_slice($allArticles, 0, 30);

        return view('news', compact('articles'));
    }
}