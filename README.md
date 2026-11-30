# Conversor de monedas CLP → USD

Tarea 4 de Desarrollo Web. Es una API hecha con Laravel que convierte pesos chilenos a dólares.
Usa una tasa fija de 950 CLP por dólar, solo para esta actividad. No usa base de datos ni APIs externas.

## Cómo correrlo

Necesitas tener PHP (8.2 o más) y Composer instalados.

```bash
git clone https://github.com/martinnc21/conversor-monedas.git
cd conversor-monedas
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

En Windows PowerShell, en vez de `cp` usa `copy .env.example .env`.

Con eso la API queda en `http://localhost:8000`.

Las rutas están en `routes/api.php` y la lógica en `app/Http/Controllers/ExchangeController.php`.

## Endpoints

### GET /api/exchange-rate

Devuelve la tasa de cambio que se está usando.

```json
{
    "success": true,
    "from": "CLP",
    "to": "USD",
    "exchange_rate": 950
}
```

### POST /api/convert

Recibe un monto en pesos y devuelve el equivalente en dólares, redondeado a 2 decimales.
Hay que mandar el body en JSON y el header `Accept: application/json`.

Ejemplo de solicitud:

```json
{
    "amount": 19000
}
```

Respuesta (200):

```json
{
    "success": true,
    "amount_clp": 19000,
    "amount_usd": 20,
    "exchange_rate": 950
}
```

Si el monto no es válido responde con código 422 y un mensaje:

```json
{
    "success": false,
    "message": "El monto debe ser mayor a cero."
}
```

## Validaciones

El campo `amount` se valida en este orden, y se muestra el primer error que aparezca:

1. Es obligatorio: "El monto es obligatorio."
2. Debe ser numérico: "El monto debe ser numérico."
3. Debe ser entero: "El monto debe ser un número entero de pesos chilenos."
4. Debe ser mayor a cero: "El monto debe ser mayor a cero."
5. No puede superar los 100.000.000: "El monto no puede superar los $100.000.000 CLP."

## Pruebas

Probé los casos de la tarea con Thunder Client y dieron lo esperado:

- `19000` → 20 USD (200)
- `1000` → 1,05 USD (200)
- `950` → 1 USD (200)
- `0`, `-5000`, `"hola"`, `1500.50`, `100000001` y sin el campo `amount` → error de validación (422)

También se puede probar con curl:

```bash
curl -X POST http://localhost:8000/api/convert \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"amount": 19000}'
```
