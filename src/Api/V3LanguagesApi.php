<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\Collections\GetLanguagesResponse200;
use \DeepLSDK\DTOs\ErrorResponse;
use \DeepLSDK\Headers\GetLanguagesResponse200Headers;
use \DeepLSDK\Query\GetLanguagesQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3LanguagesApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetLanguagesResponse200Headers::fromResponse() HTTP 200
     */
    public static function get(
        GetLanguagesQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetLanguagesResponse200 {
        /** @var GetLanguagesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/languages',
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => GetLanguagesResponse200::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
