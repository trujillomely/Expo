<aside class="panel-sidebar gerente">
    <div class="sidebar-brand">
        <img src="assets/img/Logo.png" alt="Arco Seguros">
        <div>
            <h2>Arco Seguros</h2>
            <p>Gerente</p>
        </div>
    </div>
    <nav class="sidebar-nav">
        <a href="#"><i class="bi bi-people"></i>Clientes</a>
        <a href="#"><i class="bi bi-file-earmark-text"></i>Pólizas</a>
        <a href="#"><i class="bi bi-file-earmark-medical"></i>Reclamos</a>
        <a href="#"><i class="bi bi-wallet2"></i>Pagos</a>
        
        <a href="?url=gerente/aseguradoras"><i class="bi bi-shield-check"></i>Aseguradoras</a>
        <a href="?url=gerente/proveedores"><i class="bi bi-building"></i>Proveedores</a>
        <a href="?url=gerente/servicios"><i class="bi bi-briefcase"></i>Servicios</a>

        <details class="sidebar-dropdown-details">
           <summary><i class="bi bi-gear-fill"></i>Configuración <i class="bi bi-chevron-down arrow-dropdown"></i></summary>
            <div class="dropdown-subnav">
                <a href="?url=gerente/notificaciones"><i class="bi bi-bell"></i>Notificaciones</a>
                <a href="?url=gerente/reportes"><i class="bi bi-file-earmark-bar-graph"></i>Reportes</a>
                <a href="?url=gerente/perfil"><i class="bi bi-person-circle"></i>Perfil</a>
            </div>
        </details>
    </nav>
    <div class="sidebar-footer">
        <a href="?url=logout"><i class="bi bi-box-arrow-right"></i>Cerrar sesión</a>
    </div>
</aside>

<style>
    .sidebar-dropdown-details summary::-webkit-details-marker {
        display: none;
    }
    .sidebar-dropdown-details summary {
        list-style: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        padding: 10px 15px; 
        color: inherit;
        text-decoration: none;
        font-weight: inherit;
    }

    .sidebar-dropdown-details summary i:first-child {
        margin-right: 10px;
    }
    .sidebar-dropdown-details .dropdown-subnav {
        display: flex;
        flex-direction: column;
        padding-left: 20px; 
        background: rgba(0, 0, 0, 0.05); 
    }

    .sidebar-dropdown-details .dropdown-subnav a {
        padding: 8px 15px;
        font-size: 0.95em;
    }
    .sidebar-dropdown-details[open] .arrow-dropdown {
        transform: rotate(180deg);
    }
    .arrow-dropdown {
        transition: transform 0.2s ease;
        font-size: 0.85em;
    }
</style>