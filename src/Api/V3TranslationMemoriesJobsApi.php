<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{ErrorResponse, TranslationMemoryJob};
use \DeepLSDK\Headers\GetTranslationMemoryJobResponse200Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V3TranslationMemoriesJobsApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see GetTranslationMemoryJobResponse200Headers::fromResponse() HTTP 200
     */
    public static function getByJobId(
        string $job_id,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): TranslationMemoryJob {
        /** @var TranslationMemoryJob $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v3/translation_memories/jobs/{job_id}',
            path: new UriParams(['job_id' => $job_id]),
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => TranslationMemoryJob::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class, 500 => stdClass::class, 503 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
