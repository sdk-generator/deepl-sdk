<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\Collections\GetLanguagesV2Response200;
use \DeepLSDK\DTOs\ErrorResponse;
use \DeepLSDK\Headers\GetLanguagesV2Response200Headers;
use \DeepLSDK\Query\GetLanguagesV2Query;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V2LanguagesApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetLanguagesV2Response200Headers::fromResponse() HTTP 200
     */
    public static function get(
        ?GetLanguagesV2Query $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetLanguagesV2Response200 {
        /** @var GetLanguagesV2Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v2/languages',
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => GetLanguagesV2Response200::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 504 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
