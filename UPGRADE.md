Upgrade Guide
=============

## v4.0

### PHP, Symfony and ProcessBundle versions

PHP 8.2 and Symfony 6.4 are no longer supported: upgrade to PHP 8.3 or later, to Symfony 7.4 or 8.x and to
`cleverage/process-bundle` 6 (see its `UPGRADE.md`) before installing v4.0 (Composer keeps the bundle on v3
otherwise).

`RequestTransformer::getCode()` is removed, without prior deprecation (`TransformerInterface::getCode()` is removed by
`cleverage/process-bundle` 6): remove the calls to it, the code of the transformer is `soap_request`.

### Removal of the code deprecated in 3.x

The deprecations of 3.x are removed: fix the `Since cleverage/soap-process-bundle 3.x` notices of your logs before
upgrading.

#### Configuration key

A key under `cleverage_soap_process` is rejected (it was ignored with a deprecation since 3.3): `cache:clear` fails
with `Unrecognized option "foo" under "cleverage_soap_process"`. The bundle has no configuration: remove the key
(`cleverage_soap_process: ~` is still accepted).

#### Tasks, transformer and service container

The task and the transformer are private services and their former ids are removed (deprecated aliases since 3.3):

| Removed service id                           | Class                | Code           |
|----------------------------------------------|----------------------|----------------|
| `cleverage_soap_process.task.request`        | `RequestTask`        | `soap_request` |
| `cleverage_soap_process.transformer.request` | `RequestTransformer` | `soap_request` |

Reference them by their code in the processes (`task: soap_request`, the `soap_request` transformer).
`$container->get(RequestTask::class)` fails: use dependency injection, or in a functional test the test container
(`static::getContainer()->get()`). The `cleverage_soap_process.registry.client` service and its
`CleverAge\SoapProcessBundle\Registry\ClientRegistry` alias are kept.

#### Client registry

The `code` of the clients is required (registering a client without code is deprecated since 3.3):

- a service tagged `cleverage.soap.client` without a `code` attribute fails the container compilation with
  `The "<id>" SOAP client service (<class>) is tagged "cleverage.soap.client" without a "code" attribute`: declare its
  code (the one returned by `getCode()`) with the `#[AsSoapClient(code: 'my_client')]` attribute or the `code`
  attribute of its tag (`{ name: cleverage.soap.client, code: my_client }`). An abstract definition tagged without
  `code` is skipped, with a `code` it fails the compilation: tag its child definitions instead;
- `ClientRegistry::addClient()` is removed (deprecated since 3.3): tag the client services instead;
- the service locator is a required argument of the `ClientRegistry` constructor. In your tests, build the registry
  with a locator: `new ClientRegistry(new ServiceLocator(['my_client' => static fn () => new MyClient(...)]))`.

#### Final classes

`RequestTask`, `RequestTransformer`, `ClientRegistry` and `CleverAgeSoapProcessBundle` are `final` (`@final since
3.3`): a class extending one of them fails with `Class ... cannot extend final class ...`, and PHPUnit can no longer
create a mock or a stub of them. Write your own task (extending `AbstractConfigurableTask`) or transformer instead, and
build the real classes in your tests. `Client` and the exceptions stay open.

## v3.5

### Log levels of the client

The `Client` logs each call at `debug` level (was `notice`) and a failed call at `error` level (was `alert`): adapt a log
handler or an alerting that relied on these levels.

## v3.4

### `RequestTransformer` service

`CleverAge\SoapProcessBundle\Transformer\RequestTransformer` is a private service again, as in 3.2 (3.3 made it public
by mistake, with a deprecation notice on a direct access). Fetching it from the service container fails: use the
`soap_request` transformer code, or inject it.

## v3.3

Unless stated otherwise, the deprecations below trigger a notice (`Since cleverage/soap-process-bundle 3.3: ...`) and
will be removed in 4.0.

### Process bundle 5.4

`cleverage/process-bundle` `^5.4` is required: follow its
[upgrade guide](https://github.com/cleverage/process-bundle/blob/main/UPGRADE.md#v54).

### Configuration key

The configuration key of the bundle is `cleverage_soap_process`: `clever_age_soap_process` is no longer recognized.
The bundle has no configuration, so remove the key: configuring one under `cleverage_soap_process` is deprecated (the
keys were ignored), it will be rejected in 4.0.

### Task code and service ids

Reference the task by its code instead of its service:

```yaml
tasks:
    request:
        # Before (deprecated)
        service: '@CleverAge\SoapProcessBundle\Task\RequestTask'
        # After
        task: soap_request
```

| Former service id (deprecated alias)         | Class                | Code           |
|----------------------------------------------|----------------------|----------------|
| `cleverage_soap_process.task.request`        | `RequestTask`        | `soap_request` |
| `cleverage_soap_process.transformer.request` | `RequestTransformer` | `soap_request` |

The service id of the task and the transformer is their class name. Fetching the task from the service container
(`$container->get()`) is deprecated: it will be private in 4.0 (the transformer is private, as before).

### Client codes

Registering a client without code is deprecated: declare its code (the one returned by `getCode()`) with the
`#[AsSoapClient(code: 'my_client')]` attribute or the `code` attribute of the `cleverage.soap.client` tag, so that it
is only instantiated when used. `ClientRegistry::addClient()` is deprecated.

```yaml
# config/services.yaml
App\Soap\MyClient:
    tags: [{ name: cleverage.soap.client, code: my_client }]
```

### Final classes

`RequestTask`, `RequestTransformer`, `ClientRegistry` and `CleverAgeSoapProcessBundle` are marked `@final`, they will
be `final` in 4.0 (extending them triggers a deprecation with the Symfony `DebugClassLoader`). `Client` and
`MissingClientException` stay open. `CleverAgeSoapProcessExtension` and `RegisterClientsPass` are `@internal`.

### Exceptions

The bundle throws exceptions implementing `ProcessExceptionInterface` of the process bundle, extending the SPL
exceptions thrown before: existing `catch` blocks keep working.

## v3.0

### PHP, Symfony and ProcessBundle versions

PHP 8.1 and Symfony 7.3 are no longer supported: upgrade to PHP 8.2 or later, to Symfony 6.4, 7.4 or 8.x and to
`cleverage/process-bundle` 5 (see its `UPGRADE.md`) before installing v3.0 (Composer keeps the bundle on v2
otherwise). There is no other change for the applications.
