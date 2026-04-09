<?php
/**
 * Backend para Formulario de Contacto - Meta Digital Studio
 * Procesa el lead y redirige al usuario para cierre de venta.
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = strip_tags(trim($_POST["nombre"]));
    $servicio = strip_tags(trim($_POST["servicio"]));
    $mensaje = strip_tags(trim($_POST["mensaje"]));

    // 1. Simulación de guardado / Notificación
    // En un entorno real, aquí usaríamos mail() o una base de datos.
    // Para MDS, priorizamos el cierre por WhatsApp.

    // 2. Construcción de URL de WhatsApp para "Cierre de Venta"
    $wa_phone = "573012198285";
    $text = "Hola MDS, acabo de enviar el formulario web.%0A%0A"
          . "*Nombre:* " . urlencode($nombre) . "%0A"
          . "*Servicio:* " . urlencode($servicio) . "%0A"
          . "*Mensaje:* " . urlencode($mensaje);

    $wa_url = "https://wa.me/{$wa_phone}?text={$text}";

    // 3. Redirección inmediata para experiencia Premium
    header("Location: $wa_url");
    exit;
} else {
    // Si intentan entrar directo, redirigir a Home
    header("Location: index.html");
    exit;
}
?>
