<?php

namespace App;

class Country
{
    public static function summarize(array $raw): array
    {
        $country = $raw[0] ?? null;

        if (
            !is_array($country) ||
            !isset($country['names']['common'])
        ) {
            throw new \InvalidArgumentException('Invalid country data.');
        }

        return [
            'name' => $country['names']['common'],
            'capital' => $country['capitals'][0]['name'] ?? 'Unknown',
            'population' => (int) ($country['population'] ?? 0),
            'flag' => $country['flag']['emoji'] ?? '',
            'region' => $country['region'] ?? 'Unknown'
        ];
    }
}