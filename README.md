# Asylum Murales — sitio web + back office

Sitio-embudo para **asylummurales.com** (estudio de murales de Lucas «Asylum» Bertone), basado en el *Brief web final* del 15/11/2026.
Una sola acción objetivo: **que la persona agende la reunión estratégica** (Calendly), con formulario y WhatsApp como alternativas.

## Stack

| Capa | Tecnología | Por qué |
|---|---|---|
| Backend | Laravel 13 (PHP 8.4) | Corre en cualquier plan de Hostinger, seguro por defecto (CSRF, hashing, rate limiting). |
| Base de datos | MySQL 8 | Pedido del proyecto; contenidos traducibles en columnas JSON `{es, pt}`. |
| Back office | Filament 5 (Livewire 4) | Panel moderno con arrastrar y soltar, editor enriquecido, recorte de imágenes. |
| Frontend | Blade + Tailwind CSS 4 + Alpine.js (Vite) | HTML renderizado en servidor: rápido y bueno para SEO. ~17 KB de CSS y ~22 KB de JS comprimidos. |
| Imágenes | Intervention Image 4 | Cada imagen subida se convierte a WebP (máx. 2400 px) + variantes de 1280 y 640 px para `srcset`. |
| IA | API de OpenAI (ChatGPT) | Chat interno y asistente de artículos con la voz de marca del brief. |

## Qué incluye

**Sitio público (ES sin prefijo, PT en `/pt`)**
Inicio · Obras (filtros + ficha de caso: desafío → idea → proceso → resultado) · Galería (fotos y videos de YouTube/Vimeo, horizontales o verticales, con visor) · Murales para marcas · Cómo trabajamos · Sobre Asylum · Preguntas frecuentes · Novedades (blog con hashtags) · Reunión estratégica (Calendly embebido + formulario + WhatsApp) · Privacidad · 404 «Esta pared todavía está en blanco».

- Botón «Agendá tu reunión» fijo en el header y cierre con llamado a la acción en cada página.
- WhatsApp flotante solo en celular, con el mensaje prellenado del brief.
- SEO: títulos y descripciones por página, `hreflang` ES/PT, `sitemap.xml`, `robots.txt`, datos estructurados (ProfessionalService, FAQPage, BlogPosting, VisualArtwork, BreadcrumbList) y `/llms.txt` para buscadores de IA.
- Embudo medible: GA4 y Meta Pixel (con consentimiento de cookies), eventos `cta_meeting`, `contact_whatsapp`, `generate_lead`, `schedule_meeting` (Calendly), UTM de la primera visita guardados con cada consulta.
- Formulario con anti-spam (campo trampa, tiempo mínimo, límite de 4 envíos por minuto por IP) y aviso por email.

**Back office (`/admin`)**
- Escritorio: consultas sin responder, gráfico de los últimos 14 días, accesos rápidos y **«Pendientes para lanzar»** (los CONFIRMAR/LUCAS del brief).
- Portada: video subido, YouTube/Vimeo, slider o imagen fija; texto encima opcional; título, subtítulo, botones, oscurecido, foto para celular.
- Inicio: **orden de secciones arrastrando**, prender/apagar cada una, todos los textos en ES/PT.
- Obras, Galería (subida masiva con detección de orientación), Novedades, Servicios, FAQ, Prensa, Clientes, Testimonios: todo reordenable arrastrando.
- Novedades con IA: «Escribir con IA», «Sugerir hashtags y palabras clave», «Traducir al portugués», puntaje SEO en vivo y «Copiar hashtags».
- Chat con ChatGPT con historial y botón «Crear artículo con esto».
- Consultas: pestañas por estado, cambio de estado en la tabla, WhatsApp/email en un clic y exportación CSV.
- Ajustes: contacto, redes, Calendly, opciones del formulario, analítica, SEO, clave de OpenAI (guardada cifrada).
- **Todo el texto del sitio es editable**: lo dinámico en sus secciones, los textos de cada página en «Textos de las páginas» y los fijos (botones, menú, pie, formulario, avisos) en «Textos de la interfaz», en ES y PT. Esa lista se arma sola leyendo las vistas: cualquier `__('…')` nuevo aparece ahí.
- **Usuarios con roles**:
  - *Administrador*: todo.
  - *Editor*: solo carga contenido (obras, galería, novedades, prensa, clientes, testimonios y chat con IA). No ve ajustes, textos de páginas, portada, inicio, servicios, preguntas frecuentes, consultas ni usuarios, y no puede abrirlos aunque escriba la URL.
  - Cada usuario se puede desactivar sin borrarlo.
  - Nadie puede quitarse su propio rol de administrador ni desactivarse.

## Desarrollo local (Docker)

```bash
docker compose up -d                 # PHP 8.4 en :8000, MySQL en :3307, Mailpit en :8025
docker compose run --rm app composer install
docker compose exec app php artisan migrate --seed   # crea el admin e imprime la contraseña
npm install && npm run build         # o: npm run dev
docker compose exec app php artisan test
```

- Sitio: http://localhost:8000 · Back office: http://localhost:8000/admin · Emails de prueba: http://localhost:8025
- `vendor/` vive en un volumen de Docker (los volúmenes de Windows son lentos).
- Las imágenes de muestra son abstractas y se generan solas: se reemplazan subiendo las fotos reales.

## Despliegue en Hostinger

Requisitos del plan: **PHP 8.3 o superior**, MySQL, acceso SSH (Premium/Business/Cloud). Extensiones PHP a activar en hPanel › Avanzado › Configuración de PHP: `intl`, `gd` (o `imagick`), `exif`, `zip`, `pdo_mysql`, `fileinfo`. Subí `upload_max_filesize` y `post_max_size` a 64M para el video de portada.

1. **Base de datos**: crear la base y el usuario MySQL en hPanel.
2. **Compilar el frontend en tu máquina**: `npm ci && npm run build` (genera `public/build`; en el servidor no hace falta Node).
3. **Subir el proyecto** por Git o SFTP a una carpeta fuera de `public_html`, por ejemplo `~/asylum` (sin `node_modules`, `vendor` ni `.env`).
4. **Por SSH**, en `~/asylum`:
   ```bash
   cp .env.example .env
   # editar .env: APP_ENV=production, APP_DEBUG=false, APP_URL=https://asylummurales.com,
   # DB_*, MAIL_* (SMTP del correo de Hostinger), OPENAI_API_KEY (opcional), ADMIN_EMAIL, ADMIN_PASSWORD
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --force          # solo la primera vez: textos del brief + admin
   php artisan storage:link
   php artisan optimize                 # cachea config, rutas, vistas y eventos
   php artisan filament:optimize
   ```
5. **Apuntar el dominio a `public/`**: lo ideal es reemplazar `public_html` por un enlace simbólico (`rm -rf ~/public_html && ln -s ~/asylum/public ~/public_html`, después de respaldarlo). Si no se puede, subí el proyecto dentro de `public_html`: el `.htaccess` de la raíz redirige todo a `public/` y bloquea los archivos sensibles.
6. Activar **SSL** en hPanel y forzar HTTPS.
7. **Cron** (opcional, recomendado): en hPanel › Avanzado › Cron, cada minuto: `cd ~/asylum && php artisan schedule:run >> /dev/null 2>&1`.

En cada actualización:

```bash
git pull
composer install --no-dev -o --no-scripts
php artisan package:discover && php artisan filament:assets
# subir public/build desde tu máquina
php artisan migrate --force
php artisan optimize && php artisan filament:optimize
```

> Hostinger deshabilita `proc_open`, así que Composer no puede correr sus scripts: por eso va `--no-scripts` y los dos comandos de Artisan a mano. `filament:assets` publica los JS/CSS del panel (`public/js|css|fonts/filament`, fuera de git). Si falta, el login aparece sin texto en el botón.

## Pendientes del brief (también en el escritorio del back office)

- **(CONFIRMAR)** Número de WhatsApp, enlace de Calendly, crear `hola@asylummurales.com`.
- **(CONFIRMAR)** Cifras: el brief dice «más de 12 años» en un lugar y «más de 13» en otro; 340 murales y 3.000 m² van entre paréntesis.
- **(CONFIRMAR)** Titulares exactos y fechas de las tres notas de prensa.
- **(LUCAS)** Planilla de las 10 obras (bloque 5 del cuestionario, vacía): las 6 obras cargadas son **de muestra**, sin cifras y sin permiso marcado. Reemplazarlas por casos reales.
- **(LUCAS)** Tres palabras de la marca (propuesta: Confianza · Impacto · Cercanía) y elección del titular de portada (A, B o C; las tres están como ayuda en el back office).
- **(ALEJANDRO)** Rangos de presupuesto del formulario (el brief duda si conviene preguntarlo; se puede apagar en Ajustes › Formulario). Los rangos en portugués quedaron en pesos argentinos.
- Portugués: borrador completo; el brief pide revisión de una persona nativa de Brasil antes de publicar.
- Política de privacidad: borrador base (Ley 25.326 y LGPD) para revisar con asesoría legal.
- «Vivir del arte con Asylum Murales» (fase 2): no se muestra; el acento de color es una variable CSS para separarlo visualmente más adelante.
