<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{
    CreateStyleProfileBody, ErrorResponse, ListStyleProfilesResponse200, StyleProfile, UpdateStyleProfileBody
};
use \DeepLSDK\Headers\{
    CreateStyleProfileResponse201Headers, DeleteStyleProfileResponse204Headers, GetStyleProfileResponse200Headers,
    ListStyleProfilesResponse200Headers, UpdateStyleProfileResponse200Headers
};
use \DeepLSDK\Query\ListStyleProfilesQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3StyleProfilesApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see ListStyleProfilesResponse200Headers::fromResponse() HTTP 200
     */
    public static function get(
        ?ListStyleProfilesQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListStyleProfilesResponse200 {
        /** @var ListStyleProfilesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/style_profiles',
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => ListStyleProfilesResponse200::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see CreateStyleProfileResponse201Headers::fromResponse() HTTP 201
     */
    public static function post(
        CreateStyleProfileBody $body,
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
     * @see DeleteStyleProfileResponse204Headers::fromResponse() HTTP 204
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
     * @see GetStyleProfileResponse200Headers::fromResponse() HTTP 200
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
     * @see UpdateStyleProfileResponse200Headers::fromResponse() HTTP 200
     */
    public static function patchByStyleProfileId(
        string $style_profile_id,
        UpdateStyleProfileBody $body,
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
