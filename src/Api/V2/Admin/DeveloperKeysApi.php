<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V2\Admin;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\Collections\ApiKeyArray;
use \DeepLSDK\DTOs\{ApiKey, ErrorResponse};
use \DeepLSDK\DTOs\V2\Admin\DeveloperKeys\Post;
use \DeepLSDK\Headers\V2\Admin\DeveloperKeys\Get\Response200;
use \DeepLSDK\Headers\V2\Admin\DeveloperKeys\Post\Response200 as PostResponse200;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class DeveloperKeysApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function get(
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ApiKeyArray {
        /** @var ApiKeyArray $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v2/admin/developer-keys',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => ApiKeyArray::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 500 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PostResponse200::fromResponse() HTTP 200
     */
    public static function post(
        Post $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ApiKey {
        /** @var ApiKey $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v2/admin/developer-keys',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => ApiKey::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 500 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
