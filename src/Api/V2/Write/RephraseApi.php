<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V2\Write;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\ErrorResponse;
use \DeepLSDK\DTOs\V2\Write\Rephrase\Post;
use \DeepLSDK\DTOs\V2\Write\Rephrase\Post\Response200 as PostResponse200;
use \DeepLSDK\Enums\V2\Write\Rephrase\Post\ContentType;
use \DeepLSDK\Headers\V2\Write\Rephrase\Post\Response200;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RephraseApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function post(
        Post $body,
        ?ContentType $contentType = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PostResponse200 {
        /** @var PostResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v2/write/rephrase',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => PostResponse200::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 504 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
