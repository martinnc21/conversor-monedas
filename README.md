# API REST de conversión de monedas (CLP → USD)

API desarrollada con **Laravel** que convierte pesos chilenos (CLP) a dólares estadounidenses (USD)
usando una tasa fija de **$950 CLP por USD** (solo para fines de la actividad). No usa base de datos
para la conversión ni consume APIs externas.

## Requisitos

- PHP 8.2 o superior
- Composer

## Instalación y ejecución

```bash
git clone <URL-DEL-REPOSITORIO>
cd conversor-monedas

composer install
cp .env.example .env        # En Windows PowerShell: copy .env.example .env
php artisan key:generate

php artisan serve
```

La API quedará disponible en `http://localhost:8000`.

## Estructura relevante

- `routes/api.php`: definición de rutas.
- `app/Http/Controllers/ExchangeController.php`: lógica, validaciones y respuestas JSON.

## Endpoints

### GET `/api/exchange-rate`

Retorna la tasa de cambio utilizada.

**Respuesta (200):**

```json
{
    "success": true,
    "from": "CLP",
    "to": "USD",
    "exchange_rate": 950
}
```

### POST `/api/convert`

Convierte un monto en CLP a USD, redondeado a 2 decimales.

**Headers:** `Content-Type: application/json`, `Accept: application/json`

**Body:**

```json
{
    "amount": 19000
}
```

**Respuesta exitosa (200):**

```json
{
    "success": true,
    "amount_clp": 19000,
    "amount_usd": 20,
    "exchange_rate": 950
}
```

**Respuesta de error (422):**

```json
{
    "success": false,
    "message": "El monto debe ser mayor a cero."
}
```

### Validaciones

| Regla | Mensaje |
|-------|---------|
| Campo obligatorio | El monto es obligatorio. |
| Debe ser numérico | El monto debe ser numérico. |
| Debe ser entero | El monto debe ser un número entero de pesos chilenos. |
| Mayor a cero | El monto debe ser mayor a cero. |
| Máximo 100.000.000 | El monto no puede superar los $100.000.000 CLP. |

## Casos de prueba

| Monto | Resultado | HTTP |
|-------|-----------|------|
| `19000` | 20 USD | 200 |
| `1000` | 1,05 USD | 200 |
| `950` | 1 USD | 200 |
| `0` | Error de validación | 422 |
| `-5000` | Error de validación | 422 |
| `"hola"` | Error de validación | 422 |
| `1500.50` | Error de validación | 422 |
| `100000001` | Error de validación | 422 |
| Campo ausente | Error de validación | 422 |

Ejemplo con curl:

```bash
curl -X POST http://localhost:8000/api/convert \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"amount": 19000}'
```
