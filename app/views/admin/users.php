<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios | Panel Administrador</title>
    <link rel="stylesheet" href="<?= URL ?>assets/css/panel.css">
    <link rel="stylesheet" href="<?= URL ?>assets/css/users.css">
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
                    <h1>Usuarios</h1>
                    <p>Gestión del equipo de corretaje</p>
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

            <!-- Encabezado + botón agregar -->
            <div class="users-page-header">
                <div class="users-page-header-text">
                    <h2>Gestión de Usuarios</h2>
                    <p>Administra los permisos y el acceso de tu equipo de corretaje.</p>
                </div>
                <button class="btn-agregar" onclick="openModal()">
                    <i class="bi bi-plus-lg"></i> Agregar Usuario
                </button>
            </div>

            <!-- Stats -->
            <div class="users-stats">
                <div class="ustat-card">
                    <div class="ustat-icon"><i class="bi bi-people"></i></div>
                    <div class="ustat-body">
                        <div class="ustat-label">Total Miembros</div>
                        <div class="ustat-value">24 Activos</div>
                    </div>
                </div>
                <div class="ustat-card">
                    <div class="ustat-icon"><i class="bi bi-shield-check"></i></div>
                    <div class="ustat-body">
                        <div class="ustat-label">Administradores</div>
                        <div class="ustat-value">4 Cuentas</div>
                    </div>
                </div>
                <div class="ustat-card">
                    <div class="ustat-icon"><i class="bi bi-clock-history"></i></div>
                    <div class="ustat-body">
                        <div class="ustat-label">Último Acceso</div>
                        <div class="ustat-value">Hace 12 min</div>
                    </div>
                </div>
            </div>

            <!-- Tabla de usuarios -->
            <div class="users-table-card">

                <!-- Toolbar: tabs + filtro -->
                <div class="users-table-toolbar">
                    <div class="users-tabs">
                        <button class="users-tab active" onclick="filterTab(this,'todos')">Todos</button>
                        <button class="users-tab" onclick="filterTab(this,'administradores')">Administradores</button>
                        <button class="users-tab" onclick="filterTab(this,'agentes')">Agentes</button>
                    </div>
                    <button class="users-filter-btn">
                        <i class="bi bi-funnel"></i> Filtros
                    </button>
                </div>

                <!-- Tabla -->
                <div class="users-table-wrap">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>Miembro</th>
                                <th>Rol</th>
                                <th>Email</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $u): ?>
                                <tr data-rol="<?= strtolower(htmlspecialchars($u['role_name'] ?? '')) ?>">
                                    <td>
                                        <div class="um-cell">
                                            <div class="um-avatar">
                                                <?php if (!empty($u['avatar_url'])): ?>
                                                    <img src="<?= htmlspecialchars($u['avatar_url']) ?>" alt="">
                                                <?php else: ?>
                                                    <?= strtoupper(mb_substr($u['username'] ?? 'U', 0, 1) . mb_substr($u['lastname'] ?? '', 0, 1)) ?>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div class="um-name"><?= htmlspecialchars(($u['username'] ?? '') . ' ' . ($u['lastname'] ?? '')) ?></div>
                                                <div class="um-id">ID: <?= htmlspecialchars($u['id'] ?? '') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                            $rol = strtolower($u['role_name'] ?? '');
                                            $cls = str_contains($rol,'admin') ? 'admin'
                                                 : (str_contains($rol,'senior') ? 'senior'
                                                 : (str_contains($rol,'visual') ? 'visual' : 'agente'));
                                        ?>
                                        <span class="rol-badge <?= $cls ?>"><?= htmlspecialchars($u['role_name'] ?? 'Sin rol') ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($u['email'] ?? '') ?></td>
                                    <td>
                                        <?php $activo = ($u['status'] ?? 1) == 1; ?>
                                        <span class="estado-dot <?= $activo ? 'activo' : 'inactivo' ?>">
                                            <?= $activo ? 'Activo' : 'Inactivo' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="um-action-wrap">
                                            <button class="um-actions-btn" onclick="toggleDropdown(this)" title="Acciones">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <div class="um-dropdown">
                                                <button onclick='editUser(<?= json_encode($u) ?>)'>
                                                    <i class="bi bi-pencil"></i> Editar
                                                </button>
                                                <button class="danger" onclick="confirmDelete(<?= (int)$u['id'] ?>)">
                                                    <i class="bi bi-trash"></i> Eliminar
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <!-- Datos de muestra cuando no hay BD -->
                                <tr data-rol="admin">
                                    <td>
                                        <div class="um-cell">
                                            <div class="um-avatar">AR</div>
                                            <div>
                                                <div class="um-name">Alejandro Rivera</div>
                                                <div class="um-id">ID: AR-9021</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="rol-badge admin">Admin</span></td>
                                    <td>a.rivera@arcoseguros.com</td>
                                    <td><span class="estado-dot activo">Activo</span></td>
                                    <td>
                                        <div class="um-action-wrap">
                                            <button class="um-actions-btn" onclick="toggleDropdown(this)"><i class="bi bi-three-dots-vertical"></i></button>
                                            <div class="um-dropdown">
                                                <button onclick="editUserDemo('Alejandro','Rivera','admin')"><i class="bi bi-pencil"></i> Editar</button>
                                                <button class="danger"><i class="bi bi-trash"></i> Eliminar</button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr data-rol="agente senior">
                                    <td>
                                        <div class="um-cell">
                                            <div class="um-avatar">BM</div>
                                            <div>
                                                <div class="um-name">Beatriz Mendoza</div>
                                                <div class="um-id">ID: BM-4432</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="rol-badge senior">Agente Senior</span></td>
                                    <td>b.mendoza@arcoseguros.com</td>
                                    <td><span class="estado-dot activo">Activo</span></td>
                                    <td>
                                        <div class="um-action-wrap">
                                            <button class="um-actions-btn" onclick="toggleDropdown(this)"><i class="bi bi-three-dots-vertical"></i></button>
                                            <div class="um-dropdown">
                                                <button onclick="editUserDemo('Beatriz','Mendoza','agente senior')"><i class="bi bi-pencil"></i> Editar</button>
                                                <button class="danger"><i class="bi bi-trash"></i> Eliminar</button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr data-rol="visualizador">
                                    <td>
                                        <div class="um-cell">
                                            <div class="um-avatar">CR</div>
                                            <div>
                                                <div class="um-name">Carlos Ruiz</div>
                                                <div class="um-id">ID: CR-1120</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="rol-badge visual">Visualizador</span></td>
                                    <td>c.ruiz@arcoseguros.com</td>
                                    <td><span class="estado-dot inactivo">Inactivo</span></td>
                                    <td>
                                        <div class="um-action-wrap">
                                            <button class="um-actions-btn" onclick="toggleDropdown(this)"><i class="bi bi-three-dots-vertical"></i></button>
                                            <div class="um-dropdown">
                                                <button><i class="bi bi-pencil"></i> Editar</button>
                                                <button class="danger"><i class="bi bi-trash"></i> Eliminar</button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr data-rol="agente">
                                    <td>
                                        <div class="um-cell">
                                            <div class="um-avatar">DL</div>
                                            <div>
                                                <div class="um-name">Diana Lopez</div>
                                                <div class="um-id">ID: DL-8871</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="rol-badge agente">Agente</span></td>
                                    <td>d.lopez@arcoseguros.com</td>
                                    <td><span class="estado-dot activo">Activo</span></td>
                                    <td>
                                        <div class="um-action-wrap">
                                            <button class="um-actions-btn" onclick="toggleDropdown(this)"><i class="bi bi-three-dots-vertical"></i></button>
                                            <div class="um-dropdown">
                                                <button><i class="bi bi-pencil"></i> Editar</button>
                                                <button class="danger"><i class="bi bi-trash"></i> Eliminar</button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="users-pagination">
                    <span class="pag-info">Mostrando 1–4 de 24 miembros</span>
                    <div class="pag-controls">
                        <button class="pag-btn" disabled><i class="bi bi-chevron-left"></i></button>
                        <button class="pag-btn active">1</button>
                        <button class="pag-btn">2</button>
                        <button class="pag-btn">3</button>
                        <button class="pag-btn"><i class="bi bi-chevron-right"></i></button>
                    </div>
                </div>

            </div>
        </div><!-- /dash-content -->
    </div><!-- /dash-main -->
</div><!-- /dash-layout -->

<!-- ── Modal Agregar / Editar Usuario ── -->
<div class="um-modal-overlay" id="userModal">
    <div class="um-modal">
        <div class="um-modal-header">
            <h3 id="modalTitle">Agregar Usuario</h3>
            <button class="um-modal-close" onclick="closeModal()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <form id="userForm" onsubmit="submitForm(event)">
            <input type="hidden" id="user_id" name="id">
            <div class="um-modal-body">
                <div class="um-form-grid">
                    <div class="um-form-group">
                        <label>Nombres</label>
                        <input type="text" id="first_name" name="username" placeholder="Ej. Alejandro" required>
                    </div>
                    <div class="um-form-group">
                        <label>Apellidos</label>
                        <input type="text" id="last_name" name="lastname" placeholder="Ej. Rivera" required>
                    </div>
                    <div class="um-form-group">
                        <label>DPI</label>
                        <input type="text" id="dpi" name="dpi" placeholder="1234567890101" required>
                    </div>
                    <div class="um-form-group">
                        <label>Email</label>
                        <input type="email" id="email" name="email" placeholder="correo@arcoseguros.com" required>
                    </div>
                    <div class="um-form-group">
                        <label>Teléfono</label>
                        <input type="text" id="phone" name="phone" placeholder="5555-5555">
                    </div>
                    <div class="um-form-group">
                        <label>Rol</label>
                        <select id="role" name="id_role" required>
                            <option value="">Seleccione un rol</option>
                            <option value="1">Administrador</option>
                            <option value="2">Gerente</option>
                            <option value="3">Agente Senior</option>
                            <option value="4">Agente</option>
                            <option value="5">Visualizador</option>
                            <option value="6">Cliente</option>
                        </select>
                    </div>
                    <div class="um-form-group">
                        <label>Fecha de Nacimiento</label>
                        <input type="date" id="birth_date" name="birth_date">
                    </div>
                    <div class="um-form-group">
                        <label>Género</label>
                        <select id="genre" name="genre">
                            <option value="M">Masculino</option>
                            <option value="F">Femenino</option>
                        </select>
                    </div>
                    <div class="um-form-group full">
                        <label>Contraseña <span style="color:var(--arco-siena);font-weight:400;">(dejar vacío para no cambiar)</span></label>
                        <input type="password" id="password" name="password" placeholder="••••••••">
                    </div>
                </div>
            </div>
            <div class="um-modal-footer">
                <button type="button" class="btn-cancelar" onclick="closeModal()">Cancelar</button>
                <button type="submit" class="btn-guardar">Guardar Usuario</button>
            </div>
        </form>
    </div>
</div>

<script>
// ── Sidebar toggle ──
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
    document.getElementById('dashSidebar').classList.toggle('active');
    document.querySelector('.dash-layout').classList.toggle('sidebar-open');
});

// Cerrar sidebar al hacer clic en overlay
document.querySelector('.dash-layout')?.addEventListener('click', (e) => {
    const layout = e.currentTarget;
    if (layout.classList.contains('sidebar-open') && !e.target.closest('.dash-sidebar')) {
        document.getElementById('dashSidebar').classList.remove('active');
        layout.classList.remove('sidebar-open');
    }
});

// ── Sidebar accordion ──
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
    const drop = btn.nextElementSibling;
    const isOpen = drop.classList.contains('open');
    // Cierra todos
    document.querySelectorAll('.um-dropdown.open').forEach(d => d.classList.remove('open'));
    if (!isOpen) drop.classList.add('open');
}

// Cerrar dropdowns al hacer clic fuera
document.addEventListener('click', (e) => {
    if (!e.target.closest('.um-action-wrap')) {
        document.querySelectorAll('.um-dropdown.open').forEach(d => d.classList.remove('open'));
    }
});

// ── Tabs de filtro ──
function filterTab(btn, grupo) {
    document.querySelectorAll('.users-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.users-table tbody tr').forEach(row => {
        const rol = (row.dataset.rol || '').toLowerCase();
        if (grupo === 'todos') {
            row.style.display = '';
        } else if (grupo === 'administradores') {
            row.style.display = rol.includes('admin') ? '' : 'none';
        } else if (grupo === 'agentes') {
            row.style.display = (rol.includes('agente') || rol.includes('senior')) ? '' : 'none';
        }
    });
}

// ── Modal ──
function openModal() {
    document.getElementById('modalTitle').textContent = 'Agregar Usuario';
    document.getElementById('user_id').value = '';
    document.getElementById('userForm').reset();
    document.getElementById('userModal').classList.add('open');
}

function closeModal() {
    document.getElementById('userModal').classList.remove('open');
}

// Cerrar modal al hacer clic fuera
document.getElementById('userModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

function editUser(u) {
    document.getElementById('modalTitle').textContent = 'Editar Usuario';
    document.getElementById('user_id').value   = u.id ?? '';
    document.getElementById('first_name').value = u.username ?? '';
    document.getElementById('last_name').value  = u.lastname ?? '';
    document.getElementById('dpi').value        = u.dpi ?? '';
    document.getElementById('email').value      = u.email ?? '';
    document.getElementById('phone').value      = u.phone ?? '';
    document.getElementById('role').value       = u.id_role ?? '';
    document.getElementById('birth_date').value = u.birth_date ?? '';
    document.getElementById('genre').value      = u.genre ?? 'M';
    document.getElementById('userModal').classList.add('open');
}

function editUserDemo(nombre, apellido, rol) {
    document.getElementById('modalTitle').textContent = 'Editar Usuario';
    document.getElementById('first_name').value = nombre;
    document.getElementById('last_name').value  = apellido;
    document.getElementById('userModal').classList.add('open');
}

function submitForm(e) {
    e.preventDefault();
    const id  = document.getElementById('user_id').value;
    const url = id ? '?url=admin/users/update' : '?url=admin/users/store';
    const fd  = new FormData(e.target);
    fetch(url, { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            if (data.success) { closeModal(); location.reload(); }
            else alert(data.message || 'Ocurrió un error.');
        })
        .catch(() => { closeModal(); location.reload(); });
}

function confirmDelete(id) {
    if (confirm('¿Eliminar este usuario? Esta acción no se puede deshacer.')) {
        fetch('?url=admin/users/delete', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        }).then(() => location.reload());
    }
}
</script>
</body>
</html>
