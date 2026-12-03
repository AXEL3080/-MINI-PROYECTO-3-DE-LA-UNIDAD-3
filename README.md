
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





Este es mi Mini Proyecto 3 de la Unidad 3 de Programación Web Avanzada. Es una tienda en línea hecha con Laravel 12. Los usuarios se registran, entran con verificación en dos pasos (2FA) y compran o venden según su rol.

Con este proyecto practiqué los temas de la unidad en una sola aplicación:

<table> <tr> <td width="50%"> <h4>Autenticación 2FA</h4> Código de 6 dígitos que caduca en 5 minutos, guardado con <code>Hash::make</code>. </td> <td width="50%"> <h4>Policies</h4> Permisos por rol para usuarios, productos, categorías y ventas. </td> </tr> <tr> <td> <h4>Archivos</h4> Disco público para imágenes y disco privado para comprobantes. </td> <td> <h4>Correos</h4> Aviso de venta validada al vendedor y al comprador, guardado en el log. </td> </tr> <tr> <td> <h4>Dashboard</h4> Totales y consultas con <code>belongsTo</code>, <code>hasMany</code>, <code>belongsToMany</code> y <code>hasManyThrough</code>. </td> <td> <h4>Seeders</h4> Datos de prueba para probar todo sin registrar usuarios a mano. </td> </tr> <tr> <td> <h4>Bitácoras</h4> Cada intento de login queda en <code>laravel.log</code>. </td> <td> <h4>CRUDs y validaciones</h4> Productos, categorías y usuarios con <code>FormRequest</code> y mensajes en español. </td> </tr> </table>
<p align="center"> <img src="https://img.shields.io/badge/-LOGIN%20CON%202FA-FF2D20?style=for-the-badge" alt="Login con 2FA" /> </p>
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
<p align="center"> <img src="https://img.shields.io/badge/-ROLES%20Y%20PERMISOS-3B3FA0?style=for-the-badge" alt="Roles y permisos" /> </p>
Acción	Administrador	Gerente	Cliente
Ver Dashboard	Sí	No	No
Gestionar usuarios	Sí	Solo clientes	No
Crear productos y categorías	No	No	Sí
Validar ventas	No	Sí	No
Comprar y ver sus compras	Sí	Sí	Sí
<p align="center"> <img src="https://img.shields.io/badge/-INSTALACI%C3%93N-35B6C9?style=for-the-badge" alt="Instalación" /> </p>

Necesitas PHP 8.2+, Composer y Git.

<details> <summary><b>Ver los pasos de instalación</b></summary> <br>
bash
git clone https://github.com/AXEL3080/-MINI-PROYECTO-3-DE-LA-UNIDAD-3.git
cd -MINI-PROYECTO-3-DE-LA-UNIDAD-3

composer install

cp .env.example .env
php artisan key:generate

php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve

Abre http://127.0.0.1:8000 en tu navegador.

En Windows (PowerShell) usa copy .env.example .env en lugar de cp.

</details>
<p align="center"> <img src="https://img.shields.io/badge/-USUARIOS%20DE%20PRUEBA-FFB020?style=for-the-badge" alt="Usuarios de prueba" /> </p>
Rol	Correo	Contraseña
Administrador	admin@ecommerce.test	nimda
Gerente	gerente1@ecommerce.test	password
Vendedor	vendedor1@ecommerce.test a vendedor6@ecommerce.test	password
Comprador	comprador1@ecommerce.test a comprador10@ecommerce.test	password

El correo está en modo log, así que el código 2FA aparece en storage/logs/laravel.log:

powershell
Select-String -Path storage\logs\laravel.log -Pattern "Tu código"
<p align="center"> <img src="https://img.shields.io/badge/-C%C3%93MO%20COLABORAR-FF6B9D?style=for-the-badge" alt="Cómo colaborar" /> </p>

Si quieres aportar, sigue este flujo para no pisarnos el trabajo. Nunca se trabaja directo en main.

main
fix/vista-correo-fecha
feat/filtro-productos
main estable
fix: fecha en correo
PR aprobado
feat: filtro
PR aprobado 2
<details> <summary><b>1. Actualizar main</b></summary> <br>
bash
git checkout main
git pull origin main
</details> <details> <summary><b>2. Crear una rama con el formato <code>tipo/descripcion-corta</code></b></summary> <br>
bash
git checkout -b fix/vista-correo-fecha
Prefijo	Para qué sirve	Ejemplo
feat/	Funcionalidad nueva	feat/filtro-productos
fix/	Corregir un error	fix/categoria-con-productos
refactor/	Mejorar código sin cambiar qué hace	refactor/permiso-subir-comprobante
docs/	Documentación	docs/readme-instalacion
test/	Pruebas	test/login-2fa
</details> <details> <summary><b>3. Hacer commits chicos y con mensaje claro</b></summary> <br>
bash
git add .
git commit -m "fix(emails): evita error si la venta no tiene fecha de validación"
</details> <details> <summary><b>4. Subir tu rama</b></summary> <br>
bash
git push -u origin fix/vista-correo-fecha
</details> <details> <summary><b>5. Abrir un Pull Request</b></summary> <br>

En GitHub usa el botón Compare & pull request. Explica qué cambiaste, por qué, y cómo probarlo (qué página abrir y con qué usuario). Espera la revisión de alguien del equipo antes de mezclar.

</details>
Checklist antes de pedir revisión
[ ] php artisan test pasa
[ ] No subí el .env ni contraseñas
[ ] Probé el cambio en el navegador
[ ] El código sigue el estilo del proyecto
<p align="center"> <img src="https://img.shields.io/badge/-ESTRUCTURA-4E8A2E?style=for-the-badge" alt="Estructura" /> </p> <details> <summary><b>Ver la estructura del proyecto</b></summary> <br>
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
</details>
<p align="center"> <img src="https://img.shields.io/badge/-EQUIPO-7C3AED?style=for-the-badge" alt="Equipo" /> </p>


INTEGRANTES

- SERGIO AARON DORANTES MARTINEZ
- AXEL GERARDO RAMOS
- ELTON BRAULIO TOLEDO CUETO
- CARLOS ALBERTO OZUNA PEREZ
<p align="center"> <img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=20,11,6&height=140&section=footer" alt="Pie de página" /> </p> <p align="center"><i>Hecho con Laravel, café y ganas de aprender.</i></p>
