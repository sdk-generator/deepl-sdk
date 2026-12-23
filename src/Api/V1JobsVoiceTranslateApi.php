<?php
declare(strict_types=1);

namespace DeepLSDK\Api;

use \UnexpectedValueException;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{
    ErrorResponse, VoiceTranslateCreateJobRequest, VoiceTranslateCreateJobResponse, VoiceTranslateJobStatusResponse
};
use \DeepLSDK\Query\{CreateVoiceTranslateJobQuery, GetVoiceTranslateJobStatusQuery};
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;

final class V1JobsVoiceTranslateApi extends DeepLSDK
{
    public static function post(
        VoiceTranslateCreateJobRequest $body,
        ?CreateVoiceTranslateJobQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): VoiceTranslateCreateJobResponse {
        /** @var VoiceTranslateCreateJobResponse $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/jobs/voice/translate',
            query: $query,
            body: $body,
            contentType: 'application/json',
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [201 => VoiceTranslateCreateJobResponse::class, 400 => ErrorResponse::class, 401 => ErrorResponse::class, 403 => ErrorResponse::class, 429 => ErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }

    public static function getByJobId(
        string $job_id,
        ?GetVoiceTranslateJobStatusQuery $query = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): VoiceTranslateJobStatusResponse {
        /** @var VoiceTranslateJobStatusResponse $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/jobs/voice/translate/{job_id}',
            path: new UriParams(['job_id' => $job_id]),
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => VoiceTranslateJobStatusResponse::class, 401 => ErrorResponse::class, 404 => ErrorResponse::class, 429 => ErrorResponse::class],
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
