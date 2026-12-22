# Laravel Route Policy

Autorización declarativa a nivel de recurso para Laravel.

Laravel Route Policy ayuda a aplicar control de acceso consistente con roles,
scopes, ownership, límites de tenant, contexto del recurso y políticas
extensibles, sin dejar la autorización dispersa en los controllers.

**Estado:** `0.1.0` incluye solo el núcleo agnóstico al framework
(principal, roles, scopes). Middleware, attributes, ownership y aislamiento de
tenant están en el roadmap; la API puede cambiar antes de `1.0`.

Este paquete **no autentica usuarios**. Responde si un principal ya
autenticado puede hacer una acción sobre un recurso.

La referencia completa está en [README.md](README.md).

## Instalación

```bash
composer require ericklabs/laravel-route-policy
```

Requiere PHP 8.2 o superior. El núcleo no tiene dependencias en runtime, así
que funciona en cualquier proyecto PHP además de Laravel. Todavía no hay
service provider, archivo de configuración ni migraciones que publicar: las
clases se usan directamente (ver el ejemplo en [README.md](README.md#current-core)).

Mientras el paquete esté en `0.x`, una versión menor puede traer cambios
incompatibles. La restricción `^0.1` que agrega Composer por defecto ya te
mantiene en `0.1.x`.

## Evaluación actual

```
principal
  → roles (ANY)
  → scopes (ALL)
```

Un principal ausente se niega. Una configuración inválida o un requisito de
recurso todavía no implementado falla cerrado: nunca se convierte en allow.
Si la política y el contexto declaran `resource`/`action` distintos, también
falla cerrado. `RoutePolicy` es compatible con `php artisan route:cache`.

## Instalación de desarrollo

```bash
composer install
composer test
composer analyse
composer format
```
