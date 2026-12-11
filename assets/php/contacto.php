<?php
declare(strict_types=1);

/**
 * Formulario de contacto (portada y página de contacto) — Felisa Herrera Talavera, gestoresgranada.com
 *
 * Envía la consulta por correo a través de la cuenta de Gmail de Felisa (SMTP autenticado
 * con contraseña de aplicación), porque el servidor no tiene servicio de correo propio.
 * Los datos van del servidor a Gmail directamente: no pasan por ningún servicio de formularios.
 *
 * La contraseña NO está en este archivo ni en el repositorio. Se lee de
 *   /home/abogados/web/gestoresgranada.com/private/contacto-config.php   (fuera de public_html)
 * con este formato:
 *   <?php return ['usuario' => 'felisahtalavera@gmail.com', 'clave' => 'xxxx xxxx xxxx xxxx'];
 *
 * No se guarda ni se registra el contenido de las consultas.
 */

const DESTINO_POR_DEFECTO = 'felisahtalavera@gmail.com';
const DOMINIO = 'gestoresgranada.com';
const AVISO_ALTERNATIVA = 'Llámame o escríbeme por WhatsApp al 633 166 777.';
const MAX_ENVIOS_HORA = 5;

date_default_timezone_set('Europe/Madrid');
mb_internal_encoding('UTF-8');

function responder(int $codigo, bool $ok, string $mensaje): never
{
    http_response_code($codigo);
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex');
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'mensaje' => $mensaje], JSON_UNESCAPED_UNICODE);
    } else {
        // Sin JavaScript: página mínima con el resultado.
        header('Content-Type: text/html; charset=utf-8');
        $m = htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8');
        echo '<!DOCTYPE html><html lang="es"><head><meta charset="utf-8">'
           . '<meta content="width=device-width, initial-scale=1" name="viewport">'
           . '<meta content="noindex" name="robots"><title>Formulario de contacto</title></head>'
           . '<body style="font-family:system-ui,sans-serif;max-width:560px;margin:60px auto;padding:0 20px;line-height:1.6;">'
           . "<p>$m</p><p><a href=\"/\">Volver a la portada</a></p></body></html>";
    }
    exit;
}

/** Texto de una línea: sin saltos ni caracteres de control (evita inyección de cabeceras). */
function linea(mixed $v, int $max): string
{
    $s = is_string($v) ? $v : '';
    $s = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $s) ?? '';
    return mb_substr(trim($s), 0, $max);
}

/** Texto de varias líneas: conserva los saltos, quita el resto de caracteres de control. */
function parrafo(mixed $v, int $max): string
{
    $s = is_string($v) ? $v : '';
    $s = str_replace(["\r\n", "\r"], "\n", $s);
    $s = preg_replace('/[\x00-\x09\x0B-\x1F\x7F]+/u', ' ', $s) ?? '';
    return mb_substr(trim($s), 0, $max);
}

function cabecera_utf8(string $texto): string
{
    return '=?UTF-8?B?' . base64_encode($texto) . '?=';
}

/** Límite de envíos por IP. Si no se puede escribir en el directorio temporal, no bloquea. */
function demasiados_envios(string $ip): bool
{
    $f = rtrim(sys_get_temp_dir(), '/') . '/gg-contacto-' . hash('sha256', $ip) . '.json';
    $ahora = time();
    $previos = [];
    if (is_file($f)) {
        $d = json_decode((string) @file_get_contents($f), true);
        if (is_array($d)) {
            $previos = array_values(array_filter($d, fn($t) => is_int($t) && $t > $ahora - 3600));
        }
    }
    if (count($previos) >= MAX_ENVIOS_HORA) {
        return true;
    }
    $previos[] = $ahora;
    @file_put_contents($f, json_encode($previos), LOCK_EX);
    return false;
}

/** Envía un correo por SMTP (TLS implícito, puerto 465). Devuelve '' si va bien o el paso que falló. */
function enviar_smtp(array $cfg, string $destino, string $asunto, string $cuerpo, string $respNombre, string $respEmail): string
{
    $servidor = $cfg['servidor'] ?? 'smtp.gmail.com';
    $usuario  = (string) ($cfg['usuario'] ?? '');
    $clave    = str_replace(' ', '', (string) ($cfg['clave'] ?? ''));

    $s = @stream_socket_client("ssl://$servidor:465", $errno, $errstr, 12);
    if (!$s) {
        return "conexion ($errno)";
    }
    stream_set_timeout($s, 12);

    $leer = function () use ($s): int {
        $codigo = 0;
        while (($l = fgets($s, 1024)) !== false) {
            $codigo = (int) substr($l, 0, 3);
            if (strlen($l) < 4 || $l[3] === ' ') {
                break;
            }
        }
        return $codigo;
    };
    $orden = function (string $texto, int $esperado) use ($s, $leer): bool {
        fwrite($s, $texto . "\r\n");
        return $leer() === $esperado;
    };

    $paso = '';
    if ($leer() !== 220) { $paso = 'saludo'; }
    elseif (!$orden('EHLO ' . DOMINIO, 250)) { $paso = 'ehlo'; }
    elseif (!$orden('AUTH LOGIN', 334)) { $paso = 'auth'; }
    elseif (!$orden(base64_encode($usuario), 334)) { $paso = 'usuario'; }
    elseif (!$orden(base64_encode($clave), 235)) { $paso = 'clave'; }
    elseif (!$orden("MAIL FROM:<$usuario>", 250)) { $paso = 'mail from'; }
    elseif (!$orden("RCPT TO:<$destino>", 250)) { $paso = 'rcpt to'; }
    elseif (!$orden('DATA', 354)) { $paso = 'data'; }
    else {
        $cab = [
            'Date: ' . date('r'),
            'From: ' . cabecera_utf8('Formulario web gestoresgranada.com') . " <$usuario>",
            "To: <$destino>",
            'Subject: ' . cabecera_utf8($asunto),
            'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . DOMINIO . '>',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: base64',
        ];
        if ($respEmail !== '') {
            $cab[] = 'Reply-To: ' . cabecera_utf8($respNombre) . " <$respEmail>";
        }
        // El cuerpo va en base64: no puede contener una línea con un solo punto.
        $mensaje = implode("\r\n", $cab) . "\r\n\r\n" . rtrim(chunk_split(base64_encode($cuerpo), 76, "\r\n"));
        if (!$orden($mensaje . "\r\n.", 250)) { $paso = 'envio'; }
    }
    @fwrite($s, "QUIT\r\n");
    @fclose($s);
    return $paso;
}

// ───────────────────────── Petición ─────────────────────────

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    responder(405, false, 'Este formulario solo admite envíos desde la web.');
}

// Trampa para robots: un campo oculto que una persona no rellena. Se responde como si todo fuera bien.
if (linea($_POST['web'] ?? '', 50) !== '') {
    responder(200, true, 'Mensaje enviado. Te responderé lo antes posible.');
}

$nombre   = linea($_POST['nombre'] ?? '', 100);
$telefono = linea($_POST['telefono'] ?? '', 25);
$email    = linea($_POST['email'] ?? '', 150);
$mensaje  = parrafo($_POST['mensaje'] ?? '', 3000);
$asuntos = [
    'alta'     => 'Darme de alta como autónomo',
    'cambio'   => 'Cambiar de gestoría',
    'fiscal'   => 'Impuestos y Renta',
    'laboral'  => 'Trabajadores y nóminas',
    'contable' => 'Contabilidad y libros',
    'otra'     => 'Otra consulta',
];
$asunto = $asuntos[linea($_POST['asunto'] ?? '', 20)] ?? 'Sin indicar';

$errores = [];
if (mb_strlen($nombre) < 2) {
    $errores[] = 'indica tu nombre';
}
$digitos = strlen(preg_replace('/\D/', '', $telefono) ?? '');
if ($digitos < 9 || $digitos > 15) {
    $errores[] = 'indica un teléfono válido';
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'revisa el correo electrónico';
}
if (mb_strlen($mensaje) < 10) {
    $errores[] = 'cuéntame brevemente tu caso';
}
if (empty($_POST['privacidad'])) {
    $errores[] = 'acepta la política de privacidad';
}
if ($errores) {
    responder(422, false, 'Por favor, ' . implode(', ', $errores) . '.');
}

if (demasiados_envios($_SERVER['REMOTE_ADDR'] ?? 'desconocida')) {
    responder(429, false, 'Has enviado varios mensajes seguidos. ' . AVISO_ALTERNATIVA);
}

$rutaCfg = dirname($_SERVER['DOCUMENT_ROOT'] ?? __DIR__) . '/private/contacto-config.php';
$cfg = is_file($rutaCfg) ? require $rutaCfg : null;
if (!is_array($cfg) || empty($cfg['usuario']) || empty($cfg['clave'])) {
    error_log('contacto.php: falta la configuración de correo (private/contacto-config.php)');
    responder(503, false, 'El formulario no está disponible en este momento. ' . AVISO_ALTERNATIVA);
}
$destino = filter_var($cfg['destino'] ?? '', FILTER_VALIDATE_EMAIL) ?: DESTINO_POR_DEFECTO;

$origen = ($_POST['origen'] ?? '') === 'contacto' ? 'la página de contacto' : 'la portada';

$cuerpo = "Mensaje recibido desde el formulario de $origen\n"
        . "====================================================\n\n"
        . "Nombre:   $nombre\n"
        . "Teléfono: $telefono\n"
        . 'Correo:   ' . ($email !== '' ? $email : '(no indicado)') . "\n"
        . "Asunto:   $asunto\n\n"
        . "Mensaje:\n$mensaje\n\n"
        . "----------------------------------------------------\n"
        . 'Enviado el ' . date('d/m/Y \a \l\a\s H:i') . ' desde ' . DOMINIO . ".\n"
        . ($email !== '' ? "Puedes contestar a este correo: la respuesta le llegará a la persona que escribió.\n" : '');

$fallo = enviar_smtp($cfg, $destino, "Consulta web · $asunto · $nombre", $cuerpo, $nombre, $email);
if ($fallo !== '') {
    error_log("contacto.php: no se pudo enviar el correo (paso: $fallo)");
    responder(502, false, 'No se ha podido enviar el mensaje. ' . AVISO_ALTERNATIVA);
}

responder(200, true, 'Mensaje enviado. Te responderé lo antes posible.');
