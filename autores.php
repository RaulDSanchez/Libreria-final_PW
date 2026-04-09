<?php
require_once 'config/conexion.php';
$pageTitle = 'Autores';

$pdo = getConexion();

// Consulta PDO: autores con cantidad de libros
$stmt = $pdo->query(
    "SELECT a.id_autor, TRIM(a.nombre) AS nombre, TRIM(a.apellido) AS apellido,
            a.ciudad, a.estado, a.pais, a.telefono, a.cod_postal,
            COUNT(ta.id_titulo) AS num_libros
     FROM autores a
     LEFT JOIN titulo_autor ta ON a.id_autor = ta.id_autor
     GROUP BY a.id_autor
     ORDER BY a.apellido ASC, a.nombre ASC"
);
$autores = $stmt->fetchAll();
$total   = count($autores); // count() — total de autores
?>
<?php require_once 'includes/header.php'; ?>

<!-- Hero de sección -->
<div class="section-hero mb-5">
  <div class="row align-items-center">
    <div class="col-lg-8">
      <h1 class="display-6 fw-bold mb-1">Autores registrados</h1>
      <p class="text-muted mb-0">Conoce a los <?= $total ?> autores que forman parte de nuestra librería.</p>
    </div>
    <div class="col-lg-4 mt-3 mt-lg-0">
      <div class="input-group input-buscador">
        <span class="input-group-text bg-white border-end-0">
          <i class="bi bi-search text-muted"></i>
        </span>
        <input type="text" id="buscadorAutores" class="form-control border-start-0"
               placeholder="Buscar autor...">
      </div>
    </div>
  </div>
</div>

<!-- Estadística rápida -->
<div class="row g-3 mb-5">
  <div class="col-6 col-md-3">
    <div class="stat-card text-center">
      <div class="stat-number"><?= $total ?></div>
      <div class="stat-label">Total de autores</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <?php
    $conLibros = count(array_filter($autores, fn($a) => $a['num_libros'] > 0));
    ?>
    <div class="stat-card text-center">
      <div class="stat-number"><?= $conLibros ?></div>
      <div class="stat-label">Con libros publicados</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <?php
    $paises = array_unique(array_column($autores, 'pais'));
    ?>
    <div class="stat-card text-center">
      <div class="stat-number"><?= count($paises) ?></div>
      <div class="stat-label">Países representados</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <?php
    $totalLibros = array_sum(array_column($autores, 'num_libros'));
    ?>
    <div class="stat-card text-center">
      <div class="stat-number"><?= $totalLibros ?></div>
      <div class="stat-label">Libros en total</div>
    </div>
  </div>
</div>

<!-- Tabla de autores -->
<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0" id="tablaAutores">
        <thead class="table-dark">
          <tr>
            <th class="ps-4">Autor</th>
            <th>Ciudad</th>
            <th>Estado</th>
            <th>País</th>
            <th>Teléfono</th>
            <th class="text-center">Libros</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($autores as $autor): ?>
          <tr class="autor-fila"
              data-nombre="<?= strtolower(htmlspecialchars($autor['nombre'] . ' ' . $autor['apellido'])) ?>">
            <td class="ps-4">
              <div class="d-flex align-items-center gap-3">
                <div class="avatar-inicial">
                  <?= strtoupper(mb_substr($autor['nombre'], 0, 1)) ?>
                </div>
                <div>
                  <div class="fw-semibold">
                    <?= htmlspecialchars($autor['apellido']) ?>,
                    <?= htmlspecialchars($autor['nombre']) ?>
                  </div>
                  <div class="text-muted small"><?= htmlspecialchars($autor['id_autor']) ?></div>
                </div>
              </div>
            </td>
            <td><?= htmlspecialchars($autor['ciudad']) ?></td>
            <td><?= htmlspecialchars($autor['estado']) ?></td>
            <td>
              <span class="badge bg-light text-dark border">
                <?= htmlspecialchars($autor['pais']) ?>
              </span>
            </td>
            <td class="text-muted small"><?= htmlspecialchars($autor['telefono']) ?></td>
            <td class="text-center">
              <?php if ($autor['num_libros'] > 0): ?>
                <span class="badge bg-success rounded-pill"><?= $autor['num_libros'] ?></span>
              <?php else: ?>
                <span class="text-muted">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Mensaje sin resultados -->
<div id="sinResultadosAutores" class="text-center py-5 d-none">
  <i class="bi bi-person-x display-4 text-muted d-block mb-3"></i>
  <p class="text-muted">No se encontró ningún autor con ese nombre.</p>
</div>

<?php require_once 'includes/footer.php'; ?>
