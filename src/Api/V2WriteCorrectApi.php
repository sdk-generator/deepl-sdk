<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{CorrectTextBody, CorrectTextResponse200, ErrorResponse};
use \DeepLSDK\Enums\GetDocumentStatusContentType;
use \DeepLSDK\Headers\CorrectTextResponse200Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V2WriteCorrectApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see CorrectTextResponse200Headers::fromResponse() HTTP 200
     */
    public static function post(
        CorrectTextBody $body,
        ?GetDocumentStatusContentType $contentType = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): CorrectTextResponse200 {
        /** @var CorrectTextResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v2/write/correct',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => CorrectTextResponse200::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 504 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
