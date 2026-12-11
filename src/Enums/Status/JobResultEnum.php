<?php

declare(strict_types=1);

namespace DeepLSDK\Enums\Status;

/**
 * The job's current state:
 *  * `awaiting_input` - the job exists but the file has not been uploaded yet (import only)
 *  * `processing` - the file was received and is being processed
 *  * `completed` - the job finished successfully
 *  * `failed` - the job did not finish; see `error`
 *  * `expired` - the job is too old to act on; create a new one
 *
 * Used by:
 * - TranslationMemoryJobResult.Status
 */
enum JobResultEnum: string
{
    case AwaitingInput = 'awaiting_input';
    case Completed = 'completed';
    case Expired = 'expired';
    case Failed = 'failed';
    case Processing = 'processing';
}
