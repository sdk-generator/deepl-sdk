<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\Collections\GetLanguageResourcesResponse200;
use \DeepLSDK\DTOs\ErrorResponse;
use \DeepLSDK\Headers\GetLanguageResourcesResponse200Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3LanguagesResourcesApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetLanguageResourcesResponse200Headers::fromResponse() HTTP 200
     */
    public static function get(
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetLanguageResourcesResponse200 {
        /** @var GetLanguageResourcesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/languages/resources',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => GetLanguageResourcesResponse200::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
