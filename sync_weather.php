<?php
/**
 * Script de synchronisation des données météorologiques
 * À exécuter régulièrement (toutes les 10 minutes)
 * 
 * Utilisation:
 * php sync_weather.php
 * 
 * Ou via cron:
 * */10 * * * * cd /path/to/app && php sync_weather.php
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Désactiver le timeout pour les scripts longs
set_time_limit(0);

echo "[" . date('Y-m-d H:i:s') . "] Démarrage de la synchronisation météo...\n";

try {
    $cities = get_all_cities($pdo);
    
    if (empty($cities)) {
        echo "Aucune ville trouvée.\n";
        exit(1);
    }

    $success_count = 0;
    $error_count = 0;

    foreach ($cities as $city) {
        echo "Synchronisation de {$city['name']}...";
        
        try {
            $weather = fetch_weather_data($city);
            
            if ($weather) {
                save_weather_cache(
                    $pdo,
                    $city['id'],
                    [
                        'temp' => $weather['temp'],
                        'feels_like' => $weather['feels_like'],
                        'humidity' => $weather['humidity'],
                        'wind_speed' => $weather['wind_speed'],
                        'wind_deg' => $weather['wind_deg'],
                        'pressure' => $weather['pressure'],
                        'uvi' => $weather['uvi'],
                        'visibility' => $weather['visibility'],
                        'weather_main' => $weather['weather_main'],
                        'weather_description' => $weather['weather_description'],
                    ],
                    $weather['forecast']
                );
                
                log_api_call($pdo, $city['id'], 'openweathermap', 'success');
                echo " ✓\n";
                $success_count++;
            } else {
                echo " ✗ (données non disponibles)\n";
                $error_count++;
            }
        } catch (Exception $e) {
            echo " ✗ ({$e->getMessage()})\n";
            log_api_call($pdo, $city['id'], 'openweathermap', 'failed', $e->getMessage());
            $error_count++;
        }
        
        // Pause entre les requêtes pour éviter le rate limiting
        sleep(1);
    }

    echo "\n[" . date('Y-m-d H:i:s') . "] Synchronisation terminée.\n";
    echo "Succès: $success_count, Erreurs: $error_count\n";

} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
    exit(1);
}

/**
 * Récupère les données météorologiques pour une ville
 */
function fetch_weather_data($city) {
    if (!OPENWEATHER_API_KEY) {
        return get_mock_weather_data($city);
    }

    $url = "https://api.openweathermap.org/data/3.0/onecall?" .
           "lat=" . $city['latitude'] .
           "&lon=" . $city['longitude'] .
           "&appid=" . OPENWEATHER_API_KEY .
           "&units=metric&lang=fr";

    $context = stream_context_create([
        'http' => [
            'timeout' => 10
        ]
    ]);

    $response = @file_get_contents($url, false, $context);
    if (!$response) {
        return null;
    }

    $data = json_decode($response, true);
    if (!isset($data['current'])) {
        return null;
    }

    $current = $data['current'];
    $forecast = $data['daily'] ?? [];

    return [
        'temp' => $current['temp'] ?? null,
        'feels_like' => $current['feels_like'] ?? null,
        'humidity' => $current['humidity'] ?? null,
        'wind_speed' => $current['wind_speed'] ?? null,
        'wind_deg' => $current['wind_deg'] ?? null,
        'pressure' => $current['pressure'] ?? null,
        'uvi' => $current['uvi'] ?? null,
        'visibility' => $current['visibility'] ?? null,
        'weather_main' => $current['weather'][0]['main'] ?? null,
        'weather_description' => $current['weather'][0]['description'] ?? null,
        'forecast' => $forecast
    ];
}

/**
 * Retourne des données mock
 */
function get_mock_weather_data($city) {
    $temps = [
        'Kinshasa' => 28,
        'Lubumbashi' => 22,
        'Goma' => 18,
        'Kisangani' => 26,
        'Bukavu' => 20,
        'Mbuji-Mayi' => 24,
    ];

    $temp = $temps[$city['name']] ?? 24;
    $conditions = ['Sunny', 'Cloudy', 'Rainy'];
    $condition = $conditions[array_rand($conditions)];

    $forecast = [];
    for ($i = 0; $i < 8; $i++) {
        $forecast[] = [
            'dt' => time() + ($i * 86400),
            'temp' => [
                'day' => $temp + rand(-5, 5),
                'min' => $temp - 5,
                'max' => $temp + 5
            ],
            'humidity' => rand(40, 80),
            'wind_speed' => rand(5, 20),
            'weather' => [['main' => $condition, 'description' => strtolower($condition)]]
        ];
    }

    return [
        'temp' => $temp,
        'feels_like' => $temp - 2,
        'humidity' => rand(50, 70),
        'wind_speed' => rand(5, 15),
        'wind_deg' => rand(0, 360),
        'pressure' => 1013,
        'uvi' => rand(3, 10),
        'visibility' => 10000,
        'weather_main' => $condition,
        'weather_description' => strtolower($condition),
        'forecast' => $forecast
    ];
}
