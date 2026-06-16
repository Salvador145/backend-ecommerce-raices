# Swagger/OpenAPI

Este proyecto usa una estructura modular para crecer por dominios.

## Archivo raiz

- `docs/swagger/openapi.yaml`

## Modulo actual

- `docs/swagger/paths/auth/register.yaml`
- `docs/swagger/paths/auth/login.yaml`
- `docs/swagger/paths/auth/logout.yaml`
- `docs/swagger/paths/auth/refresh-token.yaml`
- `docs/swagger/paths/auth/user.yaml`

## Como agregar mas modulos

1. Crea archivos por endpoint en `docs/swagger/paths/<modulo>/`.
2. Registra cada path en `docs/swagger/openapi.yaml` dentro de `paths:` con `$ref`.
3. Reutiliza o agrega esquemas en `components.schemas`.
4. Usa `security` por endpoint para marcar rutas protegidas.

## Como probar rapido

1. Abre https://editor.swagger.io/
2. Copia el contenido de `docs/swagger/openapi.yaml`
3. Importa tambien los archivos referenciados o usa una herramienta local que soporte `$ref` externos.

Sugerencia: cuando crezcan los modulos, puedes montar Swagger UI en Laravel y apuntar al archivo raiz.
