/* ═══════════════════════════════════════════════
   LIBRERÍA ONLINE — scripts.js
   ═══════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', function () {

  // ─────────────────────────────────────────────
  // 1. BUSCADOR EN TIEMPO REAL — Página de libros
  // ─────────────────────────────────────────────
  var buscador = document.getElementById('buscador');
  if (buscador) {

    buscador.addEventListener('input', function () {
      filtrarLibros();
    });

    // ── Botones de filtro por tipo ──
    var botonesFiltro = document.querySelectorAll('.btn-filtro');
    botonesFiltro.forEach(function (btn) {
      btn.addEventListener('click', function () {
        botonesFiltro.forEach(function (b) { b.classList.remove('active'); });
        this.classList.add('active');
        filtrarLibros();
      });
    });

    function filtrarLibros() {
      var texto      = buscador.value.toLowerCase().trim();
      var tipoActivo = (document.querySelector('.btn-filtro.active') || {}).dataset.tipo || 'todos';
      var cards      = document.querySelectorAll('.libro-card');
      var visibles   = 0;

      cards.forEach(function (card) {
        var titulo   = card.dataset.titulo   || '';
        var autores  = card.dataset.autores  || '';
        var tipo     = card.dataset.tipo     || '';

        var coincideTexto = !texto || titulo.includes(texto) || autores.includes(texto);
        var coincideTipo  = tipoActivo === 'todos' || tipo === tipoActivo;
        var mostrar       = coincideTexto && coincideTipo;

        card.classList.toggle('oculto', !mostrar);
        if (mostrar) visibles++;
      });

      // Actualizar contador
      var contador = document.getElementById('contadorLibros');
      if (contador) {
        contador.innerHTML = 'Mostrando <strong>' + visibles + '</strong> libro' + (visibles !== 1 ? 's' : '');
      }

      // Mostrar/ocultar mensaje sin resultados
      var sinResultados = document.getElementById('sinResultados');
      if (sinResultados) {
        sinResultados.classList.toggle('d-none', visibles > 0);
      }
    }
  }

  // ─────────────────────────────────────────────
  // 2. BUSCADOR — Página de autores
  // ─────────────────────────────────────────────
  var buscadorAutores = document.getElementById('buscadorAutores');
  if (buscadorAutores) {
    buscadorAutores.addEventListener('input', function () {
      var texto   = this.value.toLowerCase().trim();
      var filas   = document.querySelectorAll('.autor-fila');
      var visibles = 0;

      filas.forEach(function (fila) {
        var nombre    = fila.dataset.nombre || '';
        var coincide  = !texto || nombre.includes(texto);
        fila.classList.toggle('oculto', !coincide);
        if (coincide) visibles++;
      });

      var sinResultados = document.getElementById('sinResultadosAutores');
      if (sinResultados) {
        sinResultados.classList.toggle('d-none', visibles > 0);
      }
    });
  }

  // ─────────────────────────────────────────────
  // 3. FORMULARIO DE CONTACTO — Validación JS
  // ─────────────────────────────────────────────
  var form = document.getElementById('formContacto');
  if (form) {

    // Contador de caracteres del comentario
    var comentario = document.getElementById('comentario');
    var charCount  = document.getElementById('charCount');
    if (comentario && charCount) {
      comentario.addEventListener('input', function () {
        charCount.textContent = this.value.length;
        charCount.style.color = this.value.length < 10 ? '#dc3545' : '#6c757d';
      });
    }

    // Validación antes de enviar
    form.addEventListener('submit', function (e) {
      var campos   = form.querySelectorAll('[required]');
      var valido   = true;

      campos.forEach(function (campo) {
        var valor = campo.value.trim();
        var ok    = valor.length > 0;

        // Validación extra para email
        if (campo.type === 'email' && ok) {
          ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor);
        }

        // Validación mínimo de comentario
        if (campo.id === 'comentario' && ok) {
          ok = valor.length >= 10;
        }

        campo.classList.toggle('is-invalid', !ok);
        campo.classList.toggle('is-valid',   ok);
        if (!ok) valido = false;
      });

      if (!valido) {
        e.preventDefault();
        // Hacer scroll al primer campo inválido
        var primerError = form.querySelector('.is-invalid');
        if (primerError) {
          primerError.scrollIntoView({ behavior: 'smooth', block: 'center' });
          primerError.focus();
        }
      } else {
        // Deshabilitar botón para evitar doble envío
        var btnEnviar = document.getElementById('btnEnviar');
        if (btnEnviar) {
          btnEnviar.disabled = true;
          btnEnviar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';
        }
      }
    });

    // Limpiar estado al escribir
    form.querySelectorAll('.form-control').forEach(function (campo) {
      campo.addEventListener('input', function () {
        this.classList.remove('is-invalid', 'is-valid');
      });
    });
  }

  // ─────────────────────────────────────────────
  // 4. NAVBAR — Resaltar página activa al cargar
  // ─────────────────────────────────────────────
  var navLinks = document.querySelectorAll('.nav-link');
  navLinks.forEach(function (link) {
    if (link.href === window.location.href) {
      link.classList.add('active');
    }
  });

});
