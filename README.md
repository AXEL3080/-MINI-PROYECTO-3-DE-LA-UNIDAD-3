
<img width="900" height="230" alt="minecraft-banner" src="https://github.com/user-attachments/assets/e509c4a2-6076-4e15-a415-94b34aff323b" />
<svg xmlns="http://www.w3.org/2000/svg" width="900" height="230" viewBox="0 0 900 230" shape-rendering="crispEdges">
  <defs>
    <pattern id="ground" width="40" height="40" patternUnits="userSpaceOnUse">
      <rect width="40" height="40" fill="#8B5A2B"/>
      <rect width="40" height="10" fill="#5FA33A"/>
      <rect y="10" width="40" height="4" fill="#4E8A2E"/>
      <rect x="6" y="18" width="6" height="6" fill="#74512A"/>
      <rect x="24" y="26" width="8" height="6" fill="#74512A"/>
      <rect x="14" y="30" width="4" height="4" fill="#9C6B38"/>
      <rect x="32" y="14" width="4" height="4" fill="#74512A"/>
    </pattern>
  </defs>

  <!-- Cielo -->
  <rect width="900" height="230" fill="#7EC8F0"/>

  <!-- Nubes en bloques que cruzan la pantalla -->
  <g>
    <animateTransform attributeName="transform" type="translate" values="-160 0;960 0" dur="45s" repeatCount="indefinite"/>
    <g fill="#FFFFFF">
      <rect x="0" y="50" width="70" height="20"/>
      <rect x="12" y="38" width="46" height="12"/>
      <rect x="70" y="56" width="26" height="14"/>
    </g>
  </g>
  <g>
    <animateTransform attributeName="transform" type="translate" values="-160 0;960 0" dur="60s" begin="-25s" repeatCount="indefinite"/>
    <g fill="#FFFFFF" opacity="0.85">
      <rect x="0" y="18" width="56" height="16"/>
      <rect x="10" y="8" width="34" height="10"/>
      <rect x="56" y="24" width="22" height="10"/>
    </g>
  </g>

  <!-- Título -->
  <text x="450" y="98" text-anchor="middle" font-family="'Courier New', Courier, monospace" font-weight="bold" font-size="46" fill="#FFFFFF" stroke="#2B2B2B" stroke-width="8" paint-order="stroke">E-COMMERCE + 2FA</text>
  <text x="450" y="128" text-anchor="middle" font-family="'Courier New', Courier, monospace" font-weight="bold" font-size="16" fill="#FFF3B0" stroke="#2B2B2B" stroke-width="4" paint-order="stroke">MINI PROYECTO 3 · LARAVEL 12</text>

  <!-- Corazones de vida (HUD) -->
  <g transform="translate(16,16) scale(3)" fill="#E02424">
    <rect x="1" y="0" width="2" height="1"/><rect x="6" y="0" width="2" height="1"/>
    <rect x="0" y="1" width="9" height="1"/><rect x="0" y="2" width="9" height="1"/>
    <rect x="1" y="3" width="7" height="1"/><rect x="2" y="4" width="5" height="1"/>
    <rect x="3" y="5" width="3" height="1"/><rect x="4" y="6" width="1" height="1"/>
  </g>
  <g transform="translate(50,16) scale(3)" fill="#E02424">
    <rect x="1" y="0" width="2" height="1"/><rect x="6" y="0" width="2" height="1"/>
    <rect x="0" y="1" width="9" height="1"/><rect x="0" y="2" width="9" height="1"/>
    <rect x="1" y="3" width="7" height="1"/><rect x="2" y="4" width="5" height="1"/>
    <rect x="3" y="5" width="3" height="1"/><rect x="4" y="6" width="1" height="1"/>
  </g>
  <g transform="translate(84,16) scale(3)" fill="#E02424">
    <rect x="1" y="0" width="2" height="1"/><rect x="6" y="0" width="2" height="1"/>
    <rect x="0" y="1" width="9" height="1"/><rect x="0" y="2" width="9" height="1"/>
    <rect x="1" y="3" width="7" height="1"/><rect x="2" y="4" width="5" height="1"/>
    <rect x="3" y="5" width="3" height="1"/><rect x="4" y="6" width="1" height="1"/>
  </g>

  <!-- Suelo de bloques -->
  <rect x="0" y="180" width="900" height="50" fill="url(#ground)"/>

  <!-- Steve caminando de izquierda a derecha -->
  <g>
    <animateTransform attributeName="transform" type="translate" values="-60 84;960 84" dur="14s" repeatCount="indefinite"/>
    <g>
      <animateTransform attributeName="transform" type="translate" values="0 0;0 -3;0 0" dur="0.5s" repeatCount="indefinite"/>

      <!-- Cabeza -->
      <rect x="0" y="0" width="24" height="24" fill="#F1C27D"/>
      <rect x="0" y="0" width="24" height="7" fill="#4A2F1B"/>
      <rect x="0" y="7" width="3" height="5" fill="#4A2F1B"/>
      <rect x="21" y="7" width="3" height="5" fill="#4A2F1B"/>
      <rect x="5" y="10" width="5" height="5" fill="#FFFFFF"/>
      <rect x="14" y="10" width="5" height="5" fill="#FFFFFF"/>
      <rect x="7" y="12" width="2" height="3" fill="#2B4C9B"/>
      <rect x="16" y="12" width="2" height="3" fill="#2B4C9B"/>
      <rect x="9" y="18" width="6" height="2" fill="#8A4B3A"/>

      <!-- Torso -->
      <rect x="0" y="24" width="24" height="36" fill="#35B6C9"/>

      <!-- Brazos -->
      <g>
        <animateTransform attributeName="transform" type="rotate" values="-25 -3 26;25 -3 26;-25 -3 26" dur="1s" repeatCount="indefinite"/>
        <rect x="-6" y="24" width="6" height="30" fill="#35B6C9"/>
        <rect x="-6" y="54" width="6" height="6" fill="#F1C27D"/>
      </g>
      <g>
        <animateTransform attributeName="transform" type="rotate" values="25 27 26;-25 27 26;25 27 26" dur="1s" repeatCount="indefinite"/>
        <rect x="24" y="24" width="6" height="30" fill="#35B6C9"/>
        <rect x="24" y="54" width="6" height="6" fill="#F1C27D"/>
      </g>

      <!-- Piernas -->
      <g>
        <animateTransform attributeName="transform" type="rotate" values="-25 6 60;25 6 60;-25 6 60" dur="1s" repeatCount="indefinite"/>
        <rect x="0" y="60" width="12" height="36" fill="#3B3FA0"/>
        <rect x="0" y="90" width="12" height="6" fill="#2A2A2A"/>
      </g>
      <g>
        <animateTransform attributeName="transform" type="rotate" values="25 18 60;-25 18 60;25 18 60" dur="1s" repeatCount="indefinite"/>
        <rect x="12" y="60" width="12" height="36" fill="#3B3FA0"/>
        <rect x="12" y="90" width="12" height="6" fill="#2A2A2A"/>
      </g>
    </g>
  </g>
</svg>


<p align="center"> <img src="docs/minecraft-banner.svg" alt="Banner estilo Minecraft: E-commerce + 2FA" width="100%" /> </p> <p align="center"> <a href="https://git.io/typing-svg"> <img src="https://readme-typing-svg.demolab.com?font=Press+Start+2P&size=14&duration=3500&pause=800&color=7C3AED&background=00000000&center=true&vCenter=true&multiline=true&width=900&height=90&lines=Tienda+en+l%C3%ADnea+con+Laravel+12;Login+con+c%C3%B3digo+2FA+de+5+minutos;Roles%2C+policies+y+dashboard;Hecho+para+aprender+de+verdad" alt="Texto animado" /> </a> </p> <p align="center"> <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white" /> <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" /> <img src="https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white" /> <img src="https://img.shields.io/badge/Blade-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" /> <img src="https://img.shields.io/badge/Estado-En%20desarrollo-7C3AED?style=for-the-badge" /> </p> <p align="center"> <img src="https://skillicons.dev/icons?i=php,laravel,sqlite,composer,git,github,vscode" alt="Tecnologías" /> </p> <p align="center"> <img src="https://komarev.com/ghpvc/?username=AXEL3080&label=Visitas%20al%20repo&color=7C3AED&style=for-the-badge" alt="Contador de visitas" /> </p> <p align="center"> <img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=6,11,20&height=110&section=header" alt="" width="100%" /> </p>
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
