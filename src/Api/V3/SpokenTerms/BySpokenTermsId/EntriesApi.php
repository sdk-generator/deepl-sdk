<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V3\SpokenTerms\BySpokenTermsId;

use \Closure;
use \UnexpectedValueException;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{ErrorResponse, SpokenTermsEntries};
use \DeepLSDK\Headers\V3\SpokenTerms\BySpokenTermsId\Entries\Get\Response200;
use \DeepLSDK\Query\V3\SpokenTerms\BySpokenTermsId\Entries\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class EntriesApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function getBySpokenTermsId(
        string $spoken_terms_id,
        Get $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SpokenTermsEntries {
        /** @var SpokenTermsEntries $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/spoken-terms/{spoken_terms_id}/entries',
            path: new UriParams(['spoken_terms_id' => $spoken_terms_id]),
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => SpokenTermsEntries::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
