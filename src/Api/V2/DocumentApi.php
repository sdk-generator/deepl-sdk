<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V2;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{DocumentKey, ErrorResponse};
use \DeepLSDK\DTOs\V2\Document\Post;
use \DeepLSDK\DTOs\V2\Document\ByDocumentId\Post\Response200 as DocumentByDocumentIdPostResponse200;
use \DeepLSDK\DTOs\V2\Document\Post\Response200 as PostResponse200;
use \DeepLSDK\Enums\V2\Document\ByDocumentId\Post\ContentType;
use \DeepLSDK\Headers\V2\Document\ByDocumentId\Post\Response200 as ByDocumentIdPostResponse200;
use \DeepLSDK\Headers\V2\Document\Post\Response200;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DocumentApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function post(
        Post $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): PostResponse200 {
        /** @var PostResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v2/document',
            body: $body,
            contentType: 'multipart/form-data',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => PostResponse200::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 504 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see ByDocumentIdPostResponse200::fromResponse() HTTP 200
     */
    public static function postByDocumentId(
        string $document_id,
        DocumentKey $body,
        ?ContentType $contentType = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): DocumentByDocumentIdPostResponse200 {
        /** @var DocumentByDocumentIdPostResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v2/document/{document_id}',
            path: new UriParams(['document_id' => $document_id]),
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => DocumentByDocumentIdPostResponse200::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 504 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
