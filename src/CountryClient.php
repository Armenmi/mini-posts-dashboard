<?php
namespace App;

class CountryClient
{
    private const URL = 'https://api.restcountries.com/countries/v5/names.common/';

    public function search(string $name): array
    {
        $url = self::URL . rawurlencode($name) . '?pretty=1';

        $context = stream_context_create([
            'http' => [
                'timeout' => 10,
                'ignore_errors' => true,
                'header' => "Authorization: Bearer rc_live_demo\r\n"
            ]
        ]);

        $body = @file_get_contents($url, false, $context);

        if ($body === false) {
            throw new \RuntimeException('API connection failed.');
        }

        $response = json_decode($body, true);

        if (
            !is_array($response) ||
            !isset($response['data']['objects']) ||
            empty($response['data']['objects'])
        ) {
            throw new \RuntimeException('Invalid API response.');
        }

        return $response['data']['objects'];
    }
}
