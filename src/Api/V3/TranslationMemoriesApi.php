<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V3;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{ErrorResponse, TranslationMemory};
use \DeepLSDK\DTOs\V3\TranslationMemories\Get\Response200 as GetResponse200;
use \DeepLSDK\Headers\V3\TranslationMemories\ByTranslationMemoryId\Delete\Response204;
use \DeepLSDK\Headers\V3\TranslationMemories\ByTranslationMemoryId\Get\Response200 as ByTranslationMemoryIdGetResponse200;
use \DeepLSDK\Headers\V3\TranslationMemories\Get\Response200;
use \DeepLSDK\Query\V3\TranslationMemories\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TranslationMemoriesApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function get(
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetResponse200 {
        /** @var GetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/translation_memories',
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => GetResponse200::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response204::fromResponse() HTTP 204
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
     * @see ByTranslationMemoryIdGetResponse200::fromResponse() HTTP 200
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
