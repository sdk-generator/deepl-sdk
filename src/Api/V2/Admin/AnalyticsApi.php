<?php
declare(strict_types=1);

namespace DeepLSDK\Api\V2\Admin;

use \Closure;
use \UnexpectedValueException;
use \stdClass;
use \DeepLSDK\DeepLSDK;
use \DeepLSDK\DTOs\{AdminUsageReport, ErrorResponse};
use \DeepLSDK\DTOs\V2\Admin\Analytics\Get\Response400 as GetResponse400;
use \DeepLSDK\Headers\V2\Admin\Analytics\Get\{Response200, Response400};
use \DeepLSDK\Query\V2\Admin\Analytics\Get;
use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;

final class AnalyticsApi extends DeepLSDK
{
    /**
     * @param (Closure(ResponseInterface): void)|null $onResponse
     * @see Response200::fromResponse() HTTP 200
     * @see Response400::fromResponse() HTTP 400
     */
    public static function get(
        Get $query,
        ?Closure $onResponse = null,
        ?Connector $connector = null,
        string|int|null $server = null,
    ): AdminUsageReport {
        /** @var AdminUsageReport $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v2/admin/analytics',
            query: $query,
            requirements: [
                [
                    'auth_header' => [],
                ],
            ],
            responses: [200 => AdminUsageReport::class, 400 => GetResponse400::class, 403 => ErrorResponse::class, 404 => ErrorResponse::class, 500 => stdClass::class],
            onResponse: $onResponse,
            connector: self::connection($connector, $server),
        ) ?? throw new UnexpectedValueException('Missing response body.');
        return $result;
    }
}
