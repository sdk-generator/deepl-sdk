<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V3\Glossaries\ByGlossaryId;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{ErrorResponse, MultilingualGlossaryEntries, MultilingualGlossaryEntriesInformation};
use \DeepLSDK\DTOs\V3\Glossaries\ByGlossaryId\Dictionaries\Delete\Response400;
use \DeepLSDK\DTOs\V3\Glossaries\ByGlossaryId\Dictionaries\Put\Response400 as PutResponse400;
use \DeepLSDK\Headers\V3\Glossaries\ByGlossaryId\Dictionaries\Put\Response200;
use \DeepLSDK\Query\V3\Glossaries\ByGlossaryId\Dictionaries\Delete;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class DictionariesApi extends DeepLSDK
{
    public static function deleteByGlossaryId(
        string $glossary_id,
        Delete $query,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): void {
        self::call(
            method: Methods::DELETE,
            uri: '/v3/glossaries/{glossary_id}/dictionaries',
            path: new UriParams(['glossary_id' => $glossary_id]),
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [204 => null, 400 => Response400::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class, 529 => ErrorResponse::class],
            connector: self::connection($connector, $server),
        );
    }

    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     */
    public static function putByGlossaryId(
        string $glossary_id,
        MultilingualGlossaryEntries|null $body = null,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): MultilingualGlossaryEntriesInformation {
        /** @var MultilingualGlossaryEntriesInformation $result */
        $result = self::call(
            method: Methods::PUT,
            uri: '/v3/glossaries/{glossary_id}/dictionaries',
            path: new UriParams(['glossary_id' => $glossary_id]),
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => MultilingualGlossaryEntriesInformation::class, 400 => PutResponse400::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
