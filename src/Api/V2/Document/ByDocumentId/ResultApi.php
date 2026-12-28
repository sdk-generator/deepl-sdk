<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V2\Document\ByDocumentId;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{DocumentKey, DocumentTranslationError, ErrorResponse};
use \DeepLSDK\Enums\V2\Document\ByDocumentId\Result\Post\ContentType;
use \DeepLSDK\Headers\V2\Document\ByDocumentId\Result\Post\Response200;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class ResultApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function postByDocumentId(
        string $document_id,
        DocumentKey $body,
        ?ContentType $contentType = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ResponseInterface {
        /** @var ResponseInterface $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v2/document/{document_id}/result',
            path: new UriParams(['document_id' => $document_id]),
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            stream: true,
            responses: [200 => ResponseInterface::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => DocumentTranslationError::class, 413 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => DocumentTranslationError::class, 504 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
