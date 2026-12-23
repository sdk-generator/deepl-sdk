<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{AdminSetDeveloperKeyUsageLimitsBody, ApiKey, ErrorResponse};
use \DeepLSDK\Headers\AdminSetDeveloperKeyUsageLimitsResponse200Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V2AdminDeveloperKeysLimitsApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see AdminSetDeveloperKeyUsageLimitsResponse200Headers::fromResponse() HTTP 200
     */
    public static function put(
        AdminSetDeveloperKeyUsageLimitsBody $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ApiKey {
        /** @var ApiKey $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v2/admin/developer-keys/limits',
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
