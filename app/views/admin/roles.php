<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roles | Panel Administrador</title>
    <link rel="stylesheet" href="<?= URL ?>assets/css/panel.css">
    <link rel="stylesheet" href="<?= URL ?>assets/css/roles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>

<div class="dash-layout">

    <?php include ROOT_PATH . '/app/views/layouts/sidebar_admin.php'; ?>

    <div class="dash-main">

        <!-- Topbar -->
        <header class="dash-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle-btn" id="sidebarToggle" aria-label="Menú">
                    <i class="bi bi-list" style="font-size:1.2rem;"></i>
                </button>
                <div>
                    <h1>Roles</h1>
                    <p>Gestión de permisos y acceso</p>
                </div>
            </div>
            <div class="topbar-right">
                <a href="?url=logout" class="topbar-logout" title="Cerrar sesión">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </header>

        <!-- Contenido -->
        <div class="dash-content">

            <!-- Encabezado + botón -->
            <div class="roles-page-header">
                <div class="roles-page-header-text">
                    <h2>Gestión de Roles</h2>
                    <p>Define los permisos y niveles de acceso para cada tipo de usuario.</p>
                </div>
                <button class="btn-agregar" onclick="openModal()">
                    <i class="bi bi-plus-lg"></i> Agregar Rol
                </button>
            </div>

            <!-- Stats -->
            <div class="roles-stats">
                <div class="rstat-card">
                    <div class="rstat-icon"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <div class="rstat-label">Total de Roles</div>
                        <div class="rstat-value">6 Roles</div>
                    </div>
                </div>
                <div class="rstat-card">
                    <div class="rstat-icon"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="rstat-label">Usuarios Asignados</div>
                        <div class="rstat-value">24 Usuarios</div>
                    </div>
                </div>
                <div class="rstat-card">
                    <div class="rstat-icon"><i class="bi bi-key"></i></div>
                    <div>
                        <div class="rstat-label">Permisos Activos</div>
                        <div class="rstat-value">18 Permisos</div>
                    </div>
                </div>
            </div>

            <!-- Cards de roles -->
            <div class="roles-grid">

                <?php
                // Datos de muestra si no hay BD
                $rolesData = !empty($roles) ? $roles : [
                    ['id'=>1,'name'=>'Administrador','description'=>'Acceso total a la plataforma. Puede gestionar usuarios, roles, pólizas y configuración del sistema.','users_count'=>4,'icon'=>'admin','bi'=>'shield-fill-check'],
                    ['id'=>2,'name'=>'Gerente','description'=>'Gestión de clientes, pólizas y reportes. Sin acceso a configuración del sistema.','users_count'=>3,'icon'=>'gerente','bi'=>'person-badge'],
                    ['id'=>3,'name'=>'Agente Senior','description'=>'Puede crear y editar pólizas, gestionar reclamos y ver reportes de su cartera.','users_count'=>8,'icon'=>'senior','bi'=>'award'],
                    ['id'=>4,'name'=>'Agente','description'=>'Gestión básica de pólizas y clientes asignados. Sin acceso a reportes globales.','users_count'=>7,'icon'=>'agente','bi'=>'person-workspace'],
                    ['id'=>5,'name'=>'Visualizador','description'=>'Solo lectura. Puede consultar pólizas y clientes pero no realizar modificaciones.','users_count'=>2,'icon'=>'visual','bi'=>'eye'],
                    ['id'=>6,'name'=>'Cliente','description'=>'Acceso al portal del cliente. Puede ver sus pólizas, reclamos y documentos.','users_count'=>0,'icon'=>'cliente','bi'=>'person'],
                ];
                foreach($rolesData as $rol):
                    $cls = $rol['icon'] ?? 'visual';
                    $bi  = $rol['bi']   ?? 'shield';
                ?>
                <div class="rol-card">
                    <div class="rol-card-top">
                        <div class="rol-card-icon <?= $cls ?>">
                            <i class="bi bi-<?= $bi ?>"></i>
                        </div>
                        <div class="rol-card-actions">
                            <button class="rol-action-btn" title="Editar"
                                onclick='openModalEdit(<?= json_encode($rol) ?>)'>
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="rol-action-btn danger" title="Eliminar"
                                onclick="confirmDelete(<?= (int)$rol['id'] ?>)">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <div class="rol-card-name"><?= htmlspecialchars($rol['name']) ?></div>
                        <div class="rol-card-desc"><?= htmlspecialchars($rol['description']) ?></div>
                    </div>
                    <div class="rol-card-meta">
                        <span class="rol-users-count">
                            <i class="bi bi-people"></i>
                            <?= (int)$rol['users_count'] ?> usuario<?= $rol['users_count'] != 1 ? 's' : '' ?>
                        </span>
                        <span class="rol-badge-card activo">Activo</span>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>

            <!-- Tabla detallada -->
            <div class="roles-table-card">

                <div class="roles-table-header">
                    <span class="roles-table-title">Detalle de Roles y Permisos</span>
                    <div class="roles-search">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchRoles" placeholder="Buscar rol..." oninput="searchTable(this.value)">
                    </div>
                </div>

                <div class="roles-table-wrap">
                    <table class="roles-table" id="rolesTable">
                        <thead>
                            <tr>
                                <th>Rol</th>
                                <th>Descripción</th>
                                <th>Permisos</th>
                                <th>Usuarios</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $permsMap = [
                                'Administrador' => ['Pólizas','Reclamos','Usuarios','Roles','Config','Reportes'],
                                'Gerente'       => ['Pólizas','Reclamos','Clientes','Reportes'],
                                'Agente Senior' => ['Pólizas','Reclamos','Clientes'],
                                'Agente'        => ['Pólizas','Clientes'],
                                'Visualizador'  => ['Ver Pólizas','Ver Clientes'],
                                'Cliente'       => ['Portal'],
                            ];
                            foreach($rolesData as $rol):
                                $cls   = $rol['icon'] ?? 'visual';
                                $bi    = $rol['bi']   ?? 'shield';
                                $perms = $permsMap[$rol['name']] ?? ['Básico'];
                                $shown = array_slice($perms, 0, 3);
                                $extra = count($perms) - 3;
                            ?>
                            <tr>
                                <td>
                                    <div class="rt-name-cell">
                                        <div class="rt-icon <?= $cls ?>">
                                            <i class="bi bi-<?= $bi ?>"></i>
                                        </div>
                                        <div>
                                            <div class="rt-name"><?= htmlspecialchars($rol['name']) ?></div>
                                            <div class="rt-id">ID: <?= (int)$rol['id'] ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="max-width:220px;color:var(--arco-siena);font-size:.82rem;line-height:1.4;">
                                    <?= htmlspecialchars($rol['description']) ?>
                                </td>
                                <td>
                                    <div class="perms-list">
                                        <?php foreach($shown as $p): ?>
                                            <span class="perm-chip"><?= htmlspecialchars($p) ?></span>
                                        <?php endforeach; ?>
                                        <?php if($extra > 0): ?>
                                            <span class="perm-chip more">+<?= $extra ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span style="font-weight:600;"><?= (int)$rol['users_count'] ?></span>
                                    <span style="color:var(--arco-siena);font-size:.8rem;"> usuarios</span>
                                </td>
                                <td>
                                    <span class="rol-badge-card activo">Activo</span>
                                </td>
                                <td>
                                    <div class="rt-action-wrap">
                                        <button class="rt-actions-btn" onclick="toggleDropdown(this)">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <div class="rt-dropdown">
                                            <button onclick='openModalEdit(<?= json_encode($rol) ?>)'>
                                                <i class="bi bi-pencil"></i> Editar
                                            </button>
                                            <button class="danger" onclick="confirmDelete(<?= (int)$rol['id'] ?>)">
                                                <i class="bi bi-trash"></i> Eliminar
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            </div>

        </div><!-- /dash-content -->
    </div><!-- /dash-main -->
</div><!-- /dash-layout -->

<!-- ── Modal Agregar / Editar Rol ── -->
<div class="rm-modal-overlay" id="rolModal">
    <div class="rm-modal">
        <div class="rm-modal-header">
            <h3 id="modalTitle">Agregar Rol</h3>
            <button class="rm-modal-close" onclick="closeModal()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form id="rolForm" onsubmit="submitForm(event)">
            <input type="hidden" id="rol_id" name="id">
            <div class="rm-modal-body">

                <div class="rm-form-group">
                    <label>Nombre del Rol</label>
                    <input type="text" id="rol_name" name="name" placeholder="Ej. Supervisor" required>
                </div>

                <div class="rm-form-group">
                    <label>Descripción</label>
                    <textarea id="rol_desc" name="description" rows="3"
                        placeholder="Describe las responsabilidades y alcance de este rol..."></textarea>
                </div>

                <div class="rm-form-group">
                    <label>Permisos del Rol</label>
                    <div class="perms-check-grid">
                        <label class="perm-check-item">
                            <input type="checkbox" name="perms[]" value="polizas"> Pólizas
                        </label>
                        <label class="perm-check-item">
                            <input type="checkbox" name="perms[]" value="reclamos"> Reclamos
                        </label>
                        <label class="perm-check-item">
                            <input type="checkbox" name="perms[]" value="clientes"> Clientes
                        </label>
                        <label class="perm-check-item">
                            <input type="checkbox" name="perms[]" value="usuarios"> Usuarios
                        </label>
                        <label class="perm-check-item">
                            <input type="checkbox" name="perms[]" value="roles"> Roles
                        </label>
                        <label class="perm-check-item">
                            <input type="checkbox" name="perms[]" value="reportes"> Reportes
                        </label>
                        <label class="perm-check-item">
                            <input type="checkbox" name="perms[]" value="pagos"> Pagos y Cobros
                        </label>
                        <label class="perm-check-item">
                            <input type="checkbox" name="perms[]" value="config"> Configuración
                        </label>
                    </div>
                </div>

            </div>
            <div class="rm-modal-footer">
                <button type="button" class="btn-cancelar" onclick="closeModal()">Cancelar</button>
                <button type="submit" class="btn-guardar">Guardar Rol</button>
            </div>
        </form>
    </div>
</div>

<script>
// ── Sidebar ──
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
    document.getElementById('dashSidebar').classList.toggle('active');
    document.querySelector('.dash-layout').classList.toggle('sidebar-open');
});

document.querySelector('.dash-layout')?.addEventListener('click', (e) => {
    const layout = e.currentTarget;
    if (layout.classList.contains('sidebar-open') && !e.target.closest('.dash-sidebar')) {
        document.getElementById('dashSidebar').classList.remove('active');
        layout.classList.remove('sidebar-open');
    }
});

// ── Accordion sidebar ──
document.querySelectorAll('[data-section] .sidebar-section-title').forEach(btn => {
    btn.addEventListener('click', () => {
        const section = btn.closest('[data-section]');
        const isOpen  = section.classList.contains('expanded');
        document.querySelectorAll('[data-section]').forEach(s => s.classList.remove('expanded'));
        if (!isOpen) section.classList.add('expanded');
    });
});

// ── Dropdown de acciones ──
function toggleDropdown(btn) {
    const drop   = btn.nextElementSibling;
    const isOpen = drop.classList.contains('open');
    document.querySelectorAll('.rt-dropdown.open').forEach(d => d.classList.remove('open'));
    if (!isOpen) drop.classList.add('open');
}

document.addEventListener('click', (e) => {
    if (!e.target.closest('.rt-action-wrap')) {
        document.querySelectorAll('.rt-dropdown.open').forEach(d => d.classList.remove('open'));
    }
});

// ── Búsqueda en tabla ──
function searchTable(q) {
    const term = q.toLowerCase();
    document.querySelectorAll('#rolesTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
}

// ── Modal ──
function openModal() {
    document.getElementById('modalTitle').textContent = 'Agregar Rol';
    document.getElementById('rol_id').value = '';
    document.getElementById('rolForm').reset();
    document.getElementById('rolModal').classList.add('open');
}

function openModalEdit(rol) {
    document.getElementById('modalTitle').textContent = 'Editar Rol';
    document.getElementById('rol_id').value   = rol.id   ?? '';
    document.getElementById('rol_name').value = rol.name ?? '';
    document.getElementById('rol_desc').value = rol.description ?? '';
    // Reset checkboxes
    document.querySelectorAll('.perms-check-grid input').forEach(cb => cb.checked = false);
    document.getElementById('rolModal').classList.add('open');
}

function closeModal() {
    document.getElementById('rolModal').classList.remove('open');
}

document.getElementById('rolModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

function submitForm(e) {
    e.preventDefault();
    const id  = document.getElementById('rol_id').value;
    const url = id ? '?url=admin/roles/update' : '?url=admin/roles/store';
    fetch(url, { method: 'POST', body: new FormData(e.target) })
        .then(r => r.json())
        .then(data => {
            if (data.success) { closeModal(); location.reload(); }
            else alert(data.message || 'Ocurrió un error.');
        })
        .catch(() => { closeModal(); location.reload(); });
}

function confirmDelete(id) {
    if (confirm('¿Eliminar este rol? Los usuarios asignados perderán sus permisos.')) {
        fetch('?url=admin/roles/delete', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        }).then(() => location.reload());
    }
}
</script>
</body>
</html>
