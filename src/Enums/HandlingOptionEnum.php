<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * Sets which kind of tags should be handled. Options currently available:
 *  * `xml`
 *  * `html`
 *
 * Used by:
 * - TagHandlingOption
 */
enum HandlingOptionEnum: string
{
    case Html = 'html';
    case Xml = 'xml';
}
