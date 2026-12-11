<?php

declare(strict_types=1);

namespace DeepLSDK\Enums\Status;

/**
 * A short description of the state the document translation process is currently in. Possible values are:
 *  * `queued` - the translation job is waiting in line to be processed
 *  * `translating` - the translation is currently ongoing
 *  * `done` - the translation is done and the translated document is ready for download
 *  * `error` - an irrecoverable error occurred while translating the document
 *
 * Used by:
 * - V2.Document.ByDocumentId.Post.Status
 */
enum DocumentIdEnum: string
{
    case Done = 'done';
    case Error = 'error';
    case Queued = 'queued';
    case Translating = 'translating';
}
