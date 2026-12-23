<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTO\{ErrorResponse, GetMultilingualGlossaryEntriesResponse200, GetMultilingualGlossaryEntriesResponse400};
use \DeepLSDK\Headers\GetMultilingualGlossaryEntriesResponse200Headers;
use \DeepLSDK\Query\SourceLangTargetLangQuery;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3GlossariesEntriesApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetMultilingualGlossaryEntriesResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByGlossaryId(
        string $glossary_id,
        SourceLangTargetLangQuery $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): GetMultilingualGlossaryEntriesResponse200 {
        /** @var GetMultilingualGlossaryEntriesResponse200 $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/glossaries/{glossary_id}/entries',
            path: new UriParams(['glossary_id' => $glossary_id]),
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => GetMultilingualGlossaryEntriesResponse200::class, 400 => GetMultilingualGlossaryEntriesResponse400::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
