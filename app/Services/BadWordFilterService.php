<?php

namespace App\Services;

use GuzzleHttp\Client;

class BadWordFilterService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    public function checkContent($text)
    {
        $response = $this->client->post('https://api.badwordslist.com/v1/check', [
            'form_params' => [
                'text' => $text,
            ],
        ]);

        $data = json_decode($response->getBody(), true);
        return $data['contains_bad_word'] ?? false;
    }
}
