<?php

header("Content-Type: application/json; charset=UTF-8");

$feeds = [
    "ANSA Politica" => "https://www.ansa.it/sito/notizie/politica/politica_rss.xml",
    "Gazzetta Ufficiale" => "https://www.gazzettaufficiale.it/rss/SG"
];

$news = [];

foreach ($feeds as $source => $url) {

    $rss = @simplexml_load_file($url);

    if ($rss === false) {
        echo json_encode([
            "status" => "error",
            "message" => "Servizio momentaneamente non disponibile"
        ]);
        exit;
    }

    foreach ($rss->channel->item as $item) {

        $news[] = [
            "source" => $source,
            "title" => (string) $item->title,
            "link" => (string) $item->link,
            "date" => (string) $item->pubDate,
            "description" => strip_tags((string) $item->description)
        ];
    }
}

echo json_encode([
    "status" => "ok",
    "count" => count($news),
    "data" => $news
], JSON_PRETTY_PRINT);