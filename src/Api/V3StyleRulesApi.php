<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{
    CreateStyleRuleListBody, ErrorResponse, GetStyleRuleListsResponse200, StyleRuleList, UpdateStyleRuleListBody
};
use \DeepLSDK\Headers\{
    CreateStyleRuleListResponse201Headers, DeleteStyleRuleListResponse204Headers, GetStyleRuleListResponse200Headers,
    GetStyleRuleListsResponse200Headers, UpdateStyleRuleListResponse200Headers
};
use \DeepLSDK\Query\GetStyleRuleListsQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3StyleRulesApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetStyleRuleListsResponse200Headers::fromResponse() HTTP 200
     */
    public static function get(
        ?GetStyleRuleListsQuery $query = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetStyleRuleListsResponse200 {
        /** @var GetStyleRuleListsResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/style_rules',
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => GetStyleRuleListsResponse200::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see CreateStyleRuleListResponse201Headers::fromResponse() HTTP 201
     */
    public static function post(
        CreateStyleRuleListBody $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): StyleRuleList {
        /** @var StyleRuleList $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/style_rules',
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [201 => StyleRuleList::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see DeleteStyleRuleListResponse204Headers::fromResponse() HTTP 204
     */
    public static function deleteByStyleId(
        string $style_id,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/style_rules/{style_id}',
            path: new UriParams(['style_id' => $style_id]),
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
     * @see GetStyleRuleListResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByStyleId(
        string $style_id,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): StyleRuleList {
        /** @var StyleRuleList $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/style_rules/{style_id}',
            path: new UriParams(['style_id' => $style_id]),
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => StyleRuleList::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see UpdateStyleRuleListResponse200Headers::fromResponse() HTTP 200
     */
    public static function patchByStyleId(
        string $style_id,
        UpdateStyleRuleListBody $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): StyleRuleList {
        /** @var StyleRuleList $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/style_rules/{style_id}',
            path: new UriParams(['style_id' => $style_id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => StyleRuleList::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
