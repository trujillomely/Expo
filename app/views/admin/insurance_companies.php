<?php
$companies = $companies ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aseguradoras | Panel Administrador</title>
    <link rel="stylesheet" href="<?= URL ?>assets/css/panel.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .topbar-left {display: flex; align-items: center;}
        .topbar-center {flex: 1; padding: 0 20px;}
        .topbar-right {display: flex; align-items: center; gap: 20px;}
        .topbar-icon {background: none; border: none; font-size: 20px; cursor: pointer; color: #334155; position: relative; padding: 0;}
        .topbar-icon .badge {position: absolute; top: -5px; right: -5px; background-color: #ef4444; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold;}
        .topbar-calendar {display: flex; flex-direction: column; align-items: flex-end; font-size: 12px;}
        .date-label {font-weight: 500; color: #334155;}
        .day-label {color: #64748b; font-size: 11px;}
        .topbar-divider {width: 1px; height: 30px; background-color: #e2e8f0;}
        .btn-logout {background: none; border: none; color: #ef4444; cursor: pointer; font-size: 16px;}
        .btn-logout:hover {color: #dc2626;}
    </style>
</head>
<body>

<div class="panel-layout">
    <?php include ROOT_PATH . '/app/views/layouts/sidebar_admin.php'; ?>

    <main class="panel-main">
        <header class="panel-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" type="button" aria-label="Abrir menu"><i class="bi bi-list"></i></button>
            </div>
            <div class="topbar-center">
                <p class="panel-subtitle">Gestion de aseguradoras</p>
                <h1 class="panel-title">Aseguradoras</h1>
            </div>
            <div class="topbar-right">
                <div class="topbar-notification">
                    <button class="topbar-icon" title="Notificaciones">
                        <i class="bi bi-bell"></i>
                        <span class="badge">3</span>
                    </button>
                </div>
                <div class="topbar-messages">
                    <button class="topbar-icon" title="Mensajes">
                        <i class="bi bi-chat-dots"></i>
                        <span class="badge">2</span>
                    </button>
                </div>
                <div class="topbar-calendar">
                    <span class="date-label">21 de mayo, 2025</span>
                    <span class="day-label">Miercoles</span>
                </div>
                <div class="topbar-divider"></div>
                <a href="?url=logout" class="btn-logout"><i class="bi bi-box-arrow-right"></i></a>
            </div>
        </header>

        <div class="panel-cards">
            <div class="card">
                <h2><?= count($companies) ?></h2>
                <p>Aseguradoras registradas</p>
            </div>
        </div>

        <div class="card" style="margin-top: 20px;">
            <h2>Listado de aseguradoras</h2>
            <p>Revisa los datos de las aseguradoras registradas en el sistema.</p>
            <div style="overflow-x:auto; margin-top: 16px;">
                <table style="width:100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align:left; border-bottom: 1px solid #e5e7eb; color: #334155;">
                            <th style="padding: 12px 8px;">ID</th>
                            <th style="padding: 12px 8px;">Nombre</th>
                            <th style="padding: 12px 8px;">NIT</th>
                            <th style="padding: 12px 8px;">Email</th>
                            <th style="padding: 12px 8px;">Telefono</th>
                            <th style="padding: 12px 8px;">Sitio web</th>
                            <th style="padding: 12px 8px;">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($companies)): ?>
                            <?php foreach($companies as $company): ?>
                                <tr style="border-bottom: 1px solid #e5e7eb;">
                                    <td style="padding: 12px 8px;"><?= htmlspecialchars($company['id_insurance_company']) ?></td>
                                    <td style="padding: 12px 8px;"><?= htmlspecialchars($company['name']) ?></td>
                                    <td style="padding: 12px 8px;"><?= htmlspecialchars($company['nit']) ?></td>
                                    <td style="padding: 12px 8px;"><?= htmlspecialchars($company['email']) ?></td>
                                    <td style="padding: 12px 8px;"><?= htmlspecialchars($company['phone']) ?></td>
                                    <td style="padding: 12px 8px;"><a href="<?= htmlspecialchars($company['website']) ?>" target="_blank"><?= htmlspecialchars($company['website']) ?></a></td>
                                    <td style="padding: 12px 8px;"><?= $company['status'] ? 'Activo' : 'Inactivo' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="padding: 12px 8px;">No se encontraron aseguradoras.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.panel-sidebar');
    sidebarToggle?.addEventListener('click', () => {
        sidebar?.classList.toggle('active');
    });
</script>

</body>
</html>
