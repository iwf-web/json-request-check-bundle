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

namespace IWF\JsonRequestCheckBundle;

use IWFWeb\JsonRequestCheckBundle\IWFWebJsonRequestCheckBundle;

trigger_deprecation(
    'iwf-web/json-request-check-bundle',
    '1.2',
    'The "%s" class is deprecated, use "%s" instead.',
    IWFJsonRequestCheckBundle::class,
    IWFWebJsonRequestCheckBundle::class,
);

/**
 * A class of its own, because Symfony derives the bundle name from it: "@IWFJsonRequestCheckBundle/..." and
 * Kernel::getBundle() keep working, and both classes can be registered at the same time.
 *
 * @deprecated since 1.2, use {@see IWFWebJsonRequestCheckBundle} instead
 */
class IWFJsonRequestCheckBundle extends IWFWebJsonRequestCheckBundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__).'/src';
    }
}
