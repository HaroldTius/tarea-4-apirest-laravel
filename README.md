# Tarea 4: API REST de Conversión de Monedas (CLP a USD)

API REST desarrollada en Laravel para consultar la tasa de cambio actual y realizar conversiones de Pesos Chilenos (CLP) a Dólares Estadounidenses (USD).
El servicio utiliza una tasa fija de 950 CLP por USD y aplica validaciones estrictas sobre el formato y rango de los montos ingresados.

## Requisitos previos

- PHP 8.2 o superior
- Composer

## Instalación y ejecución local

1. Clonar el repositorio:
   ```bash
   git clone <url-del-repositorio>
   cd tarea_4_apirest
   ```

2. Instalar dependencias:
   ```bash
   composer install
   ```

3. Configurar el archivo de entorno:
   ```bash
   cp .env.example .env
   ```

4. Generar la clave de la aplicación:
   ```bash
   php artisan key:generate
   ```

5. Iniciar el servidor de desarrollo:
   ```bash
   php artisan serve
   ```
   La API quedará accesible en `http://127.0.0.1:8000`.

## Documentación de endpoints

### 1. Obtener tasa de cambio

- **Método:** `GET`
- **Ruta:** `/api/exchange-rate`
- **Cabeceras:** `Accept: application/json`

#### Respuesta exitosa (HTTP 200)
```json
{
  "success": true,
  "exchange_rate": 950
}
```

---

### 2. Convertir CLP a USD

- **Método:** `POST`
- **Ruta:** `/api/convert`
- **Cabeceras:**
  - `Content-Type: application/json`
  - `Accept: application/json`
- **Cuerpo:**
  ```json
  {
    "amount": 19000
  }
  ```

#### Reglas de validación
- `amount` es obligatorio y no puede ser nulo.
- Debe ser estrictamente un número entero en pesos chilenos (sin decimales ni cadenas de texto).
- Debe ser mayor a 0.
- No puede superar 100000000.

#### Respuestas exitosas (HTTP 200)

Ejemplo con monto exacto (19000 CLP):
```json
{
  "success": true,
  "amount_clp": 19000,
  "amount_usd": 20,
  "exchange_rate": 950
}
```

Ejemplo con redondeo a dos decimales (1000 CLP):
```json
{
  "success": true,
  "amount_clp": 1000,
  "amount_usd": 1.05,
  "exchange_rate": 950
}
```

#### Respuestas de error de validación (HTTP 422)

Campo ausente o nulo:
```json
{
  "success": false,
  "message": "El campo amount es obligatorio y no puede ser nulo."
}
```

Monto menor o igual a cero:
```json
{
  "success": false,
  "message": "El campo amount debe ser un número entero mayor a cero."
}
```

Valor no entero o string:
```json
{
  "success": false,
  "message": "El campo amount debe ser un número entero de pesos chilenos sin decimales."
}
```

Monto superior al límite permitido:
```json
{
  "success": false,
  "message": "El campo amount no puede superar 100000000."
}
```
