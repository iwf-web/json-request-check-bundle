<?php

/**
 * JSON Request Check Bundle
 *
 * @package   JsonRequestCheckBundle
 * @author    IWF Web Solutions <web-solutions@iwf.ch>
 * @copyright Copyright (c) 2024-2026 IWF Web Solutions <web-solutions@iwf.ch>
 * @license   https://github.com/iwf-web/json-request-check-bundle/blob/main/LICENSE.txt MIT License
 * @link      https://github.com/iwf-web/json-request-check-bundle
 */

namespace IWFWeb\JsonRequestCheckBundle\Attribute;

// TODO: Nothing reads this attribute, make the priority work or remove it in v2.0
#[\Attribute(\Attribute::TARGET_CLASS)]
readonly class JsonRequestChecker
{
    public function __construct(private int $priority = 0) {}

    public function getPriority(): int
    {
        return $this->priority;
    }
}
