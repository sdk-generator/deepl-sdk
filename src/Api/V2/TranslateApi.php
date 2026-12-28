<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V2;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\ErrorResponse;
use \DeepLSDK\DTOs\V2\Translate\Post;
use \DeepLSDK\DTOs\V2\Translate\Post\{Response200 as PostResponse200, XWwwFormUrlencoded};
use \DeepLSDK\Enums\V2\Translate\Post\ContentType;
use \DeepLSDK\Headers\V2\Translate\Post as TranslatePost;
use \DeepLSDK\Headers\V2\Translate\Post\Response200;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class TranslateApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function post(
        Post|XWwwFormUrlencoded $body,
        TranslatePost $headers = new TranslatePost(),
        ?ContentType $contentType = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PostResponse200 {
        /** @var PostResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v2/translate',
            headers: $headers,
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => PostResponse200::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 414 => stdClass::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 504 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
