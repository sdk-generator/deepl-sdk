<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \Closure;
use \UnexpectedValueException;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{
    ErrorResponse, QualityEvaluationApiError, QualityEvaluationDone, QualityEvaluationFailed,
    QualityEvaluationProcessing
};
use \DeepLSDK\Headers\PollQualityEvaluationResponse202Headers;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Request\UriParams;

final class V1QualityEvaluationsApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see PollQualityEvaluationResponse202Headers::fromResponse() HTTP 202
     */
    public static function getByJobId(
        string $job_id,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): QualityEvaluationDone|QualityEvaluationFailed|QualityEvaluationProcessing {
        /** @var QualityEvaluationDone|QualityEvaluationFailed|QualityEvaluationProcessing $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/quality-evaluations/{job_id}',
            path: new UriParams(['job_id' => $job_id]),
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => new Discriminator('status', ['done' => QualityEvaluationDone::class, 'error' => QualityEvaluationFailed::class]), 202 => QualityEvaluationProcessing::class, 400 => QualityEvaluationApiError::class, 404 => QualityEvaluationApiError::class, 429 => ErrorResponse::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
