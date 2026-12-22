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

use IWFWeb\JsonRequestCheckBundle\IWFJsonRequestCheckBundle;

trigger_deprecation(
    'iwf-web/json-request-check-bundle',
    '1.2',
    'The "%s" class is deprecated, use "%s" instead.',
    'IWF\JsonRequestCheckBundle\IWFJsonRequestCheckBundle',
    IWFJsonRequestCheckBundle::class,
);

class_alias(IWFJsonRequestCheckBundle::class, 'IWF\JsonRequestCheckBundle\IWFJsonRequestCheckBundle');
