<?php

namespace ClimaApp;

use GuzzleHttp\Client;


class ClimaService {
  private string $apiKey;
  private string $apiEndpoint = 'https://api.openweathermap.org/data/2.5/weather';
  private Client $client;

   public function __construct(string $key) {
        $this->client = new Client();
        $this->apiKey = $key;
    }

    public function getClima(string $cidade): array {
      
      $response = $this->client->get($this->apiEndpoint, [
        'query' => [
          'q' => $cidade,
          'appid' => $this->apiKey,
          'lang' => 'pt_br'
        ]
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        return [
          'cidade' => $data['name'],
          'temperatura' => $data['main']['temp'],
          'descricao' => $data['weather'][0]['description'],
          'humidade' => $data['main']['humidity'],
        ];
    }

}