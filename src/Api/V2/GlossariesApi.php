<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V2;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{CreateGlossaryParameters, ErrorResponse, MonolingualGlossary};
use \DeepLSDK\DTOs\V2\Glossaries\ByGlossaryId\Delete\Response400 as DeleteResponse400;
use \DeepLSDK\DTOs\V2\Glossaries\ByGlossaryId\Get\Response400 as GetResponse400;
use \DeepLSDK\DTOs\V2\Glossaries\Get\{Response200 as GetResponse200, Response400};
use \DeepLSDK\DTOs\V2\Glossaries\Post\Response400 as PostResponse400;
use \DeepLSDK\Enums\V2\Glossaries\Post\ContentType;
use \DeepLSDK\Headers\V2\Glossaries\ByGlossaryId\Get\Response200 as ByGlossaryIdGetResponse200;
use \DeepLSDK\Headers\V2\Glossaries\Get\Response200;
use \DeepLSDK\Headers\V2\Glossaries\Post\Response201;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class GlossariesApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function get(
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetResponse200 {
        /** @var GetResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v2/glossaries',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => GetResponse200::class, 400 => Response400::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class, 529 => ErrorResponse::class],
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
        CreateGlossaryParameters $body,
        ?ContentType $contentType = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MonolingualGlossary {
        /** @var MonolingualGlossary $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v2/glossaries',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [201 => MonolingualGlossary::class, 400 => PostResponse400::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function deleteByGlossaryId(
        string $glossary_id,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v2/glossaries/{glossary_id}',
            path: new UriParams(['glossary_id' => $glossary_id]),
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [204 => null, 400 => DeleteResponse400::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class, 529 => ErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see ByGlossaryIdGetResponse200::fromResponse() HTTP 200
     */
    public static function getByGlossaryId(
        string $glossary_id,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MonolingualGlossary {
        /** @var MonolingualGlossary $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v2/glossaries/{glossary_id}',
            path: new UriParams(['glossary_id' => $glossary_id]),
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => MonolingualGlossary::class, 400 => GetResponse400::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
