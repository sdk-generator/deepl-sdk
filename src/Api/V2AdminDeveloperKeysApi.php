<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\Collections\AdminGetDeveloperKeysResponse200;
use \DeepLSDK\DTO\{AdminCreateDeveloperKeyBody, ApiKey, ErrorResponse};
use \DeepLSDK\Headers\{AdminCreateDeveloperKeyResponse200Headers, AdminGetDeveloperKeysResponse200Headers};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V2AdminDeveloperKeysApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see AdminGetDeveloperKeysResponse200Headers::fromResponse() HTTP 200
     */
    public static function get(
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AdminGetDeveloperKeysResponse200 {
        /** @var AdminGetDeveloperKeysResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v2/admin/developer-keys',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => AdminGetDeveloperKeysResponse200::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 500 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see AdminCreateDeveloperKeyResponse200Headers::fromResponse() HTTP 200
     */
    public static function post(
        AdminCreateDeveloperKeyBody $body,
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
