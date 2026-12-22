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

namespace IWFWeb\JsonRequestCheckBundle\DependencyInjection;

use IWF\JsonRequestCheckBundle\Attribute\JsonRequestCheck as LegacyJsonRequestCheck;
use IWFWeb\JsonRequestCheckBundle\Attribute\JsonRequestCheck;
use IWFWeb\JsonRequestCheckBundle\Check\JsonRequestCheckerInterface;
use IWFWeb\JsonRequestCheckBundle\DependencyInjection\Compiler\MaxContentLengthValuePass;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

class IWFJsonRequestCheckExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();

        /** @var array{default_max_content_length: int} $config */
        $config = $this->processConfiguration($configuration, $configs);

        $loader = new YamlFileLoader($container, new FileLocator(__DIR__.'/../Resources/config'));
        $loader->load('services.yaml');

        $container->setParameter('iwf_json_request_check.default_max_content_length', $config['default_max_content_length']);

        $container
            ->registerForAutoconfiguration(JsonRequestCheckerInterface::class)
            ->addTag('iwf.jsonRequestChecker')
        ;

        // Symfony does not tag every controller, for example one without AbstractController or #[AsController].
        // TODO: Remove LegacyJsonRequestCheck in v2.0
        foreach ([JsonRequestCheck::class, LegacyJsonRequestCheck::class] as $attributeClass) {
            $container->registerAttributeForAutoconfiguration(
                $attributeClass,
                // With \Reflector, which PHPStan expects, Symfony fails on an attribute that is on the class by mistake.
                static function (ChildDefinition $definition, JsonRequestCheck|LegacyJsonRequestCheck $attribute, \ReflectionMethod $method): void { // @phpstan-ignore argument.type
                    $definition->addTag(MaxContentLengthValuePass::CONTROLLER_TAG);
                },
            );
        }
    }
}
