# AppBancaria

Aplicación web hecha con Laravel que simula un banco online sencillo. Los clientes pueden abrir cuentas, consultar su saldo y el historial de movimientos, y enviar transferencias estilo Bizum a otras cuentas. Los administradores disponen de un panel de gestión para clientes, cuentas, tipos de cuenta y transferencias.

## Funcionalidades

### Portal del cliente

- Registro (crea un `User` y un perfil `Client` vinculado con DNI, fecha de nacimiento y teléfono) e inicio de sesión con Laravel Breeze
- Apertura de cuentas bancarias de uno de los tres tipos: Estalvi (Ahorro), Corrent (Corriente) e Inversions (Inversiones)
- Cada cuenta recibe un IBAN español único generado automáticamente
- Consulta del detalle de la cuenta y de todo su historial de movimientos
- Eliminación de una cuenta (solo permitida cuando su saldo es 0)
- Envío de un Bizum a otra cuenta mediante su IBAN, con validación de saldo y de titularidad
- Cada transferencia se ejecuta dentro de una transacción de base de datos, de modo que nunca se registra un cargo sin su abono correspondiente

### Panel de administración

- Protegido por el middleware `isAdmin`, bajo el prefijo `/admin`
- Gestión de clientes, cuentas y tipos de cuenta (ver, editar y eliminar)
- Consulta y eliminación de los registros de transferencias Bizum

## Tecnologías

- [Laravel 12](https://laravel.com/) (PHP 8.2+)
- [Laravel Breeze](https://laravel.com/docs/starter-kits#breeze) para la autenticación (variante con Bootstrap UI)
- MySQL
- Bootstrap 5 (CDN) + [Vite](https://vitejs.dev/)

## Modelo de datos

| Modelo          | Descripción                                                                    |
| --------------- | ------------------------------------------------------------------------------ |
| `User`          | Credenciales de acceso, compartidas por los clientes y el administrador        |
| `Client`        | Perfil personal vinculado 1:1 a un `User` (DNI, fecha de nacimiento, teléfono) |
| `TipusCompte`   | Catálogo de tipos de cuenta (Estalvi, Corrent, Inversions)                     |
| `Compte`        | Una cuenta bancaria: IBAN, alias, saldo, cliente titular y tipo de cuenta      |
| `RegistreBizum` | Registro de una transferencia entre una cuenta de origen y una de destino      |

## Instalación en local

Requisitos: PHP 8.2+, Composer, Node.js, MySQL.

```bash
git clone <url-de-este-repositorio>
cd appBancaria

composer install
npm install

cp .env.example .env
php artisan key:generate

# primero crea la base de datos "appbancaria" en MySQL y después:
php artisan migrate --seed

npm run build
php artisan serve
```

Esto crea los tres tipos de cuenta y un usuario administrador:

| Rol   | Email             | Contraseña  |
| ----- | ----------------- | ----------- |
| Admin | `admin@admin.cat` | `admin1234` |

Para probar la parte de cliente (creación de cuentas, transferencias, historial de movimientos), regístrate con una cuenta normal desde `/register`.

La aplicación estará disponible en `http://localhost:8000`.

## Licencia

Este proyecto es software de código abierto. El [framework Laravel](https://laravel.com) en el que se basa está licenciado bajo la [licencia MIT](https://opensource.org/licenses/MIT).
