<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WbApiService
{
    // Адрес тестового сервера и токен для доступа к апишке, предоставленные в тз
    protected string $baseUrl = 'http://109.73.206.144:6969/api';
    protected string $token = 'E6kUTYrYwZq2tN4QEtyzsbEBk3ie';

    public function fetchPage(string $endpoint, array $params = [], int $page = 1): array
    {
        $requestParams = array_merge([
            'key' => $this->token,
            'page' => $page,
            'limit' => 500,
        ], $params);

        $response = Http::get("{$this->baseUrl}/{$endpoint}", $requestParams);

        if ($response->failed()) {
            return [];
        }

        return $response->json();
    }
}