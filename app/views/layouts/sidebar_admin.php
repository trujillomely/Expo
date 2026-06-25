 <!-- ── Sidebar ── -->
    <aside class="dash-sidebar" id="dashSidebar">
        <div class="sidebar-brand">
            <img src="<?= URL ?>assets/img/logotipo-removebg-preview.png" alt="Arco">
            <div class="sidebar-brand-text">
                <h2>Arco Seguros</h2>
                <p>Sistema de Gestión</p>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="?url=admin/dashboard" class="active"><i class="bi bi-house-door"></i>Dashboard</a>

            <div class="sidebar-section" data-section>
                <button type="button" class="sidebar-section-title" data-toggle="subnav">
                    <span class="title-left"><i class="bi bi-people"></i>Usuarios y Roles</span>
                    <i class="bi bi-caret-right sidebar-section-caret"></i>
                </button>
                <div class="sidebar-subnav">
                    <a href="?url=admin/users">Usuarios</a>
                    <a href="?url=admin/roles">Roles</a>
                    <a href="?url=admin/permissions">Permisos</a>
                </div>
            </div>

            <div class="sidebar-section" data-section>
                <button type="button" class="sidebar-section-title" data-toggle="subnav">
                    <span class="title-left"><i class="bi bi-building"></i>Aseguradoras</span>
                    <i class="bi bi-caret-right sidebar-section-caret"></i>
                </button>
                <div class="sidebar-subnav">
                    <a href="?url=admin/insurance-companies">Aseguradoras</a>
                    <a href="?url=admin/insurance-types">Tipos de Seguro</a>
                    <a href="?url=admin/insurance-categories">Categorías</a>
                    <a href="?url=admin/providers">Proveedores</a>
                </div>
            </div>

            <div class="sidebar-section" data-section>
                <button type="button" class="sidebar-section-title" data-toggle="subnav">
                    <span class="title-left"><i class="bi bi-file-earmark-check"></i>Pólizas</span>
                    <i class="bi bi-caret-right sidebar-section-caret"></i>
                </button>
                <div class="sidebar-subnav">
                    <a href="?url=admin/policy">Pólizas</a>
                    <a href="?url=admin/coverages">Coberturas</a>
                    <a href="?url=admin/beneficiaries">Beneficiarios</a>
                    <a href="?url=admin/policy-documents">Documentos</a>
                </div>
            </div>

            <div class="sidebar-section" data-section>
                <button type="button" class="sidebar-section-title" data-toggle="subnav">
                    <span class="title-left"><i class="bi bi-credit-card"></i>Pagos y Cobros</span>
                    <i class="bi bi-caret-right sidebar-section-caret"></i>
                </button>
                <div class="sidebar-subnav">
                    <a href="?url=admin/payment-calendar">Calendario</a>
                    <a href="?url=admin/transactions">Transacciones</a>
                    <a href="?url=admin/payment-methods">Métodos de Pago</a>
                </div>
            </div>

            <div class="sidebar-section" data-section>
                <button type="button" class="sidebar-section-title" data-toggle="subnav">
                    <span class="title-left"><i class="bi bi-shield-exclamation"></i>Reclamos</span>
                    <i class="bi bi-caret-right sidebar-section-caret"></i>
                </button>
                <div class="sidebar-subnav">
                    <a href="?url=admin/claims">Reclamos</a>
                    <a href="?url=admin/claim-types">Tipos de Reclamo</a>
                    <a href="?url=admin/claim-payments">Pagos</a>
                </div>
            </div>

            <div class="sidebar-section" data-section>
                <button type="button" class="sidebar-section-title" data-toggle="subnav">
                    <span class="title-left"><i class="bi bi-hospital"></i>Servicios</span>
                    <i class="bi bi-caret-right sidebar-section-caret"></i>
                </button>
                <div class="sidebar-subnav">
                    <a href="?url=admin/services">Servicios</a>
                    <a href="?url=admin/service-categories">Categorías</a>
                    <a href="?url=admin/locations">Ubicaciones</a>
                </div>
            </div>

            <div class="sidebar-section" data-section>
                <button type="button" class="sidebar-section-title" data-toggle="subnav">
                    <span class="title-left"><i class="bi bi-file-earmark-text"></i>Formularios</span>
                    <i class="bi bi-caret-right sidebar-section-caret"></i>
                </button>
                <div class="sidebar-subnav">
                    <a href="?url=admin/form-types">Tipos</a>
                    <a href="?url=admin/form-builder">Constructor</a>
                    <a href="?url=admin/form-versions">Versiones</a>
                    <a href="?url=admin/form-submissions">Envíos</a>
                </div>
            </div>

            <a href="#"><i class="bi bi-bell"></i>Notificaciones <span style="margin-left:auto;background:#ef4444;color:#fff;font-size:.65rem;padding:2px 6px;border-radius:10px;font-weight:700;">8</span></a>
            <a href="#"><i class="bi bi-bar-chart-line"></i>Reportes</a>
            <a href="#"><i class="bi bi-gear"></i>Configuración</a>
        </nav>

        <div class="sidebar-footer">
            <a href="?url=logout"><i class="bi bi-box-arrow-right"></i>Cerrar sesión</a>
        </div>
    </aside>
