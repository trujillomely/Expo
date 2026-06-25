<aside class="panel-sidebar cliente">
    <div class="sidebar-brand">
        <img src="assets/img/logo.png" alt="Arco Seguros">
        <div>
            <h2>Arco Seguros</h2>
            <p>Cliente</p>
        </div>
    </div>

    <nav class="sidebar-nav">
        <a href="?url=cliente/dashboard" class="active"><i class="bi bi-house"></i>Inicio</a>
        <a href="#"><i class="bi bi-file-earmark-text"></i>Mis pólizas</a>
        <a href="#"><i class="bi bi-file-earmark-medical"></i>Reclamos</a>
        <a href="#"><i class="bi bi-wallet2"></i>Pagos</a>
        <a href="#"><i class="bi bi-file-earmark-word"></i>Formulario</a>
        <a href="#"><i class="bi bi-building"></i>Servicios</a>
        <a href="#"><i class="bi bi-bar-chart-line"></i>Reportes</a>
        <div class="sidebar-section">
            <button type="button" class="sidebar-section-title" data-toggle="subnav">
                <span><i class="bi bi-gear"></i>Configuracion</span>
                <i class="bi bi-caret-right sidebar-section-caret"></i>
            </button>
            <div class="sidebar-subnav">
                <a href="#"><i class="bi bi-bell"></i>Notificaciones</a>
                <a href="#"><i class="bi bi-person"></i>Perfil</a>
            </div>
        </div>
    </nav>

    <div class="sidebar-footer">
        <a href="?url=logout"><i class="bi bi-box-arrow-right"></i>Cerrar sesión</a>
    </div>
    
    <script>
         // Expandir/cerrar secciones como acordeón
        document.querySelectorAll('.sidebar-section-title').forEach(function (title) {
            title.addEventListener('click', function () {
                const section = title.closest('.sidebar-section');

                // Cerrar todas las demás secciones
                document.querySelectorAll('.sidebar-section').forEach(function (s) {
                    if (s !== section) {
                        s.classList.remove('expanded');
                    }
                });

                // Alternar la sección actual
                section.classList.toggle('expanded');
            });
        });
    </script>
</aside>
