<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{ErrorResponse, ListTranslationMemoriesResponse200, TranslationMemory};
use \DeepLSDK\Headers\{
    DeleteTranslationMemoryResponse204Headers, GetTranslationMemoryResponse200Headers,
    ListTranslationMemoriesResponse200Headers
};
use \DeepLSDK\Query\ListTranslationMemoriesQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3TranslationMemoriesApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see ListTranslationMemoriesResponse200Headers::fromResponse() HTTP 200
     */
    public static function get(
        ?ListTranslationMemoriesQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListTranslationMemoriesResponse200 {
        /** @var ListTranslationMemoriesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/translation_memories',
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => ListTranslationMemoriesResponse200::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see DeleteTranslationMemoryResponse204Headers::fromResponse() HTTP 204
     */
    public static function deleteByTranslationMemoryId(
        string $translation_memory_id,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/translation_memories/{translation_memory_id}',
            path: new UriParams(['translation_memory_id' => $translation_memory_id]),
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [204 => null, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetTranslationMemoryResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByTranslationMemoryId(
        string $translation_memory_id,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TranslationMemory {
        /** @var TranslationMemory $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/translation_memories/{translation_memory_id}',
            path: new UriParams(['translation_memory_id' => $translation_memory_id]),
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => TranslationMemory::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
