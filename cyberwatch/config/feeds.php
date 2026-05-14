<?php

return [
    'cache_disabled' => false,
    'feeds' => [
        'main' => [
            'url' => 'https://thehackernews.com/feeds/posts/default',
            'cache' => true,
            'cache_time' => 3600,
            'cache_key' => 'feed_main',
        ],
    ],
];