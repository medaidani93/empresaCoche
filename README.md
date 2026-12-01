# Gestión de Concesionario de Coches (`empresaCoche`)

Aplicación web desarrollada con **Symfony** y **Doctrine ORM** para la gestión integral de un concesionario de vehículos, permitiendo administrar el catálogo de coches, gestionar el registro y autenticación de clientes, y generar contratos automáticos de compra y venta.

---

## Funcionalidades principales

* **Gestión de Vehículos (CRUD):**
  * Listado general de vehículos disponibles con visualización de imagen, marca, modelo y precio.
  * Creación, edición, consulta de detalles y eliminación de vehículos.
  * Subida y almacenamiento local de imágenes en `public/uploads/coches`.
* **Autenticación y Gestión de Clientes:**
  * Registro de nuevos usuarios (`User`), inicio de sesión y cierre de sesión mediante el componente de seguridad de Symfony.
  * Control de acceso mediante roles (`ROLE_USER`) para realizar operaciones de compra y venta.
* **Contratos de Compra y Venta (`Contract`):**
  * **Compra de vehículos:** Cualquier cliente autenticado puede comprar un vehículo del catálogo, registrándose automáticamente un contrato de tipo `Compra` con la fecha actual y sus datos.
  * **Venta de vehículos:** Los usuarios autenticados pueden publicar un vehículo para venderlo al concesionario, añadiéndolo al catálogo y generando automáticamente un contrato de tipo `Venta`.
  * Listado y gestión completa de los contratos registrados.

---

## Modelo de Datos (Entidades)

* **`Coche`:** Almacena la información de cada vehículo (marca, modelo, precio, imagen, etc.).
* **`User`:** Gestiona las credenciales y roles de los clientes registrados.
* **`Contract`:** Registra cada transacción realizada con los siguientes campos:
  * `id`: Identificador único del contrato.
  * `date`: Fecha y hora (`datetime`) en la que se formaliza la operación.
  * `tipo`: Tipo de operación (`Compra` o `Venta`).
  * `precio`: Importe de la transacción.
  * `coche`: Marca y modelo del vehículo implicado.
  * `cliente`: Identificador del usuario que realiza la operación.
  * `idClient`: ID del cliente asociado en la base de datos.

---

## Tecnologías utilizadas

* **Backend:** PHP 8 / Symfony 7
* **Base de datos:** MariaDB / MySQL con Doctrine ORM
* **Plantillas:** Twig
* **Entorno de desarrollo:** XAMPP (Windows)

---

## Instalación y puesta en marcha

1. **Clonar el repositorio:**
   ```bash
   git clone [https://github.com/medaidani93/empresaCoche.git](https://github.com/medaidani93/empresaCoche.git)
   cd empresaCoche
