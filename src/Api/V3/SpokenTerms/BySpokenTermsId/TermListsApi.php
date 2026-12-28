<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V3\SpokenTerms\BySpokenTermsId;

use \Closure;
use \UnexpectedValueException;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{ErrorResponse, PutSpokenTermsListParameters, SpokenTermsList};
use \DeepLSDK\Enums\V3\SpokenTerms\BySpokenTermsId\TermLists\Put\ContentType;
use \DeepLSDK\Headers\V3\SpokenTerms\BySpokenTermsId\TermLists\Put\Response200;
use \DeepLSDK\Query\V3\SpokenTerms\BySpokenTermsId\TermLists\Delete;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class TermListsApi extends DeepLSDK
{
    public static function deleteBySpokenTermsId(
        string $spoken_terms_id,
        Delete $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/spoken-terms/{spoken_terms_id}/term-lists',
            path: new UriParams(['spoken_terms_id' => $spoken_terms_id]),
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [204 => null, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function putBySpokenTermsId(
        string $spoken_terms_id,
        PutSpokenTermsListParameters $body,
        ?ContentType $contentType = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): SpokenTermsList {
        /** @var SpokenTermsList $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/spoken-terms/{spoken_terms_id}/term-lists',
            path: new UriParams(['spoken_terms_id' => $spoken_terms_id]),
            body: $body,
            contentType: $contentType->value ?? 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => SpokenTermsList::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
