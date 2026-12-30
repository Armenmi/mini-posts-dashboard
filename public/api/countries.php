<?php

require_once __DIR__ . '/../../src/Country.php';
require_once __DIR__ . '/../../src/CountryClient.php';

use App\Country;
use App\CountryClient;

header('Content-Type: application/json; charset=utf-8');

$name = trim($_GET['name'] ?? '');

if ($name === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Country name is required.']);
    exit;
}

try {
    $client = new CountryClient();
    $raw = $client->search($name);
    $country = Country::summarize($raw);

    echo json_encode($country, JSON_UNESCAPED_UNICODE);

} catch (InvalidArgumentException $e) {
    http_response_code(404);
    echo json_encode(['error' => $e->getMessage()]);

} catch (Throwable $e) {
    http_response_code(502);
    echo json_encode(['error' => 'Could not retrieve country data.']);
}