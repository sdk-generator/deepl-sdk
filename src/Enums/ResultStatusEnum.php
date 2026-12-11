<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * The processing status of a target result.
 * - `pending`: Job created, awaiting file upload.
 * - `uploaded`: File uploaded, awaiting processing.
 * - `processing`: Translation in progress.
 * - `complete`: Translation complete, result available for download.
 * - `downloaded`: Result has been downloaded. Assets are marked for deletion.
 * - `failed`: Processing failed. See the `error` field for details.
 *
 * Used by:
 * - ResultStatus
 */
enum ResultStatusEnum: string
{
    case Complete = 'complete';
    case Downloaded = 'downloaded';
    case Failed = 'failed';
    case Pending = 'pending';
    case Processing = 'processing';
    case Uploaded = 'uploaded';
}
