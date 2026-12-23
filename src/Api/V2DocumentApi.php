<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{
    DocumentKey, ErrorResponse, GetDocumentStatusResponse200, TranslateDocumentBody, TranslateDocumentResponse200
};
use \DeepLSDK\Enums\GetDocumentStatusContentType;
use \DeepLSDK\Headers\{GetDocumentStatusResponse200Headers, TranslateDocumentResponse200Headers};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V2DocumentApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see TranslateDocumentResponse200Headers::fromResponse() HTTP 200
     */
    public static function post(
        TranslateDocumentBody $body,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TranslateDocumentResponse200 {
        /** @var TranslateDocumentResponse200 $result */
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
            responses: [200 => TranslateDocumentResponse200::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 504 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetDocumentStatusResponse200Headers::fromResponse() HTTP 200
     */
    public static function postByDocumentId(
        string $document_id,
        DocumentKey $body,
        ?GetDocumentStatusContentType $contentType = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetDocumentStatusResponse200 {
        /** @var GetDocumentStatusResponse200 $result */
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
            responses: [200 => GetDocumentStatusResponse200::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 504 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
