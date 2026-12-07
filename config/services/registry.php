<?php

declare(strict_types=1);

/*
 * This file is part of the CleverAge/SoapProcessBundle package.
 *
 * Copyright (c) Clever-Age
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use CleverAge\SoapProcessBundle\Registry\ClientRegistry;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set('cleverage_soap_process.registry.client', ClientRegistry::class)
        ->private()
        ->args([
            null, // Service locator of the clients by code, see RegisterClientsPass
        ]);

    $services->alias(ClientRegistry::class, 'cleverage_soap_process.registry.client')
        ->private();
};
