<?php
use Symfony\Component\HttpFoundation\Response;
require_once dirname(__DIR__, 3) . '/vendor/autoload.php';
$response = new Response('Привет');
echo $response->getContent();
