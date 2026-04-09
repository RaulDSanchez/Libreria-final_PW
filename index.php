<?php
require_once 'config/conexion.php';
$pageTitle = 'Catálogo de libros';

$pdo  = getConexion();

// Obtener todos los libros con PDO query
$stmt = $pdo->query(
    "SELECT t.id_titulo, t.titulo, t.tipo, t.precio,
            t.total_ventas, t.fecha_pub, t.notas,
            GROUP_CONCAT(CONCAT(TRIM(a.nombre), ' ', TRIM(a.apellido)) SEPARATOR ', ') AS autores
     FROM titulos t
     LEFT JOIN titulo_autor ta ON t.id_titulo = ta.id_titulo
     LEFT JOIN autores a       ON ta.id_autor  = a.id_autor
     GROUP BY t.id_titulo
     ORDER BY t.titulo ASC"
);
$libros = $stmt->fetchAll();
$total  = count($libros); // count() — total de libros

// Etiquetas legibles para los tipos
$tipos = [
    'business'     => 'Negocios',
    'mod_cook'     => 'Cocina moderna',
    'trad_cook'    => 'Cocina tradicional',
    'popular_comp' => 'Informática',
    'psychology'   => 'Psicología',
    'UNDECIDED'    => 'Sin clasificar',
];

$colores = [
    'business'     => 'primary',
    'mod_cook'     => 'success',
    'trad_cook'    => 'warning',
    'popular_comp' => 'info',
    'psychology'   => 'secondary',
    'UNDECIDED'    => 'dark',
];
?>
<?php require_once 'includes/header.php'; ?>

<!-- Hero de sección -->
<div class="section-hero mb-5">
  <div class="row align-items-center">
    <div class="col-lg-7">
      <h1 class="display-6 fw-bold mb-1">Catálogo de libros</h1>
      <p class="text-muted mb-0">Explora nuestra colección completa de títulos disponibles.</p>
    </div>
    <div class="col-lg-5 mt-3 mt-lg-0">
      <div class="input-group input-buscador">
        <span class="input-group-text bg-white border-end-0">
          <i class="bi bi-search text-muted"></i>
        </span>
        <input type="text" id="buscador" class="form-control border-start-0"
               placeholder="Buscar por título o autor...">
      </div>
    </div>
  </div>
</div>

<!-- Contador y filtros -->
<div class="d-flex flex-wrap align-items-center gap-2 mb-4">
  <span class="text-muted small" id="contadorLibros">
    Mostrando <strong><?= $total ?></strong> libro<?= $total !== 1 ? 's' : '' ?>
  </span>
  <div class="ms-auto d-flex flex-wrap gap-2">
    <button class="btn btn-sm btn-outline-secondary btn-filtro active" data-tipo="todos">
      Todos
    </button>
    <?php
    $tiposUsados = array_unique(array_column($libros, 'tipo'));
    foreach ($tiposUsados as $tipo):
        $label = $tipos[$tipo] ?? $tipo;
        $color = $colores[$tipo] ?? 'secondary';
    ?>
    <button class="btn btn-sm btn-outline-<?= $color ?> btn-filtro" data-tipo="<?= $tipo ?>">
      <?= $label ?>
    </button>
    <?php endforeach; ?>
  </div>
</div>

<!-- Grilla de libros -->
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4" id="listaLibros">
<?php foreach ($libros as $libro):
    $tipo  = $libro['tipo'];
    $color = $colores[$tipo] ?? 'secondary';
    $label = $tipos[$tipo]   ?? $tipo;
    $precio = $libro['precio'] !== null
        ? '$' . number_format((float)$libro['precio'], 2)
        : 'Precio no disponible';
    $ventas = $libro['total_ventas'] !== null
        ? number_format((int)$libro['total_ventas'])
        : '—';
    $fecha = date('d/m/Y', strtotime($libro['fecha_pub']));
?>
  <div class="col libro-card" data-tipo="<?= htmlspecialchars($tipo) ?>"
       data-titulo="<?= strtolower(htmlspecialchars($libro['titulo'])) ?>"
       data-autores="<?= strtolower(htmlspecialchars($libro['autores'] ?? '')) ?>">
    <div class="card h-100 libro-item">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="badge bg-<?= $color ?> badge-tipo"><?= $label ?></span>
          <span class="text-muted small"><?= htmlspecialchars($libro['id_titulo']) ?></span>
        </div>
        <h5 class="card-title"><?= htmlspecialchars($libro['titulo']) ?></h5>
        <?php if ($libro['autores']): ?>
          <p class="card-autores text-muted small mb-2">
            <i class="bi bi-person me-1"></i><?= htmlspecialchars($libro['autores']) ?>
          </p>
        <?php endif; ?>
        <p class="card-text text-muted small">
          <?= htmlspecialchars(mb_strimwidth($libro['notas'], 0, 120, '…')) ?>
        </p>
      </div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <span class="text-muted small"><i class="bi bi-currency-dollar me-1"></i>Precio</span>
          <strong><?= $precio ?></strong>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <span class="text-muted small"><i class="bi bi-graph-up me-1"></i>Ventas</span>
          <strong><?= $ventas ?></strong>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <span class="text-muted small"><i class="bi bi-calendar me-1"></i>Publicado</span>
          <strong><?= $fecha ?></strong>
        </li>
      </ul>
    </div>
  </div>
<?php endforeach; ?>
</div>

<!-- Mensaje sin resultados -->
<div id="sinResultados" class="text-center py-5 d-none">
  <i class="bi bi-search display-4 text-muted d-block mb-3"></i>
  <p class="text-muted">No se encontraron libros con ese criterio de búsqueda.</p>
</div>

<?php require_once 'includes/footer.php'; ?>
