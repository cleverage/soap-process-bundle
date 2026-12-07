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

use CleverAge\SoapProcessBundle\Transformer\RequestTransformer;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set(RequestTransformer::class)
        ->args([
            service('cleverage_soap_process.registry.client'),
        ])
        // The code is the one returned by RequestTransformer::getCode(): the transformer is loaded lazily
        ->tag('cleverage.transformer', ['code' => 'soap_request']);
};
