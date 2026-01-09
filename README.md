# Guía de Instalación: OSPOS 3.3.9 (Edición Estabilizada)

Esta versión incluye parches críticos para la compatibilidad con **Node.js moderno**, **PHP 7.4** y despliegues en **Windows 7**.

---

## 1. Requisitos de Software

- **Servidor Web:** PHP 7.4.x (Indispensable para compatibilidad con CodeIgniter 3).
- **Base de Datos:** MySQL 5.7 o MariaDB 10.4.
- **Gestor de Dependencias:** Node.js (v12 o superior) y Composer.

---

## 2. Configuración de la Base de Datos

1. **Crear Esquema:** Crear una base de datos llamada `ospos_db` con cotejamiento `utf8_general_ci`.

2. **Importar Datos:** Ejecutar el script `database.sql` (asegúrate de usar la versión que contiene las filas de `version` `3.3.9` para evitar errores 500).

3. **Vincular Código:** Editar `application/config/database.php`:
   - `'hostname' => '127.0.0.1'`
   - `'username' => 'root'`
   - `'password' => ''` (o tu contraseña)
   - `'database' => 'ospos_db'`

---

## 3. Instalación de Dependencias (NPM)

Debido a la antigüedad de algunos paquetes, es **obligatorio** usar el flag de legado para evitar conflictos de versiones:

```bash
# Instalar dependencias sin bloqueos de versión
npm install --legacy-peer-deps
```

---

## 4. Compilación de la Interfaz (Grunt)

Si los botones o iconos aparecen desalineados, es porque falta generar los archivos minificados. Ejecuta el siguiente comando para reconstruir la carpeta `public/dist/`:

```bash
# Ejecutar compilación de activos (CSS y JS)
./node_modules/.bin/grunt
```

> **Nota:** El `Gruntfile.js` ya ha sido parcheado para usar **Terser** en lugar de Uglify, permitiendo procesar código JavaScript moderno (ES6).

---

## 5. Permisos de Carpeta (Solo Linux/macOS)

Para evitar errores de escritura al subir archivos o generar logs, ejecuta:

```bash
chmod -R 777 application/logs
chmod -R 777 application/cache
chmod -R 777 public/uploads
```

---

## 6. Puesta en Marcha

Inicia el servidor local desde la terminal en la raíz del proyecto:

```bash
php -S 0.0.0.0:8080 -t public
```

- **Acceso:** `http://localhost:8080`
- **Credenciales:** Usuario: `admin` | Clave: `pointofsale`

---

## Reporte de "Troubleshooting" (Para el Desarrollador)

| Problema | Causa | Solución Aplicada |
|----------|-------|-------------------|
| **Error 500 al Login** | El sistema no detecta la versión en la DB e intenta migrar. | Insertar `version = 3.3.9` en tabla `ospos_app_config`. |
| **Grunt no carga (Node)** | Falta de función `util.isRegExp` en Node > 14. | Parche manual (Polyfill) al inicio de `Gruntfile.js`. |
| **Fallo en Uglify** | Presencia de `const`/`let` en librerías JS. | Se reemplazó `grunt-contrib-uglify` por `grunt-terser`. |
| **Elementos encimados** | Falta de archivos `.min.css` en `public/dist`. | Ejecutar `grunt` para regenerar la carpeta `dist`. |

---

## Notas Adicionales

- Esta versión ha sido optimizada para entornos legacy y sistemas con restricciones de actualización.
- Se recomienda migrar a versiones más recientes de PHP y Node.js en producción cuando sea posible.
- Para soporte adicional, consulta la documentación oficial de OSPOS.