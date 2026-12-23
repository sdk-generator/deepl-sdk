<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{ErrorResponse, GetVoiceStreamingUrlBody, VoiceStreamingResponse};
use \DeepLSDK\Headers\{
    GetVoiceStreamingUrlResponse200Headers, RequestReconnectionResponse200Headers, XDeepLReportingTagHeaders
};
use \DeepLSDK\Query\RequestReconnectionQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V3VoiceRealtimeApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see RequestReconnectionResponse200Headers::fromResponse() HTTP 200
     */
    public static function get(
        RequestReconnectionQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.deepl.com',
    ): VoiceStreamingResponse {
        /** @var VoiceStreamingResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/voice/realtime',
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => VoiceStreamingResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetVoiceStreamingUrlResponse200Headers::fromResponse() HTTP 200
     */
    public static function post(
        GetVoiceStreamingUrlBody $body,
        XDeepLReportingTagHeaders $headers = new XDeepLReportingTagHeaders(),
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://api.deepl.com',
    ): VoiceStreamingResponse {
        /** @var VoiceStreamingResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v3/voice/realtime',
            headers: $headers,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => VoiceStreamingResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
