<?php

$apiKey = '4ae2fc4421fba4275e97877c89918339';
$city = $_GET['city'] ?? 'Nice'; //parametres par defaut si pas de city dans url

require '../vendor/autoload.php';
use GuzzleHttp\Client;
$client = new Client();

$url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric&lang=fr";
try {
    $response = $client->request('GET', 'https://api.openweathermap.org/data/2.5/weather', [ 
        'query' => [
            'q' => 'Nice', // Ville
            'appid' => 'aa08f06fab3f4c4ead05d17a4505a6db', // Clé API 'aa08f06fab3f4c4ead05d17a4505a6db'
            'units' => 'metric', // Unités en Celcius
            'lang' => 'fr' // Langue en français 🇫🇷🥸🥐🥖 CLAIR OBSCUR EXPEDITION 33
        ]
    ]);
        $data = json_decode($response->getBody(), true);
        $envoie =file_get_contents($url);
        echo $envoie;

} catch(Exception $e) {
    echo "Erreur : " . $e->getMessage();

}
?>