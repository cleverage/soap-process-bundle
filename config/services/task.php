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

use CleverAge\SoapProcessBundle\Task\RequestTask;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set(RequestTask::class)
        ->share(false)
        ->args([
            service('logger'),
            service('cleverage_soap_process.registry.client'),
        ])
        ->tag('cleverage.task', ['code' => 'soap_request'])
        ->tag('monolog.logger', ['channel' => 'cleverage_process_task']);
};
