<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{CreateSpokenTermsParameters, ErrorResponse, PatchSpokenTermsParameters, SpokenTerms};
use \DeepLSDK\DTOs\V3\SpokenTerms\Get\Response200;
use \DeepLSDK\Enums\V3\SpokenTerms\PostContentType;
use \DeepLSDK\Enums\V3\SpokenTerms\BySpokenTermsId\PatchContentType;
use \DeepLSDK\Headers\{
    CreateSpokenTermsResponse201Headers, GetSpokenTermsResponse200Headers, ListSpokenTermsResponse200Headers,
    PatchSpokenTermsResponse200Headers
};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3SpokenTermsApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see ListSpokenTermsResponse200Headers::fromResponse() HTTP 200
     */
    public static function get(
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): Response200 {
        /** @var Response200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/spoken-terms',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => Response200::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see CreateSpokenTermsResponse201Headers::fromResponse() HTTP 201
     */
    public static function post(
        CreateSpokenTermsParameters $body,
        ?PostContentType $contentType = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SpokenTerms {
        /** @var SpokenTerms $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/spoken-terms',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [201 => SpokenTerms::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteBySpokenTermsId(
        string $spoken_terms_id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/spoken-terms/{spoken_terms_id}',
            path: new UriParams(['spoken_terms_id' => $spoken_terms_id]),
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [204 => null, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetSpokenTermsResponse200Headers::fromResponse() HTTP 200
     */
    public static function getBySpokenTermsId(
        string $spoken_terms_id,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SpokenTerms {
        /** @var SpokenTerms $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/spoken-terms/{spoken_terms_id}',
            path: new UriParams(['spoken_terms_id' => $spoken_terms_id]),
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => SpokenTerms::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PatchSpokenTermsResponse200Headers::fromResponse() HTTP 200
     */
    public static function patchBySpokenTermsId(
        string $spoken_terms_id,
        PatchSpokenTermsParameters $body,
        ?PatchContentType $contentType = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SpokenTerms {
        /** @var SpokenTerms $result */
        $result = self::call(
            method: Methods::PATCH,
            uri: '/v3/spoken-terms/{spoken_terms_id}',
            path: new UriParams(['spoken_terms_id' => $spoken_terms_id]),
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => SpokenTerms::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
