<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V3;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{ErrorResponse, StyleProfile};
use \DeepLSDK\DTOs\V3\StyleProfiles\Post;
use \DeepLSDK\DTOs\V3\StyleProfiles\ByStyleProfileId\Patch;
use \DeepLSDK\DTOs\V3\StyleProfiles\Get\Response200 as GetResponse200;
use \DeepLSDK\Headers\V3\StyleProfiles\ByStyleProfileId\Delete\Response204;
use \DeepLSDK\Headers\V3\StyleProfiles\ByStyleProfileId\Get\Response200 as ByStyleProfileIdGetResponse200;
use \DeepLSDK\Headers\V3\StyleProfiles\ByStyleProfileId\Patch\Response200 as PatchResponse200;
use \DeepLSDK\Headers\V3\StyleProfiles\Get\Response200;
use \DeepLSDK\Headers\V3\StyleProfiles\Post\Response201;
use \DeepLSDK\Query\V3\StyleProfiles\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StyleProfilesApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function get(
        ?Get $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetResponse200 {
        /** @var GetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/style_profiles',
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => GetResponse200::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response201::fromResponse() HTTP 201
     */
    public static function post(
        Post $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): StyleProfile {
        /** @var StyleProfile $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/style_profiles',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [201 => StyleProfile::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response204::fromResponse() HTTP 204
     */
    public static function deleteByStyleProfileId(
        string $style_profile_id,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/style_profiles/{style_profile_id}',
            path: new UriParams(['style_profile_id' => $style_profile_id]),
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [204 => null, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see ByStyleProfileIdGetResponse200::fromResponse() HTTP 200
     */
    public static function getByStyleProfileId(
        string $style_profile_id,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): StyleProfile {
        /** @var StyleProfile $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/style_profiles/{style_profile_id}',
            path: new UriParams(['style_profile_id' => $style_profile_id]),
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => StyleProfile::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PatchResponse200::fromResponse() HTTP 200
     */
    public static function patchByStyleProfileId(
        string $style_profile_id,
        Patch $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): StyleProfile {
        /** @var StyleProfile $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/style_profiles/{style_profile_id}',
            path: new UriParams(['style_profile_id' => $style_profile_id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => StyleProfile::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
