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

use IWFWeb\JsonRequestCheckBundle\Attribute\JsonRequestChecker;

trigger_deprecation(
    'iwf-web/json-request-check-bundle',
    '1.2',
    'The "%s" attribute is deprecated, use "%s" instead.',
    'IWF\JsonRequestCheckBundle\Attribute\JsonRequestChecker',
    JsonRequestChecker::class,
);

class_alias(JsonRequestChecker::class, 'IWF\JsonRequestCheckBundle\Attribute\JsonRequestChecker');
