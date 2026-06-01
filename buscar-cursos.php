#!/usr/bin/env php
<?php
// realizando uma requisição http, buscando um doc html
// e passando para um string os elementos desejados

require 'vendor/autoload.php';

use GuzzleHttp\Client;
use PHP\BuscadorDeCursos\Buscador;
use Symfony\Component\DomCrawler\Crawler;

// cliente http
$client = new Client(['base_uri' => 'https://www.alura.com.br/']);
$crawler = new Crawler();

$buscador = new Buscador($client, $crawler);
$cursos = $buscador->buscar('/cursos-online-programacao/php');

foreach ($cursos as $curso) {
    echo $curso . PHP_EOL;
}