# context.md — gestoresgranada.com

Documento de contexto para futuros cambios en el sitio. Leer antes de editar.
Última actualización: 2026-11-12.

---

## 1. Qué es

Web estática de **Felisa Herrera Talavera**, asesoría y gestoría **solo para autónomos** (personas físicas) y la gestión laboral de sus trabajadores, en el **Zaidín (Granada, CP 18007)**.

- Dominio canónico: **https://gestoresgranada.com/** (siempre **sin `www`** + `https`; desde el 2026-12-03, antes era con `www`). `www.gestoresgranada.com` debe redirigir con 301 a la versión sin `www`.
- Sustituye (sep-2026) a una web Joomla anterior de un despacho de abogados. Las URLs antiguas se redirigen o devuelven 410 (ver `.htaccess`).
- Objetivo principal: SEO local + visibilidad en respuestas de IA (llms.txt, JSON-LD muy completo, robots abierto a IA que cita).

### Datos de negocio (fuente de verdad — deben coincidir en TODAS las páginas, JSON-LD y llms.txt)

| Dato | Valor |
|---|---|
| Titular | Felisa Herrera Talavera |
| Dirección | Calle Torre de Machuca, 4, Bajo 1, 18007 Granada (Zaidín) |
| Coordenadas | 37.15545880182846, -3.59479047738148 |
| Teléfono / WhatsApp | +34 633 166 777 (`tel:+34633166777`, `https://wa.me/34633166777`) |
| Email | felisahtalavera@gmail.com |
| Horario | L–V 9:00–15:00 |
| En ejercicio desde | 2006 |
| GA4 | `G-LKCRJRYJZS` |

**Lo que NO hace** (no añadir contenido que lo contradiga): sociedades (SL), Impuesto sobre Sociedades, cuentas anuales, servicios jurídicos, tráfico/DGT. **No es gestora administrativa colegiada.**

---

## 2. Stack y estructura

HTML + CSS + JS vanilla. **Sin build, sin npm, sin plantillas.** No instalar Node/npm ni dependencias salvo autorización expresa.

Producción: **VPS Hostinger con Nginx** (ver §9). **Nginx no procesa `.htaccess`**: el archivo se conserva en el repo como referencia de las reglas, pero el despliegue lo excluye. Cualquier cambio de reglas de servidor (redirecciones, cabeceras, caché) lo tiene que aplicar el administrador en Nginx.

```
/
├── index.html                       Home
├── asesoria-fiscal-granada.html     Servicio fiscal
├── asesoria-contable-granada.html   Servicio contable
├── asesoria-laboral-granada.html    Servicio laboral
├── contacto.html                    Contacto + mapa bajo demanda
├── aviso-legal.html                 noindex
├── politica-privacidad.html         noindex
├── politica-cookies.html            noindex
├── .htaccess                        Redirecciones, seguridad, caché
├── robots.txt                       Abierto a buscadores e IA que cita; bloquea scrapers
├── sitemap.xml                      Solo las 5 páginas indexables
├── llms.txt                         Resumen para LLMs
└── assets/
    ├── css/style.css                Único CSS (~17 KB)
    ├── js/main.js                   Menú móvil, mapa bajo demanda, banner cookies
    ├── fonts/Nunito/                Nunito 400 y 700 en woff2 (local, OFL)
    └── img/                         .webp de contenido, favicons, logo, OG
```

---

## 3. Anatomía de cada página HTML

Todas comparten el mismo esqueleto, **copiado a mano en cada archivo** (no hay includes):

1. `<head>`:
   - Script inline de **GA4 con Consent Mode v2 básico**: todo `denied` por defecto; `window.cargarGA()` solo se ejecuta si `localStorage.cookies_analitica` = `si|timestamp` (< 24 meses). Sin consentimiento no se descarga nada de Google.
   - `<title>`, `meta description`, `author`, `canonical` absoluto.
   - Preload de las dos fuentes Nunito.
   - Favicons (ico, svg, png 96, apple-touch).
   - `style.css?v=1.1` ← **versión de caché** (CSS/JS se sirven con `immutable` 6 meses).
   - `meta robots` (index en páginas de negocio, `noindex, follow` en legales).
   - Open Graph + Twitter card (imagen `og-felisa-herrera-asesoria-granada.webp`, 1200×630).
   - **Un único `<script type="application/ld+json">` con `@graph`**: `AccountingService`, `Person`, `WebSite`, `WebPage`/`ContactPage`, `BreadcrumbList`, `FAQPage` (Question/Answer), `OfferCatalog`/`Service`/`Offer`, `areaServed` (City/Place), credenciales educativas de Felisa, etc.
2. `<header class="cabecera">` con `.marca`, `nav.nav`, botón WhatsApp y `.hamburguesa` (`#hamburgerBtn`).
3. `<nav class="menu-movil" id="mobileMenu" hidden>` con `#closeMenuBtn`.
4. `<main id="contenido">` con secciones `section.seccion` (alternando `seccion--panel`), `.hero`, `.faq` (`<details>/<summary>` + `.faq__cuerpo`), `.cta-final`.
5. `<footer class="pie">` con `.pie__rejilla`, enlaces legales y botón `data-cookies-config` ("Configurar cookies").
6. `<script src="/assets/js/main.js">`.

### ⚠️ Duplicaciones que hay que mantener sincronizadas
- **Cabecera, menú móvil y pie** → repetidos en las 8 páginas. Un cambio de menú/pie = editar las 8.
- **FAQ**: cada pregunta existe **dos veces** (en JSON-LD `FAQPage` y en el HTML `<details>`). El texto debe ser idéntico.
- **Datos de negocio** (tabla de arriba) → HTML visible + JSON-LD de cada página + `llms.txt`.
- **Mensaje prefijado de WhatsApp** (`?text=Hola%20Felisa...`) repetido en varios botones.
- Al tocar `style.css` o `main.js` → **subir `?v=` en las 8 páginas** (p. ej. `v=1.1` → `v=1.2`).

---

## 4. Diseño (style.css)

- Tokens en `:root`: `--verde #175c4f`, `--verde-osc #0e4239` (también `theme-color`), `--verde-suave`, `--tinta`, `--gris`, `--papel #fcfbf8`, `--ambar #96690f`, `--wa #1da851`, `--radio 10px`, `--ancho 1080px`.
- Tipografía: Nunito local (400/700), `font-display: swap`.
- Nomenclatura **BEM en español**: `.boton`, `.boton--wa`, `.boton--borde`, `.boton--verde`, `.cabecera`, `.pie__rejilla`, `.hero__rejilla`, `.faq__cuerpo`, `.cookies__boton`, `.servicios`, `.fichas`, `.proceso`, `.plazos`, `.tramites`, `.quien`, `.migas`, `.tabla-legal`, `.mapa-caja`, `.pendiente` (resaltado amarillo para textos por completar).
- Breakpoints: 920, 860, 720, 520 px. Respeta `prefers-reduced-motion`.
- Sin dependencias externas (ni CDN, ni Google Fonts).

## 5. JS (main.js)

1. Menú móvil (toggle `hidden` + `aria-expanded`, cierre al clicar fuera o en enlace).
2. Mapa de Google **solo al pulsar** `#cargarMapa` (inserta iframe en `#mapaCaja`) → no hay cookies de Maps por defecto.
3. Banner de cookies conforme a Guía AEPD 2024: "Rechazar" y "Aceptar" al mismo nivel; elección en `localStorage` (`cookies_analitica`, 24 meses); al revocar, borra cookies `_ga*` y recarga.

---

## 6. SEO / técnico

- **Reglas de servidor** — documentadas en `.htaccess`, pero en producción las aplica **Nginx** (comprobado el 2026-11-12, cuando el canónico era con `www`: sin `www` → `www` 301, http → https 301, `/es/fiscal` 301, `/es/*` 410, `/index.php` 301, HSTS/nosniff/X-Frame/Referrer-Policy presentes, HTML `no-cache`). **Diferencia detectada:** `/index.html` responde 200 en vez de 301 a `/` (contenido duplicado leve; el canonical lo mitiga). Corregirlo requiere al administrador. Detalle de `.htaccess` (el orden importa):
  0. Migración Joomla → estático: `/index.php` → `/`; `/es/`, `/es/fiscal`, `/es/laboral` → 301 a sus equivalentes; resto de `/es/*` → **410 Gone**. *Mantener de forma permanente.*
  1. `/index.html` → `/`.
  2. Host con `www` → sin `www` (regla separada de la de HTTPS por el proxy). Invertida el 2026-12-03.
  3. `http` → `https` (comprueba `HTTPS` y `X-Forwarded-Proto`).
  - Cabeceras de seguridad (HSTS, nosniff, X-Frame-Options, Referrer-Policy, Permissions-Policy), compresión, caché (HTML `no-cache`; estáticos 1 año / 6 meses `immutable`).
- **`sitemap.xml`**: 5 URLs indexables. Actualizar `<lastmod>` cuando cambie el contenido de una página. Las legales NO van en el sitemap.
- **`robots.txt`**: permite todo; bloquea Bytespider, Diffbot, Omgili(bot), ImagesiftBot, Timpibot, cohere-training-data-crawler. CCBot permitido a propósito.
- **`llms.txt`**: resumen verificado para IA. Actualizar si cambian servicios, datos o páginas.
- Imágenes de contenido en `.webp` con nombres descriptivos con keyword (`asesoria-...-granada-....webp`).
- Canonical, OG y JSON-LD siempre con URL absoluta `https://gestoresgranada.com/...` (sin `www` y **sin `.html`**, p. ej. `https://gestoresgranada.com/contacto`).
- Enlaces internos con rutas absolutas desde raíz y **sin `.html`** (`/contacto`, `/asesoria-fiscal-granada`, `/assets/...`). Los archivos siguen llamándose `*.html`: Nginx sirve `/contacto` con `contacto.html` (regla `nginx.ssl.conf_sin_html`).

---

## 7. Estilo de contenido

- Español de España, tono cercano, **primera persona de Felisa** ("Qué llevo por ti", "Conóceme en persona") combinada con "nosotros" en algunas FAQ.
- Muy concreto: modelos de la AEAT (036, 303, 390, 130, 131, 111, 115, 190, 180, 347, 349, 100), RETA, Tarifa Plana, Cuota Cero Junta de Andalucía, Verifactu, Sistema RED/Siltra, Contrat@, DEHú.
- Énfasis local: Zaidín, PTS, Avenida de Dílar, Palacio de Deportes, metro (Hípica, Andrés Segovia, Palacio de Deportes), municipios del área (Armilla, La Zubia, Ogíjares, Churriana de la Vega, Huétor Vega).
- Precio: "cuota mensual cerrada", sin cifras publicadas.
- No mencionar ni enlazar al antiguo despacho de abogados (para no mezclar señales).

---

## 8. Checklist para cualquier cambio

- [ ] ¿Afecta a cabecera/pie/menú? → replicar en las 8 HTML.
- [ ] ¿Cambia una FAQ? → JSON-LD y `<details>` iguales.
- [ ] ¿Cambia un dato de negocio? → HTML + JSON-LD (8 páginas) + `llms.txt`.
- [ ] ¿Cambia CSS/JS? → subir `?v=` en las 8 páginas.
- [ ] ¿Página nueva indexable? → copiar esqueleto completo, canonical, OG, JSON-LD con breadcrumb, enlazar en nav/pie de todas, añadir a `sitemap.xml` y `llms.txt`.
- [ ] ¿Contenido modificado? → actualizar `<lastmod>` en `sitemap.xml`.
- [ ] Validar JSON-LD (Rich Results Test / validator.schema.org) tras tocarlo.
- [ ] No añadir scripts/recursos externos que carguen sin consentimiento.

---

## 9. Git y despliegue

- Repo: `origin` → `github.com/abogadosyasesoresgranada-blip/gestoresgranada` · rama única **`main`**.
- Historial: `65c4e3e primer commit` (estado inicial del sitio).
- **Flujo acordado:** Claude puede preparar commits y hacer `git push origin main`, **siempre pidiendo confirmación antes** de cada commit, de cada push y de cada despliegue.
- Mensajes de commit en español, descriptivos (qué y por qué).

### Servidor de producción
- Hostinger VPS · Ubuntu 24.04 · HestiaCP 1.10.6 · Nginx · IP `2.24.57.116`.
- DNS: dominio registrado en **IONOS** (servidores de nombres de IONOS); `@` y `www` → `2.24.57.116`. MX y SPF del correo también en IONOS.
- SSL: Let's Encrypt para `gestoresgranada.com` y `www` (renovación automática de HestiaCP). `www` → sin `www` con 301 (`nginx.conf_redirect`).
- URLs sin `.html`: `nginx.ssl.conf_sin_html` (añadido por el administrador) sirve `/pagina` con `pagina.html`.
- `nginx.ssl.conf_redirecciones` (activo desde 2026-12-06; copia de referencia en `/home/abogados/nginx-gestores/`):
  - `/index.html` → `/` y `/pagina.html` → `/pagina` (301, con `$request_uri` para no entrar en bucle con `sin_html`; conserva la query).
  - Joomla: `/index.php*`, `/es`, `/es/servicios`, `/es/servicios/juanta-andalucia`, `/es/sobre-nosotros` → `/`; `/es/fiscal` y `/es/laboral` → su página (301); resto de `/es/*` → **410**.
  - Cabeceras de seguridad: HSTS, nosniff, X-Frame-Options, Referrer-Policy, Permissions-Policy.
  - Para cambiarlo: editar la copia de referencia y pedir a root `install -o root -g root -m 644 … && nginx -t && systemctl reload nginx`.
- SSH: `ssh abogados-vps` (usuario `abogados`, clave ya configurada, sin root ni sudo).
- Repo en el VPS: `/home/abogados/repositories/gestoresgranada`
- Web pública: `/home/abogados/web/gestoresgranada.com/public_html`
- Copias de seguridad: `/home/abogados/deploy/backups-gestores/<fecha>` (**no borrar nunca**).
- Formulario de contacto (portada y contacto): `assets/php/contacto.php` (PHP 8.5-FPM, usuario `abogados`) envía por SMTP de Gmail (`smtp.gmail.com:465`) con la cuenta `felisahtalavera@gmail.com` y una contraseña de aplicación («Web gestoresgranada»). La contraseña está **solo** en `/home/abogados/web/gestoresgranada.com/private/contacto-config.php` (permisos 600, fuera de `public_html` y del repo; el despliegue no la toca). Si falla el envío, el PHP lo registra con `error_log` (paso SMTP) sin guardar el contenido. Límite: 5 envíos/hora por IP. Para anularla: myaccount.google.com/apppasswords.
- El mismo VPS aloja **abogadosyasesoresgranada.es** (`deploy-abogados`, repo `pagina-web`). **No tocarlo** al trabajar en este proyecto.

### Despliegue: `ssh abogados-vps "deploy-gestores"`
Script `/usr/local/bin/deploy-gestores`:
1. Aborta si el repo del VPS tiene cambios locales.
2. `git pull --ff-only origin main` (por eso hay que hacer **push antes** de desplegar).
3. Comprueba que existe `index.html`.
4. Hace una copia de seguridad de `public_html` con rsync.
5. `rsync --delete` del repo a `public_html`, **excluyendo** `.git/`, `.github/`, `.htaccess`, todo `.*`, `*.md`, `pdf/` y `*.sh`.
   → `context.md` **no** se publica (comprobado: 404). Un archivo borrado del repo **se borra** de la web.

### Procedimiento por cada cambio
1. Inspeccionar → 2. editar en local → 3. revisar HTML/CSS/JS, rutas e imágenes → 4. commit (con confirmación) → 5. `git push origin main` (con confirmación) → 6. `ssh abogados-vps "deploy-gestores"` (con confirmación) → 7. verificar por HTTPS (códigos HTTP, contenido, recursos y JS) → 8. informar: proyecto, cambios, commit, resultado del despliegue, comprobaciones y pendientes.
- Si el despliegue falla: parar, leer el error e informar. No reintentar a la fuerza ni tocar permisos o archivos del servidor.
- Prohibido: root/sudo, tocar HestiaCP/Nginx/SSH/firewall/DNS/SSL, cambiar permisos o propietarios, instalar paquetes, borrar backups y tocar otros proyectos.
- Cambios estructurales, de seguridad, de SEO (URLs, títulos, canonical, sitemap) o de textos legales → **autorización previa**.

### Verificación rápida tras desplegar
```bash
for u in / /asesoria-fiscal-granada /asesoria-contable-granada /asesoria-laboral-granada /contacto /assets/css/style.css /assets/js/main.js /sitemap.xml /robots.txt; do
  curl -s -o /dev/null -w "%{http_code} $u\n" "https://gestoresgranada.com$u"; done
```

---

## 10. Registro de cambios

| Fecha | Cambio |
|---|---|
| 2026-11-12 | Creado `context.md` con el análisis inicial del proyecto. |
| 2026-11-12 | Añadida la infraestructura (VPS, Nginx, `deploy-gestores`), el procedimiento de trabajo y la verificación de la web publicada. |
| 2026-12-03 | Dominio canónico cambiado a `https://gestoresgranada.com` (sin `www`): canonical, OG, JSON-LD, sitemap (lastmod), robots, llms.txt y regla de host de `.htaccess`. DNS pasado a IONOS apuntando al VPS de Hostinger. Pendiente: SSL Let's Encrypt y redirección `www` → sin `www` en HestiaCP/Nginx. |
| 2026-12-03 | Más espaciado entre párrafos, listas y secciones (CSS `v=1.2`). Home: redacción revisada y sección de localidades reorganizada. Botón de llamada en la cabecera (escritorio, nav visible desde 1001 px) y barra fija inferior en móvil/tablet (≤1000 px) con Llamar, WhatsApp y Email en las 8 páginas. |
| 2026-12-04 | SSL activo (Let's Encrypt, con `www`), `www` → sin `www`. URLs sin `.html` en canonical, OG, JSON-LD, sitemap, llms.txt, enlaces internos y JS (`main.js?v=1.2`); el servidor ya sirve `/pagina`. Bloque AccountingService unificado en las 8 páginas. |
| 2026-12-04 | Aviso de cookies: enlace con texto descriptivo (`main.js?v=1.3`). Verde de WhatsApp `#167f3d` y texto blanco en el botón de la cabecera para contraste AA (`style.css?v=1.5`). |
| 2026-12-06 | Activado en Nginx `nginx.ssl.conf_redirecciones`: 301 de `.html` a URL sin extensión, redirecciones/410 de la web Joomla y cabeceras de seguridad. Verificado sin bucles. |
| 2026-12-11 | Botón flotante de WhatsApp (esquina inferior derecha; en ≤1000 px, encima de la barra inferior). Formulario de contacto en portada y contacto (`assets/php/contacto.php`, envío por Gmail SMTP). Política de privacidad: menciona el formulario y Gmail como proveedor de correo. `style.css?v=1.6`, `main.js?v=1.4`. |
| 2026-12-15 | Textos en voz del cliente en la portada y en 8 landings (fiscal, contable, laboral, Renta, online, precios, cambiar de gestoría y alta): entradas desde el problema del autónomo, bloques «¿Te suena?» y «cinco preguntas antes de comparar precios», FAQ de precio con las cifras publicadas. Nuevo H1 de la portada. Retiradas las promesas de representación (CMAC, comparecer ante la Inspección, «representación directa» ante la AEAT): Felisa es graduada social no colegiada; se mantiene la reclamación ante el TEAR. Fichas de la portada en rejilla (`style.css?v=2.6` en las 19 páginas). Sitemap: `lastmod` de las 9 páginas. |
| 2026-12-15 | Fiscal, contable y laboral unificadas en primera persona de Felisa («yo» en vez de «nosotros»), también en las preguntas de las FAQ (HTML y JSON-LD). |
| 2026-12-15 | Primera persona de Felisa también en la portada y en las otras 12 páginas (no en las legales). Portada: nueva meta descripción orientada a captar contactos, secciones «Lo que seguramente ya has probado» y «Lo que cambia cuando lo tienes bajo control», tarjetas de servicios en voz del cliente («Lo que dejas de llevar tú») y fichas de modelos (303, 130…) movidas a esa sección. |
| 2026-12-15 | Precios: página reescrita para captar llamadas (cabecera con la cifra, «Lo que tienes por 80 € al mes», «Lo que cuesta un descuido», «Cómo empezar», dos FAQ nuevas, meta descripción nueva) y tabla rotulada como tarifas propias de Felisa. Las cifras no cambian. |
| 2026-12-15 | Precios: añadido «sin permanencia» (cabecera, lista de lo incluido y FAQ nueva en HTML y JSON-LD). Confirmado por el titular: no hay permanencia. |
| 2026-12-15 | «Sin permanencia» también en la portada (cabecera, bloque de precio y FAQ del precio) y en Cambiar de gestoría (frenos y traspaso). |
| 2026-12-15 | Guías del blog (alta, baja, cuotas, libros, Sistema RED, despido): segundo párrafo de entrada en voz del cliente, botones en la cabecera y bloque final con precio y «sin permanencia». |
| 2026-12-15 | URL de precios cambiada a `/precios-gestoria-autonomos-granada-zaidin` (sin tilde). El archivo antiguo `precios-gestoria-autonomos.html` queda como página puente (canonical + meta refresh, noindex) hasta que root instale en Nginx el 301 añadido a la copia de referencia `nginx.ssl.conf_redirecciones`; después se puede borrar. |

---

## 11. Páginas añadidas el 2026-12-11 (guías, artículos y servicios)

Además de las 8 páginas originales hay 11 páginas nuevas en la raíz (sin subcarpetas: `/blog` es `blog.html`; **no crear una carpeta `blog/`**, chocaría con esa URL en Nginx):

| Archivo | Tipo | Contenido |
|---|---|---|
| `blog.html` | índice | Guías para autónomos (enlaza todas las guías y artículos) |
| `alta-autonomos-granada.html` | guía | Alta: modelo 036, RETA, tarifa plana |
| `baja-autonomos-granada.html` | guía | Baja en Hacienda y Seguridad Social |
| `cuota-autonomos-tarifa-plana.html` | guía | Tramos 2026, tarifa plana, Cuota Cero |
| `libros-registro-autonomos.html` | artículo | Libros IRPF/IVA, conservación, factura electrónica |
| `sistema-red-alta-baja-trabajadores.html` | artículo | Altas y bajas de trabajadores, cotización |
| `despido-trabajador-autonomo.html` | artículo | Tipos de despido, forma, indemnizaciones |
| `cambiar-de-gestoria-granada.html` | artículo | Traspaso de asesoría |
| `declaracion-renta-granada.html` | servicio | Renta de autónomos y particulares |
| `gestoria-online-autonomos.html` | servicio | Online, solo Granada y provincia |
| `precios-gestoria-autonomos-granada-zaidin.html` | servicio | Tarifas (ver abajo) |

- Comparten cabecera, pie, GA4 y CSS con el resto. Su JSON-LD es más ligero: `WebPage`/`FAQPage`, `Article` (artículos) y `BreadcrumbList`, con referencias por `@id` a `#asesoria`, `#felisa` y `#web`.
- **Un cambio de cabecera/pie/versión de CSS hay que replicarlo ahora en las 19 páginas.**
- **Regla de contenido de guías y artículos:** cada dato legal sale de una fuente oficial (BOE, AEAT, Seguridad Social, Junta de Andalucía) enlazada en «Fuentes oficiales consultadas», con fecha de actualización visible. No añadir cifras ni plazos sin fuente.
- **Datos con caducidad que hay que revisar:**
  - Tabla de tramos y tipos del RETA: es la de 2026; no había tabla de 2027 publicada a 2026-12-11.
  - Tarifa plana: los 80 € constan en la guía de Importass; ninguna norma fijaba el importe de 2026.
  - Cuota Cero (Junta de Andalucía): plazo de la convocatoria 2024-2026 cerrado el 2026-09-30; sin nueva convocatoria localizada (comprobado en la web de la Junta el 2026-12-11). Las páginas ya no la ofrecen como trámite disponible; si se publica una nueva, volver a añadirla.
  - RDL 43/2026 (Verifactu a octubre de 2028, pago fraccionado al 19 % desde 2027, etc.): pendiente de convalidación a 2026-12-11.
  - Fechas de la campaña de Renta 2026 (en 2027) y Calendario del contribuyente 2027: sin publicar.
  - Plazo de baja en la Seguridad Social: 6 días naturales desde el 2026-08-01 (RD 643/2026).
- **Precios:** desde esta fecha la web publica tarifas (80 € al mes hasta 15 facturas y 90 € de 16 a 50, más IVA; suplemento laboral 25 € por trabajador hasta 5; Renta desde 50 €; altas y bajas de autónomo 25 €; tabla actualizada por el titular el 2026-12-11). Sustituye al criterio anterior de «sin cifras publicadas» del §7. Confirmadas como reales por el titular el 2026-12-11; solo se cambian cuando él lo indique.
- **Precios en la portada:** `index.html` lleva un resumen (`.precio-home`) con solo dos cifras («Desde 80 €» y «25 €» por trabajador) y enlace a la página de precios; la tabla completa vive solo en `precios-gestoria-autonomos-granada-zaidin.html`.  La meta descripción de la portada también dice «desde 80 €/mes + IVA». Si cambian las tarifas, actualizar los tres sitios.
- **Enlazado interno del blog:** cada artículo termina con un bloque «Sigue leyendo» (`.relacionados`) con tres artículos relacionados elegidos por tema. Lo genera el script de páginas a partir de una lista de relacionados; al crear un artículo nuevo, añadirlo a esa lista y enlazarlo desde al menos dos artículos.
- **Tablas:** en móvil (≤720 px) las tablas `.tabla-legal` se apilan como fichas; cada `<td>` necesita `data-label="<texto de su cabecera>"`. Al añadir una tabla o una columna, poner ese atributo a mano.
- **Imágenes del blog:** las fotos están en `assets/img/blog/<slug>.webp` (1672×941, aportadas por el titular el 2026-12-11; los 10 artículos tienen foto) y se usan en la tarjeta de `blog.html`, en la cabecera del artículo (`.articulo__foto`), en `og:image` y en el schema `Article`. Si se añade un artículo sin foto, la tarjeta usa una ilustración SVG en línea (`post__ilus`).
- **Blog:** las 10 páginas nuevas se presentan como artículos del blog (`/blog`, enlazado en el menú principal y el móvil de todas las páginas); su miga es Inicio / Blog / página. Las 10 llevan schema `Article`. El índice es una rejilla de tarjetas `.post` (bloque v8 del CSS) y el enlace «Blog» del menú va destacado con la clase `nav__blog`.
- «Gestoría administrativa» no se usa como reclamo: Felisa no es gestora administrativa colegiada. Tampoco se añaden palabras clave de relleno. El schema solo identifica a Felisa (nombre, teléfono, web), sin `sameAs` ni `parentOrganization` hacia ningún despacho de abogados.

---

## 12. Resumen, índice y frase manuscrita (publicado el 2026-12-16 con el visto bueno del titular)

- **Frase manuscrita** (`.nota-mano`, crema `#fdf6e3` con borde dorado a petición del titular, letra Caveat local en `assets/fonts/Caveat/`): una por página, con la materia dentro, en voz de Felisa y firmada por ella. Está en 14 páginas: portada (en «Quién está detrás», con una frase que ya existía), fiscal, contable, laboral y los 10 artículos.
- **Índice** (`.indice`, plegado en móvil ≤720 px y abierto en ordenador; script en línea): en todas salvo portada, Renta y Gestoría online. Si se cambia un `<h2>` o se añade un apartado, actualizar el índice y su número de apartados.
- **«Lo esencial en 30 segundos»** (`.esencial`): en las 7 guías. Repite datos del texto: si cambia un dato, cambiarlo en los dos sitios.
- Párrafos largos divididos sin cambiar el texto (también en las FAQ visibles; el JSON-LD queda igual).
- Fiscal: retirada la «solución homologada» de Verifactu (el art. 13 del RD 1007/2023 exige declaración responsable del fabricante, no homologación) y añadido el plazo del 6 de octubre de 2028 según la AEAT. **Revisar cuando el Congreso vote el RDL 43/2026** (también en libros registro).
- `style.css?v=2.8` en las 19 páginas. Corregido el título de la tabla de precios en móvil.
- Laboral (FAQ de la Inspección, HTML y JSON-LD): «Reviso el requerimiento» en lugar de «Reviso el libro de visitas o requerimiento», porque ese libro ya no es obligatorio.
- **2026-12-16 — Portada:** a petición del titular, quitadas las cinco fichas de la cabecera («Antes», «Yo», «WhatsApp», «Cartas», «Desde 80 €») y la sección «Lo que seguramente ya has probado». Publicado el 2026-12-16 con el visto bueno del titular.
- **2026-12-16 — Contraste:** el teléfono del aviso de plazo urgente (`.formulario-urgente a`, portada y contacto) pasa de `--ambar` (4,44:1 sobre crema) a `#7a540b` (6,19:1), y también la etiqueta «Con trabajadores» de las tarjetas del blog (`.post--t .post__cat`, de 4,20 a 5,86:1). `--ambar` como texto solo cumple AA sobre blanco, no sobre crema ni verde suave. `style.css?v=2.8`. Publicado el 2026-12-17 con el visto bueno del titular.
- **Regla del sitemap (titular, 2026-12-17):** la fecha `<lastmod>` de una página solo se cambia cuando cambia su contenido, no por cambios de colores, estilos o versión del CSS. Por eso Contacto y Blog conservan la suya. Las otras 14 páginas llevan el 17/12/2026.
- **2026-12-26 — Copy:** quitados los seis «sin compromiso» (portada, contacto, fiscal, contable y precios); «Bajo 1» añadido en las direcciones que no lo llevaban (gestoría online y contacto); Laboral y guía de despido dicen ahora que Felisa colabora con un abogado para la representación en conciliación y juzgado (excepción pedida por el titular, sin nombrar ni enlazar despacho). Sitemap: `<lastmod>` del 26/12/2026 en esas 8 páginas.
- **2026-12-26 — Copy (tramo central):** Fiscal, Contable, Laboral y Contacto reescritas en lenguaje hablado y primera persona: cada modelo dice para qué sirve, fuera «integral», «rigor», «blindada», «de cercanía/proximidad», «100% operativa» y «veinte años de experiencia» (ahora «desde 2006»). Suavizadas las promesas («pagues lo mínimo», «nunca te falta liquidez», «ni un solo gasto», «todas las bonificaciones/ayudas»), también en JSON-LD. Dos H2 de Laboral y uno de Fiscal cambian de texto, no de ancla. Pendiente de confirmar por el titular: «hablo yo con tu mutua» y «conozco a tu plantilla».
- **2026-12-26 — Botón único y plazo de respuesta:** en las 16 páginas con botonera, WhatsApp queda como único botón y el teléfono pasa a enlace de texto («o llámame al 633 166 777», `.botonera__tel`); debajo, «Te contesto yo, en menos de 24 horas laborables» (`.botonera__nota`; plazo confirmado por el titular), también en los formularios y en Precios. Precios: fuera «en cinco minutos» y las invitaciones a llamar. Contacto: fuera el botón «Enviar un correo». El menú y la barra fija del móvil conservan el icono de llamar. `style.css?v=2.9`.
- **2026-12-26 — Portada, «Quién está detrás: por qué solo llevo autónomos»:** biografía nueva con datos dados por el titular (un autónomo de su familia y Hacienda; le gusta ordenar lo que a otros agobia; llama ella antes del día 20 a quien no ha mandado las facturas). Por indicación del titular ya no se dice «por decisión propia»: solo «solo trabajo con autónomos / no llevo ninguna sociedad» (ficha de cabecera y FAQ, HTML y JSON-LD).
- **2026-12-26 — Titulares (H1):** Fiscal, Contable, Laboral, Precios, Renta, Gestoría online y Contacto llevan ahora la palabra clave delante y el problema del autónomo detrás (como la portada). No cambian `<title>`, metadescripciones ni los H1 de las guías. Confirmadas por el titular las frases de Laboral «hablo yo con tu mutua» y «que conozco a tu plantilla».
- **2026-12-26 — Escena y pérdida:** bloque «¿Te suena alguna de estas frases?» añadido bajo la cabecera en Gestoría online, Renta y Precios (frases tipo, no testimonios). Online y Renta incluyen además lo que se pierde; las cifras son las ya publicadas en la portada (recargo del 1% por mes y notificación practicada a los diez días).
- **2026-12-26 — Metadescripciones y tabla de precios:** Renta pasa de 162 a 151 caracteres; portada y Precios terminan en «Escríbeme» en vez de «Llámame/Llama» (meta, OG y JSON-LD). Medidos en caracteres reales, todos los `<title>` están en 60 o menos y todas las descripciones en 160 o menos. Precios: la fila de 90 € va antes que la de 80 € (plan más completo primero); sin plan «recomendado» porque el tramo depende del número de facturas.
- **2026-12-26 — Revisión en móvil (390 px, emulación):** sin desbordes a lo ancho en 11 páginas; titulares, botón único, nota del plazo, bloques «¿Te suena?», biografía y tabla de precios se ven bien. Único ajuste: margen inferior en `.botonera__nota` (en Contacto quedaba pegada al párrafo siguiente). `style.css?v=3.0` en las 19 páginas. Sitemap sin cambios (solo estilos).
- **2026-12-26 — Precios (H1):** termina en «lo que pagas, antes de preguntar» (antes «antes de llamar»), por coherencia con el botón único de WhatsApp.
- **2026-12-26 — Precios:** también la frase manuscrita y la entrada de la tabla dicen «antes de preguntar» en vez de «antes de llamar».
- **2026-12-26 — Bloque de pérdida:** Fiscal y Contable añaden «Lo que casi todos hacen antes de escribirme, y por qué sale caro» (cuatro costumbres cada una, con las cifras ya publicadas), y Cambiar de gestoría un párrafo sobre lo que cuesta quedarse. Sigue el patrón de la web del despacho (escena + lo que sale mal), sin mencionarla. La portada no lo lleva: el titular quitó ese bloque el 16/12.
- **2026-12-27 — Palabras clave (análisis de la portada y Excel de clústeres por URL):** portada con title «Asesoría en Granada para Autónomos | Gestoría Zaidín», H1 «Gestoría en Granada para autónomos, en el Zaidín…», H2 de servicios y de precios con la frase, «gestoría» → «asesoría» donde no va unida al Zaidín (32/19 → 24/33), bloque de dirección y horario, y Maracena, Albolote, Otura, Motril, Guadix y Padul en la zona. Horario (L–V 9:00–15:00) en el pie de todas las páginas. Frases exactas del Excel en Fiscal, Contable, Laboral, Renta, Online, Precios, Alta y Cambiar de gestoría. No se han usado «integral», «personalizada», «confianza», «soluciones», «mejor», «opiniones», «low cost» ni nada de sociedades o particulares fuera de la Renta. También: espacio de no separación antes de «%» en toda la web.
- **2026-12-27 — Fiscal (TF*IDF de DinoRANK):** title «Asesoría Fiscal en Granada para Autónomos | IVA e IRPF»; se añaden «asesor fiscal», «asesora fiscal», «experiencia», «gestión», «fiscalidad», «tributación», «obligaciones tributarias», «procedimientos tributarios», «asesoría tributaria», «gestoría fiscal online», «sectores», «consultas», «control» y «Dirección»; bajan «Renta», «declaración» y «tus». No se usan «confianza», «soluciones», «necesidades», «cercanía», «trato» ni «tranquilidad» (adjetivos vacíos del reglamento).
- **2026-12-27 — Laboral (TF*IDF de DinoRANK):** title «Asesoría Laboral en Granada para Autónomos | Nóminas y RETA» y H1 sin «y gestoría»; se añaden «asesor laboral», «asesora laboral», «asesoramiento», «servicio», «necesidades», «trámites», «tarifas de asesoría laboral», «costes», «experiencia», «obligaciones laborales», «asesoría laboral online» y «gestoría laboral online»; «trabajador» en singular se alterna con «empleado» y «plantilla». No se usan «empresas», «confianza», «soluciones», «cercanía», «trato», «tranquilidad», «personalizado» ni «gestor».
- **2026-12-27 — Contable (TF*IDF de DinoRANK):** title «Asesoría Contable en Granada para Autónomos (Zaidín)» y H1 sin «y gestoría»; se añaden «asesoramiento contable», «experiencia», «servicio de asesoría contable», «obligaciones contables», «gestión contable», «personas físicas», «informe», «decisiones», «atención» y el horario; bajan «contabilidad», «libros», «registro», «tus», «día» y «Renta»; pregunta frecuente «¿Cuánto cobra una asesoría por llevar la contabilidad de un autónomo en Granada?». La página fiscal enlaza con el texto «asesoría contable en el Zaidín». No se usan «soluciones», «integral», «especializada», «calidad», «compromiso» ni «necesidades».
- **2026-12-27 — Portada (frases confusas):** fuera «que te avisa antes, no después» (H1 y bloque «Quién está detrás») y «trabaja a toro pasado». H1: «Gestoría en Granada para autónomos, en el Zaidín: sabes lo que vas a pagar antes de cada trimestre».
- **2026-12-28 — Portada (title y metadescripción):** title «Asesoría en Granada | Felisa Herrera · Gestoría Zaidín» (54 caracteres; antes «Asesoría en Granada para Autónomos | Gestoría Zaidín») y metadescripción «Lleva tu trimestre sin sustos. Gestoría para autónomos en Granada (Zaidín) desde 80 €/mes + IVA: te aviso antes de pagar y te contesto yo. Escríbeme.» (149 caracteres; antes empezaba por «¿Te enteras de lo que pagas cuando te lo cargan?»). Cambiados también en `og:title`, `og:description` y en el `name` y `description` del JSON-LD. Texto dictado por el titular.
- **2026-12-30 — Sello de ASOCIAE (portada):** Felisa es la asociada n.º 6844 de ASOCIAE, Asociación de Asesores Excelentes Fiscales y Laborales (certificado de la asociación de 30 de diciembre de 2026, aportado por el titular; el PDF lleva su DNI y **no** se publica ni se guarda en el repo). En «Quién está detrás», bajo la formación, bloque `.sello` con el sello «TeamSystem Asesor Excelente. Certificado de Excelencia» (`assets/img/sello-asociae-asesor-excelente-felisa-herrera.jpg`, 240×240, se muestra a 104 px; en JPG porque no hay conversor a WebP en el equipo) y la frase «Soy la asociada n.º 6844 de ASOCIAE, la Asociación de Asesores Excelentes Fiscales y Laborales.», sin enlace. `memberOf` añadido a la `Person` del JSON-LD en las 8 páginas que la llevan completa; línea nueva en `llms.txt`; `style.css` pasa a `?v=3.1` en las 19 páginas; `lastmod` de la portada en `sitemap.xml`. Solo se afirma la pertenencia: no se explica qué acredita el sello porque no consta.
- **2026-12-30 — Sello de ASOCIAE (pie):** el sello va también en el pie de las 19 páginas, en la primera columna, bajo el correo: `p.pie__sello` con la misma imagen a 72 px y el texto «Asociada n.º 6844 de ASOCIAE, Asociación de Asesores Excelentes Fiscales y Laborales.», sin enlace. Dos reglas nuevas al final de `style.css`, que pasa a `?v=3.2`. Es parte del pie duplicado: cualquier cambio hay que repetirlo en las 19.
