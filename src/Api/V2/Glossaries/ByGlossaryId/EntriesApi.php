<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V2\Glossaries\ByGlossaryId;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\ErrorResponse;
use \DeepLSDK\DTOs\V2\Glossaries\ByGlossaryId\Entries\Get\Response400;
use \DeepLSDK\Headers\V2\Glossaries\ByGlossaryId\Entries\Get;
use \DeepLSDK\Headers\V2\Glossaries\ByGlossaryId\Entries\Get\Response200;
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
    public static function getByGlossaryId(
        string $glossary_id,
        Get $headers = new Get(),
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): ResponseInterface {
        /** @var ResponseInterface $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v2/glossaries/{glossary_id}/entries',
            path: new UriParams(['glossary_id' => $glossary_id]),
            headers: $headers,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            stream: true,
            responses: [200 => ResponseInterface::class, 400 => Response400::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 413 => ErrorResponse::class, 415 => ErrorResponse::class, 429 => ErrorResponse::class, 456 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class, 529 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
