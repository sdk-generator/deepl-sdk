<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{ErrorResponse, RephraseTextBody, RephraseTextResponse200};
use \DeepLSDK\Enums\GetDocumentStatusContentType;
use \DeepLSDK\Headers\RephraseTextResponse200Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V2WriteRephraseApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see RephraseTextResponse200Headers::fromResponse() HTTP 200
     */
    public static function post(
        RephraseTextBody $body,
        ?GetDocumentStatusContentType $contentType = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): RephraseTextResponse200 {
        /** @var RephraseTextResponse200 $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v2/write/rephrase',
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => RephraseTextResponse200::class, 400 => ErrorResponse::class, 403 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 504 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
