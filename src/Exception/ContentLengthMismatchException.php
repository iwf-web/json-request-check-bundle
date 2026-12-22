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
     * Also accepts the arguments of 1.1: message, previous, headers, code.
     * TODO: Remove in v2.0.
     *
     * @param null|string                           $message      Custom error message (if null, the default message is used)
     * @param null|array<string, mixed>|\Throwable  $errorContext Context describing the violation
     * @param null|array<string, string>|\Throwable $previous     Previous exception
     * @param array<string, string>                 $headers      Additional HTTP headers to include in the response
     */
    public function __construct(
        ?string $message = null,
        array|\Throwable|null $errorContext = [],
        array|\Throwable|null $previous = null,
        ?int $code = 0,
        array $headers = [],
    ) {
        if (!\is_array($errorContext) || \is_array($previous)) {
            trigger_deprecation(
                'iwf-web/json-request-check-bundle',
                '1.2',
                'Passing the previous exception as second or the headers as third argument to "%s" is deprecated, pass the error context and the previous exception instead.',
                self::class,
            );

            if (\is_array($previous)) {
                $headers = $previous;
                $previous = null;
            }

            if (!\is_array($errorContext)) {
                $previous ??= $errorContext;
                $errorContext = [];
            }
        }

        parent::__construct(
            $message ?? 'Content-Length header does not match actual content length',
            $errorContext,
            $previous,
            $code ?? 0,
            $headers,
        );
    }
}
