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

namespace IWFWeb\JsonRequestCheckBundle\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Applies what an app defines, aliases or decorates under a service ID from before 1.2 to the current ID.
 *
 * TODO: Remove in v2.0
 */
final class LegacyServiceIdsPass implements CompilerPassInterface
{
    private const LEGACY_PREFIX = 'IWF\JsonRequestCheckBundle\\';
    private const PREFIX = 'IWFWeb\JsonRequestCheckBundle\\';

    public function process(ContainerBuilder $container): void
    {
        foreach ($container->getDefinitions() as $id => $definition) {
            $id = (string) $id; // PHP turns numeric IDs into integers

            /** @var null|array{0: string, 1: null|string, 2: int, 3?: int} $decorated */
            $decorated = $definition->getDecoratedService();
            $currentDecoratedId = $decorated === null ? null : $this->getCurrentId($container, $decorated[0]);

            if ($decorated !== null && $currentDecoratedId !== null) {
                $this->triggerDeprecation('Decorating', $decorated[0], $currentDecoratedId);
                $definition->setDecoratedService($currentDecoratedId, $decorated[1], $decorated[2], $decorated[3] ?? ContainerBuilder::EXCEPTION_ON_INVALID_REFERENCE);
            }

            $currentId = $this->getCurrentId($container, $id);

            if ($currentId !== null) {
                $this->triggerDeprecation('Replacing', $id, $currentId);
                $container->setDefinition($currentId, $definition);
                $container->setAlias($id, $currentId)->setPublic($definition->isPublic());
            }
        }

        foreach ($container->getAliases() as $id => $alias) {
            $id = (string) $id;
            $currentId = $this->getCurrentId($container, $id);

            if ($currentId !== null && !\in_array((string) $alias, [$currentId, $this->getAliasTarget($container, $currentId)], true)) {
                $this->triggerDeprecation('Replacing', $id, $currentId);
                $container->setAlias($currentId, $alias);
            }
        }
    }

    private function getCurrentId(ContainerBuilder $container, string $id): ?string
    {
        if (!str_starts_with($id, self::LEGACY_PREFIX)) {
            return null;
        }

        $currentId = self::PREFIX.substr($id, \strlen(self::LEGACY_PREFIX));

        return $container->has($currentId) ? $currentId : null;
    }

    private function getAliasTarget(ContainerBuilder $container, string $id): ?string
    {
        return $container->hasAlias($id) ? (string) $container->getAlias($id) : null;
    }

    private function triggerDeprecation(string $action, string $id, string $currentId): void
    {
        trigger_deprecation('iwf-web/json-request-check-bundle', '1.2', '%s the "%s" service is deprecated, use "%s" instead.', $action, $id, $currentId);
    }
}
