<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V3\TranslationMemories;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\ErrorResponse;
use \DeepLSDK\DTOs\V3\TranslationMemories\Import\Post;
use \DeepLSDK\DTOs\V3\TranslationMemories\Import\Post\Response202 as PostResponse202;
use \DeepLSDK\Headers\V3\TranslationMemories\Import\Post\Response202;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class ImportApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response202::fromResponse() HTTP 202
     */
    public static function post(
        Post $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PostResponse202 {
        /** @var PostResponse202 $result */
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
            responses: [202 => PostResponse202::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
