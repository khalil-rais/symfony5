<?php

namespace App\DependencyInjection\Compiler;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Short entity namespace aliases (e.g. "CmfRoutingBundle:Route") were removed in
 * doctrine/persistence 3, but CmfRoutingBundle still registers them, which makes
 * the entity manager throw as soon as it is built.
 */
final class RemoveEntityNamespaceAliasesPass implements CompilerPassInterface
{
    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasParameter('doctrine.entity_managers')) {
            return;
        }

        /** @var array<string, string> $entityManagers */
        $entityManagers = $container->getParameter('doctrine.entity_managers');

        foreach (array_keys($entityManagers) as $name) {
            $configurationId = sprintf('doctrine.orm.%s_configuration', $name);

            if (!$container->hasDefinition($configurationId)) {
                continue;
            }

            $definition = $container->getDefinition($configurationId);
            $definition->setMethodCalls(array_filter(
                $definition->getMethodCalls(),
                static fn (array $call): bool => 'addEntityNamespace' !== $call[0],
            ));
        }
    }
}
