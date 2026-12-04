Upgrade Guide
=============

## v4.0

### PHP, Symfony and ProcessBundle versions

PHP 8.2 and Symfony 6.4 are no longer supported: upgrade to PHP 8.3 or later, to Symfony 7.4 or 8.x and to
`cleverage/process-bundle` 6 (see its `UPGRADE.md`) before installing v4.0 (Composer keeps the bundle on v3
otherwise).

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
