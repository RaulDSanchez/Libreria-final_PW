<?php
require_once 'config/conexion.php';
$pageTitle = 'Contacto';

$mensaje  = '';
$tipo_msg = '';
$datos    = ['nombre' => '', 'correo' => '', 'asunto' => '', 'comentario' => ''];

// ── Procesar formulario (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recoger y limpiar datos
    $datos['nombre']     = trim($_POST['nombre']     ?? '');
    $datos['correo']     = trim($_POST['correo']     ?? '');
    $datos['asunto']     = trim($_POST['asunto']     ?? '');
    $datos['comentario'] = trim($_POST['comentario'] ?? '');

    $errores = [];

    // Validaciones
    if (empty($datos['nombre']))
        $errores[] = 'El nombre es obligatorio.';

    if (empty($datos['correo']))
        $errores[] = 'El correo es obligatorio.';
    elseif (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL))
        $errores[] = 'El correo electrónico no tiene un formato válido.';

    if (empty($datos['asunto']))
        $errores[] = 'El asunto es obligatorio.';

    if (empty($datos['comentario']))
        $errores[] = 'El comentario es obligatorio.';
    elseif (strlen($datos['comentario']) < 10)
        $errores[] = 'El comentario debe tener al menos 10 caracteres.';

    if (empty($errores)) {
        try {
            $pdo = getConexion();

            // Sentencia preparada PDO (evita inyección SQL)
            $sql  = "INSERT INTO contacto (nombre, correo, asunto, comentario)
                     VALUES (:nombre, :correo, :asunto, :comentario)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre'     => $datos['nombre'],
                ':correo'     => $datos['correo'],
                ':asunto'     => $datos['asunto'],
                ':comentario' => $datos['comentario'],
            ]);

            $mensaje  = '¡Mensaje enviado correctamente! Nos pondremos en contacto a la brevedad posible.';
            $tipo_msg = 'success';
            // Limpiar campos tras éxito
            $datos = ['nombre' => '', 'correo' => '', 'asunto' => '', 'comentario' => ''];

        } catch (PDOException $e) {
            $mensaje  = 'Error al guardar el mensaje: ' . $e->getMessage();
            $tipo_msg = 'danger';
        }
    } else {
        $mensaje  = implode('<br>', $errores);
        $tipo_msg = 'danger';
    }
}
?>
<?php require_once 'includes/header.php'; ?>

<div class="section-hero mb-5">
  <div class="row">
    <div class="col-lg-7">
      <h1 class="display-6 fw-bold mb-1">Contáctanos</h1>
      <p class="text-muted">Tienes alguna pregunta sobre nuestro catálogo? Escríbenos y te responderemos pronto.</p>
    </div>
  </div>
</div>

<div class="row g-5">

  <!-- Formulario -->
  <div class="col-lg-7">

    <?php if ($mensaje): ?>
      <div class="alert alert-<?= $tipo_msg ?> alert-dismissible fade show" role="alert">
        <i class="bi bi-<?= $tipo_msg === 'success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
        <?= $mensaje ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-body p-4">
        <form method="POST" action="contacto.php" id="formContacto" novalidate>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="nombre" class="form-label fw-semibold">
                <i class="bi bi-person me-1 text-muted"></i>Nombre completo
              </label>
              <input type="text" class="form-control" id="nombre" name="nombre"
                     value="<?= htmlspecialchars($datos['nombre']) ?>"
                     placeholder="Ej: Juan Pérez" required>
              <div class="invalid-feedback">El nombre es obligatorio.</div>
            </div>
            <div class="col-md-6">
              <label for="correo" class="form-label fw-semibold">
                <i class="bi bi-envelope me-1 text-muted"></i>Correo electrónico
              </label>
              <input type="email" class="form-control" id="correo" name="correo"
                     value="<?= htmlspecialchars($datos['correo']) ?>"
                     placeholder="Ej: juan@email.com" required>
              <div class="invalid-feedback">Ingresa un correo válido.</div>
            </div>
          </div>

          <div class="mb-3">
            <label for="asunto" class="form-label fw-semibold">
              <i class="bi bi-chat-left-text me-1 text-muted"></i>Asunto
            </label>
            <input type="text" class="form-control" id="asunto" name="asunto"
                   value="<?= htmlspecialchars($datos['asunto']) ?>"
                   placeholder="Ej: Consulta sobre disponibilidad de libros" required>
            <div class="invalid-feedback">El asunto es obligatorio.</div>
          </div>

          <div class="mb-4">
            <label for="comentario" class="form-label fw-semibold">
              <i class="bi bi-pencil-square me-1 text-muted"></i>Comentario
            </label>
            <textarea class="form-control" id="comentario" name="comentario"
                      rows="5" placeholder="Escribe tu mensaje aquí..."
                      required><?= htmlspecialchars($datos['comentario']) ?></textarea>
            <div class="invalid-feedback">El comentario debe tener al menos 10 caracteres.</div>
            <div class="form-text text-end">
              <span id="charCount">0</span> caracteres
            </div>
          </div>

          <button type="submit" class="btn btn-dark w-100 btn-lg" id="btnEnviar">
            <i class="bi bi-send me-2"></i>Enviar mensaje
          </button>

        </form>
      </div>
    </div>
  </div>

  <!-- Información de contacto -->
  <div class="col-lg-5">
    <h5 class="fw-semibold mb-4">Información de contacto</h5>

    <div class="d-flex gap-3 mb-4">
      <div class="info-icon"><i class="bi bi-geo-alt-fill"></i></div>
      <div>
        <div class="fw-semibold">Dirección</div>
        <div class="text-muted small">Av. San Vicente, Santo Domingo, República Dominicana</div>
      </div>
    </div>

    <div class="d-flex gap-3 mb-4">
      <div class="info-icon"><i class="bi bi-telephone-fill"></i></div>
      <div>
        <div class="fw-semibold">Teléfono</div>
        <div class="text-muted small">+1 (809) 555-0100</div>
      </div>
    </div>

    <div class="d-flex gap-3 mb-4">
      <div class="info-icon"><i class="bi bi-envelope-fill"></i></div>
      <div>
        <div class="fw-semibold">Correo electrónico</div>
        <div class="text-muted small">info@libreria-PW.com</div>
      </div>
    </div>

    <div class="d-flex gap-3 mb-4">
      <div class="info-icon"><i class="bi bi-clock-fill"></i></div>
      <div>
        <div class="fw-semibold">Horario de atención</div>
        <div class="text-muted small">Lunes a Viernes: 8:00 AM – 6:00 PM</div>
        <div class="text-muted small">Sábado: 9:00 AM – 1:00 PM</div>
      </div>
    </div>

    <!-- Mensajes recientes enviados -->
    <?php
    try {
        $pdo   = getConexion();
        $stmt2 = $pdo->query("SELECT COUNT(*) AS total FROM contacto");
        $row   = $stmt2->fetch();
        if ($row && $row['total'] > 0):
    ?>
    <div class="alert alert-light border mt-4">
      <i class="bi bi-chat-dots me-2 text-success"></i>
      Hemos recibido <strong><?= $row['total'] ?></strong> mensaje<?= $row['total'] != 1 ? 's' : '' ?> de nuestros usuarios.
    </div>
    <?php endif; } catch (PDOException $e) { /* silencioso */ } ?>

  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
