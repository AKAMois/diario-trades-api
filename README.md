# Diario de Trades API

API REST en Laravel para registrar operaciones de trading forex. Es el backend de la app [calculadora-lotes](https://github.com/AKAMois/calculadora-lotes).

- **Demo del front:** [URL de tu GitHub Pages]
- **API (demo pública, datos de ejemplo):** https://diario-trades-api.wasmer.app/api/trades

## Tecnologías

Laravel · PHP 8.3 · MySQL (producción) · SQLite (tests) · Pest · GitHub Actions · Wasmer Edge

## Endpoints

| Método      | Ruta               | Descripción                                       |
| ----------- | ------------------ | ------------------------------------------------- |
| GET         | `/api/trades`      | Lista los trades, del más reciente al más antiguo |
| POST        | `/api/trades`      | Crea un trade                                     |
| GET         | `/api/trades/{id}` | Muestra un trade                                  |
| PUT / PATCH | `/api/trades/{id}` | Edita un trade                                    |
| DELETE      | `/api/trades/{id}` | Borra un trade                                    |

Campos de un trade: `par`, `entrada` y `fecha` son obligatorios. Opcionales: `direccion` (`buy` o `sell`), `lote`, `stop_loss`, `take_profit`, `salida`, `resultado`, `rr`, `notas`.

## Ejemplo

```bash
curl -X POST https://diario-trades-api.wasmer.app/api/trades \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"par":"EURUSD","entrada":1.1,"fecha":"2026-12-17"}'
```

## Ejecutar en local

```bash
git clone https://github.com/AKAMois/diario-trades-api.git
cd diario-trades-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Tests

```bash
./vendor/bin/pest
```

Los tests (Pest) cubren crear, listar, mostrar, actualizar, borrar y la validación. Se ejecutan automáticamente con GitHub Actions en cada push.

## Próximas mejoras

- Editar trades desde el front
- Filtrar por fechas (hoy, último mes, mes concreto)
- Login con Laravel Sanctum
