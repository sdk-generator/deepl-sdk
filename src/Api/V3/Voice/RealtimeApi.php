<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V3\Voice;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{ErrorResponse, VoiceStreamingResponse};
use \DeepLSDK\DTOs\V3\Voice\Realtime\Post;
use \DeepLSDK\Headers\V3\Voice\Realtime\Post as RealtimePost;
use \DeepLSDK\Headers\V3\Voice\Realtime\Get\Response200;
use \DeepLSDK\Headers\V3\Voice\Realtime\Post\Response200 as PostResponse200;
use \DeepLSDK\Query\V3\Voice\Realtime\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class RealtimeApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function get(
        Get $query,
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
     * @see PostResponse200::fromResponse() HTTP 200
     */
    public static function post(
        Post $body,
        RealtimePost $headers = new RealtimePost(),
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
