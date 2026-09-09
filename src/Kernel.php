<?php

namespace App;

use App\DependencyInjection\Compiler\RemoveEntityNamespaceAliasesPass;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

class Kernel extends BaseKernel
{
    use MicroKernelTrait { configureContainer as baseConfigureContainer; }

    private function configureContainer(ContainerConfigurator $container, LoaderInterface $loader, ContainerBuilder $builder): void
    {
        $this->baseConfigureContainer($container, $loader, $builder);
        $builder->registerExtension(new AppExtension());
    }
    protected function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass(
            new RemoveEntityNamespaceAliasesPass(),
            PassConfig::TYPE_BEFORE_REMOVING,
        );
    }
}
