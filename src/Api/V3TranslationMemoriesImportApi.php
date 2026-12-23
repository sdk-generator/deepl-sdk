<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{CreateTranslationMemoryImportBody, CreateTranslationMemoryImportResponse202, ErrorResponse};
use \DeepLSDK\Headers\CreateTranslationMemoryImportResponse202Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3TranslationMemoriesImportApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see CreateTranslationMemoryImportResponse202Headers::fromResponse() HTTP 202
     */
    public static function post(
        CreateTranslationMemoryImportBody $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CreateTranslationMemoryImportResponse202 {
        /** @var CreateTranslationMemoryImportResponse202 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/translation_memories/import',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [202 => CreateTranslationMemoryImportResponse202::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
