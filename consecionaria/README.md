# DRIVE MOTORS — Sistema de concesionaria

Sistema full stack en PHP 8+ + MySQL/MariaDB, pensado para hosting compartido como InfinityFree.

## 1. Crear la base
1. Cree una base MySQL desde el panel de InfinityFree.
2. Abra phpMyAdmin.
3. Importe `database/database.sql`.

## 2. Configurar conexión
Edite `config/database.php` y coloque las credenciales entregadas por InfinityFree:
- DB_HOST
- DB_NAME
- DB_USER
- DB_PASS

No use `localhost` en producción si InfinityFree le entrega otro host.

## 3. Subir a InfinityFree
Suba todo el contenido del proyecto dentro de `/htdocs/`. Mantenga la estructura de carpetas.

## 4. SSL
Active HTTPS/SSL desde el panel del hosting. El `.htaccess` fuerza HTTPS cuando el servidor lo permite.

## 5. Administrador DEMO
- Email: `admin@drivemotors.demo`
- Contraseña: `Demo2026!`

Cambie estas credenciales antes de presentar el sistema como producción.

## 6. Funciones
- Home premium y responsive
- Catálogo con filtros
- URL amigable por vehículo
- Galería y múltiples imágenes
- Especificaciones y equipamiento desde DB
- Simulador de financiación
- WhatsApp personalizado
- Permutas/tasaciones
- Contacto
- Panel administrativo
- CRUD de vehículos
- Gestión de estados y destacados
- Mensajes y tasaciones
- Configuración de empresa
- CSRF + PDO prepared statements + password_hash/password_verify
- Validación MIME/tamaño de imágenes
- Meta/OG/canonical y favicon

## 7. Imágenes
La carga permite JPG, PNG y WebP, hasta 5 MB por archivo. Las imágenes se guardan en `uploads/vehiculos/`.

## 8. URLs
La reescritura principal permite URLs como:
`/vehiculos/toyota-corolla-xei-2022`

## 9. Datos iniciales
Los 12 vehículos incluidos son datos iniciales de ejemplo. Desde el panel administrativo puede actualizar precios, fotografías, teléfonos, textos y stock.

## 10. Diseño y experiencia (actualización)
- **Vista rápida:** cada tarjeta de vehículo tiene un botón "VISTA RÁPIDA" que abre una ventana emergente con ficha técnica, equipamiento y WhatsApp, sin salir del catálogo.
- **Imágenes:** si un vehículo todavía no tiene fotos cargadas, el sistema genera automáticamente una imagen de reemplazo (SVG con silueta de auto y marca/modelo) en vez de mostrar un ícono roto. Apenas se suban fotos reales desde el panel, se muestran esas.
- **Animaciones:** aparición progresiva de secciones al hacer scroll, hover en tarjetas con zoom de imagen, botón de vista rápida deslizante, franjas de velocidad animadas en el hero y el login.
- **Formularios:** contacto, permutas y login usan un estilo de etiqueta flotante con íconos, más fácil de leer y de completar en el celular.
- **Vehículos similares:** la ficha de cada auto ahora sugiere 3 unidades relacionadas (misma marca o tipo) al pie de la página.
- Tipografía: Oswald (títulos, estilo automotriz) + Inter (texto), cargadas desde Google Fonts — requiere conexión a internet del visitante (normal en cualquier sitio real).
