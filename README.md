<p align="center"> <img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=6,11,20&height=220&section=header&text=E-commerce%20%2B%202FA&fontSize=52&fontColor=ffffff&animation=fadeIn&fontAlignY=36" alt="Banner E-commerce + 2FA" /> </p> <p align="center"> <a href="https://git.io/typing-svg"> <img src="https://readme-typing-svg.demolab.com?font=Fira+Code&size=22&duration=3000&pause=900&color=7C3AED&center=true&vCenter=true&width=760&lines=Mini+Proyecto+3+%C2%B7+Unidad+3;E-commerce+con+autenticaci%C3%B3n+en+dos+pasos;Laravel+12+%2B+SQLite+%2B+Policies+%2B+Dashboard" alt="Animación de texto" /> </a> </p> <p align="center"> <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white" /> <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" /> <img src="https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white" /> <img src="https://img.shields.io/badge/Estado-En%20desarrollo-7C3AED?style=for-the-badge" /> </p>
🎯 Sobre el proyecto

Este repositorio es el Mini Proyecto 3 de la Unidad 3 de la materia Programación Web Avanzada. Es una tienda en línea construida con Laravel 12, en la que los usuarios se registran, inician sesión con verificación en dos pasos (2FA) y realizan compras y ventas según su rol.

El objetivo es demostrar, en un proyecto completo, los temas de la unidad:

Tema	Qué se implementa
🔐 Autenticación 2FA	Código de 6 dígitos que caduca en 5 minutos, guardado con Hash::make
🛡️ Policies	Permisos por rol para usuarios, productos, categorías y ventas
📁 Manejo de archivos	Disco público para imágenes y disco privado para comprobantes
✉️ Notificaciones	Correos de venta validada, enviados al log con MAIL_MAILER=log
📊 Dashboard	Totales y consultas con relaciones Eloquent (belongsTo, hasMany, belongsToMany, hasManyThrough)
🌱 Seeders	Datos de prueba para poder probar todo el sistema
📝 Bitácoras	Cada intento de login queda registrado en laravel.log
🧩 CRUDs y validaciones	Productos, categorías y usuarios, con FormRequest y mensajes en español
✨ Funcionalidades
🔑 Inicio de sesión con código de verificación (2FA)
👥 Tres roles: administrador, gerente y cliente
🛍️ Catálogo de productos con imágenes y categorías
🧾 Compra con comprobante protegido, que solo ven el comprador, el vendedor o el gerente
✅ Validación de ventas por parte del gerente, con correos al vendedor y al comprador
📈 Dashboard administrativo con estadísticas
👥 Roles y permisos
Acción	🛡️ Administrador	🧑‍💼 Gerente	🛒 Cliente
Ver Dashboard	✅	❌	❌
Gestionar usuarios	✅	Solo clientes	❌
Crear productos y categorías	❌	❌	✅
Validar ventas	❌	✅	❌
Comprar y ver sus compras	✅	✅	✅
🧰 Tecnologías
Backend: Laravel 12, PHP 8.2
Base de datos: SQLite
Vistas: Blade
Correo: MAIL_MAILER=log (los correos se guardan en storage/logs/laravel.log)
🚀 Instalación

Requisitos: PHP 8.2+, Composer y Git.

bash
# 1. Clonar el repositorio
git clone https://github.com/AXEL3080/-MINI-PROYECTO-3-DE-LA-UNIDAD-3.git
cd -MINI-PROYECTO-3-DE-LA-UNIDAD-3

# 2. Instalar dependencias
composer install

# 3. Crear el archivo de entorno y la clave
cp .env.example .env
php artisan key:generate

# 4. Crear la base de datos con datos de prueba
php artisan migrate:fresh --seed

# 5. Crear el enlace de imágenes públicas
php artisan storage:link

# 6. Levantar el servidor
php artisan serve

Abre http://127.0.0.1:8000 en tu navegador.

💡 En Windows (PowerShell) usa copy .env.example .env en lugar de cp.

🔑 Usuarios de prueba
Rol	Correo	Contraseña
🛡️ Administrador	admin@ecommerce.test	nimda
🧑‍💼 Gerente	gerente1@ecommerce.test	password
🛍️ Vendedor	vendedor1@ecommerce.test a vendedor6@ecommerce.test	password
🛒 Comprador	comprador1@ecommerce.test a comprador10@ecommerce.test	password

📬 Código 2FA: como el correo está en modo log, el código de verificación aparece en storage/logs/laravel.log. Búscalo con:

powershell
Select-String -Path storage\logs\laravel.log -Pattern "Tu código"
🤝 Cómo colaborar

¡Gracias por querer aportar! Sigue estos pasos para que todos trabajemos ordenados.

1️⃣ Preparar tu copia
bash
git checkout main
git pull origin main
2️⃣ Crear una rama para tu cambio

Nunca trabajes directo en main. Usa un nombre con este formato: tipo/descripcion-corta.

bash
git checkout -b fix/vista-correo-fecha
Prefijo	Para qué sirve	Ejemplo
feat/	Funcionalidad nueva	feat/filtro-productos
fix/	Corrección de un error	fix/categoria-con-productos
refactor/	Mejorar código sin cambiar el comportamiento	refactor/permiso-subir-comprobante
docs/	Documentación	docs/readme-instalacion
test/	Pruebas	test/login-2fa
3️⃣ Hacer commits pequeños y claros

Usa mensajes con este formato: tipo(área): descripción en minúsculas.

bash
git add .
git commit -m "fix(emails): evita error si la venta no tiene fecha de validación"
4️⃣ Subir tu rama
bash
git push -u origin fix/vista-correo-fecha
5️⃣ Abrir un Pull Request

En GitHub verás un botón Compare & pull request. Al abrirlo:

Explica qué cambiaste y por qué.
Indica cómo probarlo (qué página abrir, con qué usuario).
Espera la revisión de al menos una persona del equipo antes de mezclar.
✅ Antes de pedir revisión, revisa que:
[ ] php artisan test pasa sin errores
[ ] No subiste el archivo .env ni contraseñas
[ ] Tu cambio funciona en el navegador
[ ] El código sigue el estilo del proyecto (nombres en inglés en el código, mensajes de la app en español)
🗂️ Estructura importante
app/
├── Http/
│   ├── Controllers/     → Controladores (Login, Productos, Ventas, Usuarios...)
│   └── Requests/        → Validaciones (ProductRequest, CategoryRequest, StoreReceiptRequest)
├── Models/              → User, Product, Category, Sale, LoginCode
├── Policies/            → UserPolicy, SalePolicy, ProductPolicy, CategoryPolicy
├── Mail/                → TwoFactorCodeMail, SaleValidatedSellerMail, SaleValidatedBuyerMail
└── Services/            → FileStorageService, DashboardService
database/
└── seeders/             → Datos de prueba
resources/views/         → Vistas Blade
routes/web.php           → Rutas del sistema
👩‍💻 Equipo
Integrante	Rol en el proyecto
AXEL3080	Desarrollo y documentación
(agregar integrantes)	(agregar rol)
<p align="center"> <img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=20,11,6&height=120&section=footer" alt="Pie de página" /> </p> <p align="center"><i>Hecho con ☕, Laravel y muchas ganas de aprender 💜</i></p>
