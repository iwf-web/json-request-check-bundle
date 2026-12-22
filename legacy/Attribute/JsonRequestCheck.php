<?php declare(strict_types=1);

/**
 * JSON Request Check Bundle
 *
 * @package   JsonRequestCheckBundle
 * @author    IWF Web Solutions <web-solutions@iwf.ch>
 * @copyright Copyright (c) 2024-2026 IWF Web Solutions <web-solutions@iwf.ch>
 * @license   https://github.com/iwf-web/json-request-check-bundle/blob/main/LICENSE.txt MIT License
 * @link      https://github.com/iwf-web/json-request-check-bundle
 */

namespace IWF\JsonRequestCheckBundle\Attribute;

use IWFWeb\JsonRequestCheckBundle\Attribute\JsonRequestCheck as CurrentJsonRequestCheck;

/**
 * PHP compares attributes by the class name they are written with, so this has to be a class of its own: a
 * class_alias() would not be found by the compiler pass.
 *
 * @deprecated since 1.2, use {@see CurrentJsonRequestCheck} instead
 */
#[\Attribute(\Attribute::TARGET_METHOD)]
final class JsonRequestCheck
{
    public function __construct(
        public readonly int $maxJsonContentSize,
    ) {
        // Not when the file is loaded: Symfony does that in every app, because the bundle registers the attribute.
        trigger_deprecation(
            'iwf-web/json-request-check-bundle',
            '1.2',
            'The "%s" attribute is deprecated, use "%s" instead.',
            self::class,
            CurrentJsonRequestCheck::class,
        );

        if ($maxJsonContentSize <= 0) {
            throw new \InvalidArgumentException('Maximum JSON content size must be a positive integer');
        }
    }

    public function getMaxJsonContentSize(): int
    {
        return $this->maxJsonContentSize;
    }

    public function toCurrent(): CurrentJsonRequestCheck
    {
        return new CurrentJsonRequestCheck($this->maxJsonContentSize);
    }
}
