<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{ErrorResponse, GetTranslationMemorySegmentsResponse200};
use \DeepLSDK\Headers\GetTranslationMemorySegmentsResponse200Headers;
use \DeepLSDK\Query\GetTranslationMemorySegmentsQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3TranslationMemoriesSegmentsApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetTranslationMemorySegmentsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByTranslationMemoryId(
        string $translation_memory_id,
        ?GetTranslationMemorySegmentsQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetTranslationMemorySegmentsResponse200 {
        /** @var GetTranslationMemorySegmentsResponse200 $result */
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
            responses: [200 => GetTranslationMemorySegmentsResponse200::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
