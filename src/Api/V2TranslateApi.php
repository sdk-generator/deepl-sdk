<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{ErrorResponse, TranslateTextBody, TranslateTextBody2, TranslateTextResponse200};
use \DeepLSDK\Enums\GetDocumentStatusContentType;
use \DeepLSDK\Headers\{TranslateTextResponse200Headers, XDeepLReportingTagHeaders};
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V2TranslateApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see TranslateTextResponse200Headers::fromResponse() HTTP 200
     */
    public static function post(
        TranslateTextBody|TranslateTextBody2 $body,
        XDeepLReportingTagHeaders $headers = new XDeepLReportingTagHeaders(),
        ?GetDocumentStatusContentType $contentType = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TranslateTextResponse200 {
        /** @var TranslateTextResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v2/translate',
            headers: $headers,
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => TranslateTextResponse200::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 414 => stdClass::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 504 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
