<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V3\TranslationMemories\ByTranslationMemoryId;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{CreateTranslationMemoryExport, ErrorResponse};
use \DeepLSDK\Headers\V3\TranslationMemories\ByTranslationMemoryId\Export\Post\{Response200, Response202};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ExportApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     * @see Response202::fromResponse() HTTP 202
     */
    public static function postByTranslationMemoryId(
        string $translation_memory_id,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CreateTranslationMemoryExport {
        /** @var CreateTranslationMemoryExport $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/translation_memories/{translation_memory_id}/export',
            path: new UriParams(['translation_memory_id' => $translation_memory_id]),
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => CreateTranslationMemoryExport::class, 202 => CreateTranslationMemoryExport::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 409 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
