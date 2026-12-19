<?php

namespace Wexample\SymfonyRemotePdfFactory\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Wexample\SymfonyHelpers\DependencyInjection\AbstractWexampleSymfonyExtension;
use Wexample\SymfonyRemote\Helper\ClientOptionsConfigHelper;
use Wexample\SymfonyRemotePdfFactory\Service\PdfFactoryClient;

class WexampleSymfonyRemotePdfFactoryExtension extends AbstractWexampleSymfonyExtension
{
    public function load(
        array $configs,
        ContainerBuilder $container
    ): void {
        $config = $this->processConfiguration(new Configuration(), $configs);
        $container->setParameter('wexample_symfony_remote_pdf_factory.url', $config['url']);

        $this->loadConfig(
            __DIR__,
            $container
        );

        $container->getDefinition(PdfFactoryClient::class)
            ->setArgument('$options', ClientOptionsConfigHelper::createDefinition($config['options']));
    }
}
