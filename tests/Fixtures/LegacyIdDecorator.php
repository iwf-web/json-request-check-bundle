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

namespace IWFWeb\JsonRequestCheckBundle\Tests\Fixtures;

use IWF\JsonRequestCheckBundle\Provider\MaxContentLengthValueProvider;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;

#[AsDecorator(MaxContentLengthValueProvider::class)]
final readonly class LegacyIdDecorator extends MaxContentLengthValueProvider
{
    public function __construct()
    {
        parent::__construct([], 77);
    }
}
