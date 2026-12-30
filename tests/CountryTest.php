<?php

namespace Tests;

use App\Country;
use PHPUnit\Framework\TestCase;

class CountryTest extends TestCase
{
    public function test_summarize_returns_country_information(): void
    {
        $raw = [
            [
                'names' => [
                    'common' => 'Canada'
                ],
                'capitals' => [
                    ['name' => 'Ottawa']
                ],
                'population' => 41859936,
                'flag' => [
                    'emoji' => '🇨🇦'
                ],
                'region' => 'Americas'
            ]
        ];

        $this->assertSame([
            'name' => 'Canada',
            'capital' => 'Ottawa',
            'population' => 41859936,
            'flag' => '🇨🇦',
            'region' => 'Americas'
        ], Country::summarize($raw));
    }

    public function test_summarize_rejects_invalid_country_data(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Country::summarize([
            ['population' => 1000]
        ]);
    }
}