# PHP en Práctica — BitMed.Dev

Colección de desafíos de programación en **PHP** resueltos paso a paso, con
foco en buenas prácticas modernas: hashing seguro de contraseñas con
`password_hash()`, programación orientada a objetos (POO) y consumo de
endpoints JSON desde el navegador con la **Fetch API**.

Cada desafío vive en su propia carpeta con una solución completa y
autocontenida, lista para levantar y probar.

## Desafíos

| # | Carpeta | Descripción |
|---|---------|-------------|
| 01 | [`desafio-01-portero-digital`](desafio-01-portero-digital) | Sistema de login con sesiones y verificación segura de contraseñas usando `password_hash()` / `password_verify()`. Una clase `Portero` corta el acceso a la zona protegida. |
| 02 | [`desafio-02-anotador-combos`](desafio-02-anotador-combos) | Anotador de pedidos: una clase `Pedido` calcula subtotales y total a partir de un catálogo, expuesta como API JSON y consumida desde el front con `fetch()`. |

## Requisitos

- **PHP 8.0 o superior** (se usan tipos de propiedades en constructor, `match`, tipos de unión, etc.).
- No requiere dependencias externas ni base de datos.

Verificá tu versión con:

```bash
php -v
```

## Cómo levantar un desafío

Cada carpeta es independiente. Entrá a la carpeta del desafío y levantá el
servidor embebido de PHP:

```bash
cd desafio-01-portero-digital
php -S localhost:8000
```

Después abrí <http://localhost:8000> en el navegador.

Para el desafío 01, las credenciales de prueba son:

- usuario `admin` / contraseña `bitmed2026`
- usuario `diego` / contraseña `sanmartin`

Para probar el desafío 02, repetí el mismo procedimiento dentro de
`desafio-02-anotador-combos`.

## Autor

**Diego Godoy Torres** — fundador de **BitMed Estudio**.
San Martín, Mendoza, Argentina.

## Sobre el contenido

Todo el código de este repositorio es **contenido original** creado para el
curso **"PHP en Práctica"** de **BitMed.Dev**. Los desafíos fueron diseñados
y resueltos desde cero. Se distribuye bajo licencia MIT (ver
[`LICENSE`](LICENSE)).
