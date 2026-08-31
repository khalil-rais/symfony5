<?php

namespace App;

use App\DependencyInjection\Compiler\RemoveEntityNamespaceAliasesPass;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    protected function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass(
            new RemoveEntityNamespaceAliasesPass(),
            PassConfig::TYPE_BEFORE_REMOVING,
        );
    }
}
