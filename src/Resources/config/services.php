<?php declare(strict_types=1);

use Act\QuoteDocument\Renderer\QuoteRenderer;
use Doctrine\DBAL\Connection;
use Shopware\Core\Checkout\Document\Service\DocumentConfigLoader;
use Shopware\Core\Checkout\Document\Service\DocumentFileRendererRegistry;
use Shopware\Core\System\NumberRange\ValueGenerator\AbstractNumberRangeValueGenerator;
use Shopware\Core\System\NumberRange\ValueGenerator\NumberRangeValueGeneratorInterface;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    // AbstractNumberRangeValueGenerator exists from Shopware 6.7.12.0 on, the interface is removed in 6.8.
    // Requiring the abstract service on an older 6.7 stops the whole container from building.
    $numberRangeValueGenerator = class_exists(AbstractNumberRangeValueGenerator::class)
        ? AbstractNumberRangeValueGenerator::class
        : NumberRangeValueGeneratorInterface::class;

    $services->set(QuoteRenderer::class)
        ->args([
            service('order.repository'),
            service(DocumentConfigLoader::class),
            service($numberRangeValueGenerator),
            service(Connection::class),
            service(DocumentFileRendererRegistry::class),
            service(SystemConfigService::class),
        ])
        ->tag('document.renderer');
};
