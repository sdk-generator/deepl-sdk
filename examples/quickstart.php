<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use \DeepLSDK\Api\V2\UsageApi;
use \SDKClient\Authentication\{ApiKey, Security};
use \SDKRuntime\Connector;

$key = getenv('DEEPL_AUTH_KEY') ?: throw new RuntimeException('Set DEEPL_AUTH_KEY.');
$connector = new Connector(
    UsageApi::SERVERS[0]['url'],
    http_errors: true,
    security: new Security(['auth_header' => ApiKey::header('Authorization', 'DeepL-Auth-Key ' . $key)]),
);

$usage = UsageApi::get(connector: $connector);
echo $usage->character_count, " characters used\n";
