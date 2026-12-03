<p align="center"> <img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=6,11,20,24&height=240&section=header&text=E-commerce%20%2B%202FA&fontSize=56&fontColor=ffffff&animation=fadeIn&fontAlignY=38&desc=Mini%20Proyecto%203%20%C2%B7%20Unidad%203&descAlignY=60&descSize=20" alt="Banner E-commerce + 2FA" /> </p> <p align="center"> <a href="https://git.io/typing-svg"> <img src="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=600&size=24&duration=3500&pause=800&color=7C3AED&background=00000000&center=true&vCenter=true&multiline=true&width=820&height=90&lines=Tienda+en+l%C3%ADnea+con+Laravel+12;Login+con+c%C3%B3digo+2FA+de+5+minutos;Roles%2C+policies+y+dashboard;Hecho+para+aprender+de+verdad" alt="Texto animado" /> </a> </p> <p align="center"> <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white" /> <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" /> <img src="https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white" /> <img src="https://img.shields.io/badge/Blade-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" /> <img src="https://img.shields.io/badge/Estado-En%20desarrollo-7C3AED?style=for-the-badge" /> </p> <p align="center"> <img src="https://skillicons.dev/icons?i=php,laravel,sqlite,composer,git,github,vscode" alt="Tecnologías" /> </p> <p align="center"> <img src="https://komarev.com/ghpvc/?username=AXEL3080&label=Visitas%20al%20repo&color=7C3AED&style=for-the-badge" alt="Contador de visitas" /> </p> <p align="center"> <img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=6,11,20&height=110&section=header" alt="" width="100%" /> </p>
Sobre el proyecto

Este es mi Mini Proyecto 3 de la Unidad 3 de Programación Web Avanzada. Es una tienda en línea hecha con Laravel 12. Los usuarios se registran, entran con verificación en dos pasos (2FA) y compran o venden según su rol.

Con este proyecto practiqué los temas de la unidad en una sola aplicación:

Tema	Lo que hice
Autenticación 2FA	Código de 6 dígitos que caduca en 5 minutos, guardado con Hash::make
Policies	Permisos por rol para usuarios, productos, categorías y ventas
Archivos	Disco público para imágenes y disco privado para comprobantes
Correos	Aviso de venta validada al vendedor y al comprador, guardado en el log
Dashboard	Totales y consultas con relaciones Eloquent (belongsTo, hasMany, belongsToMany, hasManyThrough)
Seeders	Datos de prueba para probar todo sin registrar usuarios a mano
Bitácoras	Cada intento de login queda en laravel.log
CRUDs y validaciones	Productos, categorías y usuarios con FormRequest y mensajes en español
Cómo funciona el login 2FA
Correo (log)
LoginController
Correo (log)
LoginController
Usuario
Correo y contraseña
Hash::check
Código de 6 dígitos (vence en 5 min)
Pantalla para escribir el código
Código
Compara y borra el código
Auth::login, sesión iniciada
Usuario
Roles y permisos
Acción	Administrador	Gerente	Cliente
Ver Dashboard	Sí	No	No
Gestionar usuarios	Sí	Solo clientes	No
Crear productos y categorías	No	No	Sí
Validar ventas	No	Sí	No
Comprar y ver sus compras	Sí	Sí	Sí
Instalación

Necesitas PHP 8.2+, Composer y Git.

bash
git clone https://github.com/AXEL3080/-MINI-PROYECTO-3-DE-LA-UNIDAD-3.git
cd -MINI-PROYECTO-3-DE-LA-UNIDAD-3

composer install

cp .env.example .env
php artisan key:generate

php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve

Abre http://127.0.0.1:8000.

En Windows (PowerShell) usa copy .env.example .env en lugar de cp.

Usuarios de prueba
Rol	Correo	Contraseña
Administrador	admin@ecommerce.test	nimda
Gerente	gerente1@ecommerce.test	password
Vendedor	vendedor1@ecommerce.test a vendedor6@ecommerce.test	password
Comprador	comprador1@ecommerce.test a comprador10@ecommerce.test	password

Como el correo está en modo log, el código 2FA aparece en storage/logs/laravel.log:

powershell
Select-String -Path storage\logs\laravel.log -Pattern "Tu código"
Cómo colaborar

Si quieres aportar, sigue estos pasos para no pisarnos el trabajo.

1. Actualiza main

bash
git checkout main
git pull origin main

2. Crea una rama con el formato tipo/descripcion-corta

bash
git checkout -b fix/vista-correo-fecha
Prefijo	Para qué sirve	Ejemplo
feat/	Funcionalidad nueva	feat/filtro-productos
fix/	Corregir un error	fix/categoria-con-productos
refactor/	Mejorar código sin cambiar qué hace	refactor/permiso-subir-comprobante
docs/	Documentación	docs/readme-instalacion
test/	Pruebas	test/login-2fa

3. Haz commits chicos y con mensaje claro

bash
git add .
git commit -m "fix(emails): evita error si la venta no tiene fecha de validación"

4. Sube tu rama

bash
git push -u origin fix/vista-correo-fecha

5. Abre un Pull Request en GitHub con el botón Compare & pull request. Explica qué cambiaste, por qué, y cómo probarlo (qué página abrir y con qué usuario). Espera la revisión de alguien del equipo antes de mezclar.

Checklist antes de pedir revisión
[ ] php artisan test pasa
[ ] No subí el .env ni contraseñas
[ ] Probé el cambio en el navegador
[ ] El código sigue el estilo del proyecto
Estructura
app/
├── Http/
│   ├── Controllers/     Login, productos, ventas, usuarios
│   └── Requests/        ProductRequest, CategoryRequest, StoreReceiptRequest
├── Models/              User, Product, Category, Sale, LoginCode
├── Policies/            UserPolicy, SalePolicy, ProductPolicy, CategoryPolicy
├── Mail/                TwoFactorCodeMail, SaleValidatedSellerMail, SaleValidatedBuyerMail
└── Services/            FileStorageService, DashboardService
database/seeders/        Datos de prueba
resources/views/         Vistas Blade
routes/web.php           Rutas
Equipo
Integrante	Rol
AXEL3080	Desarrollo y documentación
(agregar integrantes)	(agregar rol)
<p align="center"> <img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=20,11,6&height=140&section=footer" alt="Pie de página" /> </p> <p align="center"><i>Hecho con Laravel, café y ganas de aprender.</i></p>
