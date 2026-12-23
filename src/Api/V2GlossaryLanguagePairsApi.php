<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{ErrorResponse, ListGlossaryLanguagesResponse200, ListGlossaryLanguagesResponse400};
use \DeepLSDK\Headers\ListGlossaryLanguagesResponse200Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class V2GlossaryLanguagePairsApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see ListGlossaryLanguagesResponse200Headers::fromResponse() HTTP 200
     */
    public static function get(
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ListGlossaryLanguagesResponse200 {
        /** @var ListGlossaryLanguagesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v2/glossary-language-pairs',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => ListGlossaryLanguagesResponse200::class, 400 => ListGlossaryLanguagesResponse400::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
