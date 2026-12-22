<?php
/*
 * This file is part of the IWFJsonRequestCheckBundle package.
 *
 * (c) IWF AG / IWF Web Solutions <info@iwf.ch>
 * Author: Nick Steinwand <n.steinwand@iwf.ch>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

/**
 * JSON Request Check Bundle
 *
 * @package   JsonRequestCheckBundle
 * @author    IWF Web Solutions <web-solutions@iwf.ch>
 * @copyright Copyright (c) 2024-2026 IWF Web Solutions <web-solutions@iwf.ch>
 * @license   https://github.com/iwf-web/json-request-check-bundle/blob/main/LICENSE.txt MIT License
 * @link      https://github.com/iwf-web/json-request-check-bundle
 */

namespace IWFWeb\JsonRequestCheckBundle\Exception;

final class ContentLengthMismatchException extends JsonRequestValidationException
{
    /**
     * @param null|string          $message      Custom error message (if null, the default message is used)
     * @param array<string, mixed> $errorContext Context describing the violation
     */
    public function __construct(?string $message = null, array $errorContext = [], ?\Throwable $previous = null)
    {
        parent::__construct(
            $message ?? 'Content-Length header does not match actual content length',
            $errorContext,
            $previous,
        );
    }
}
