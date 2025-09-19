<?php

require_once __DIR__ . '/vendor/autoload.php';

use ClimaApp\ClimaService;

use Dotenv\Dotenv;

if ($argc < 2) {
    echo "Use: php clima.php <cidade>\n";
    echo "Exemplo: php clima.php Alvorada\n";
    exit(1);
}


$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$apiKey = $_ENV['API_KEY'];

$climaService = new ClimaService($apiKey);
$cidade = $argv[1];

echo "Conferindo o clima de $cidade...";
$clima = $climaService->getClima($cidade);

echo "\n";
echo "Cidade: " . $clima['cidade'] . "\n";
echo "Temperatura: " . $clima['temperatura'] . "ºC\n";
echo "Descrição: " . $clima['descricao'] . "\n";
echo "Humidade: " . $clima['humidade'] . "%\n";


