# Laravel Route Policy

Autorización declarativa a nivel de recurso para Laravel.

Laravel Route Policy ayuda a aplicar control de acceso consistente con roles,
scopes, ownership, límites de tenant, contexto del recurso y políticas
extensibles, sin dejar la autorización dispersa en los controllers.

**Estado:** el evaluador de claims (principal, roles, scopes) está en
`feat/core-policy-evaluator`. Middleware, attributes, ownership y aislamiento
de tenant llegan en PRs posteriores.

Este paquete **no autentica usuarios**. Responde si un principal ya
autenticado puede hacer una acción sobre un recurso.

La referencia completa está en [README.md](README.md).

## Evaluación actual

```
principal
  → roles (ANY)
  → scopes (ALL)
```

Un principal ausente se niega. Una configuración inválida o un requisito de
recurso todavía no implementado falla cerrado: nunca se convierte en allow.

## Instalación de desarrollo

```bash
composer install
composer test
composer analyse
composer format
```
