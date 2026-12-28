<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V3\TranslationMemories\ByTranslationMemoryId;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\ErrorResponse;
use \DeepLSDK\DTOs\V3\TranslationMemories\ByTranslationMemoryId\Segments\Get\Response200 as GetResponse200;
use \DeepLSDK\Headers\V3\TranslationMemories\ByTranslationMemoryId\Segments\Get\Response200;
use \DeepLSDK\Query\V3\TranslationMemories\ByTranslationMemoryId\Segments\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class SegmentsApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getByTranslationMemoryId(
        string $translation_memory_id,
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetResponse200 {
        /** @var GetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/translation_memories/{translation_memory_id}/segments',
            path: new UriParams(['translation_memory_id' => $translation_memory_id]),
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => GetResponse200::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
