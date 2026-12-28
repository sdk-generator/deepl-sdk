<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V3;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{ErrorResponse, StyleRuleList};
use \DeepLSDK\DTOs\V3\StyleRules\Post;
use \DeepLSDK\DTOs\V3\StyleRules\ByStyleId\Patch;
use \DeepLSDK\DTOs\V3\StyleRules\Get\Response200 as GetResponse200;
use \DeepLSDK\Headers\V3\StyleRules\ByStyleId\Delete\Response204;
use \DeepLSDK\Headers\V3\StyleRules\ByStyleId\Get\Response200 as ByStyleIdGetResponse200;
use \DeepLSDK\Headers\V3\StyleRules\ByStyleId\Patch\Response200 as PatchResponse200;
use \DeepLSDK\Headers\V3\StyleRules\Get\Response200;
use \DeepLSDK\Headers\V3\StyleRules\Post\Response201;
use \DeepLSDK\Query\V3\StyleRules\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class StyleRulesApi extends DeepLSDK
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
            uri: '/v3/style_rules',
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
     * @see Response204::fromResponse() HTTP 204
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
     * @see ByStyleIdGetResponse200::fromResponse() HTTP 200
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
     * @see PatchResponse200::fromResponse() HTTP 200
     */
    public static function patchByStyleId(
        string $style_id,
        Patch $body,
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
