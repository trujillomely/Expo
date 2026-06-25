<?php
$policies = $policies ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Póliza | Panel Administrador</title>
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
                <p class="panel-subtitle">Gestion de polizas</p>
                <h1 class="panel-title">Polizas de seguro</h1>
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
                <h2><?= count($policies) ?></h2>
                <p>Pólizas registradas</p>
            </div>
        </div>

        <div class="card" style="margin-top: 20px;">
    <h2>Listado de pólizas</h2>
    <p>Administración de pólizas registradas en el sistema.</p>

    <div style="overflow-x:auto; margin-top: 16px;">
        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align:left; border-bottom: 1px solid #e5e7eb; color: #334155;">
                    <th style="padding:12px 8px;">ID</th>
                    <th style="padding:12px 8px;">No. Póliza</th>
                    <th style="padding:12px 8px;">Usuario</th>
                    <th style="padding:12px 8px;">Aseguradora</th>
                    <th style="padding:12px 8px;">Tipo Seguro</th>
                    <th style="padding:12px 8px;">Fecha Inicio</th>
                    <th style="padding:12px 8px;">Fecha Vencimiento</th>
                    <th style="padding:12px 8px;">Cobertura</th>
                    <th style="padding:12px 8px;">Monto Cobertura</th>
                    <th style="padding:12px 8px;">Deducible</th>
                    <th style="padding:12px 8px;">Prima</th>
                    <th style="padding:12px 8px;">Renovable</th>
                    <th style="padding:12px 8px;">Estado</th>
                </tr>
            </thead>

            <tbody>
                <?php if(!empty($policies)): ?>
                    <?php foreach($policies as $policy): ?>
                        <tr style="border-bottom: 1px solid #e5e7eb;">

                            <td style="padding:12px 8px;">
                                <?= htmlspecialchars($policy['id_policy']) ?>
                            </td>

                            <td style="padding:12px 8px;">
                                <?= htmlspecialchars($policy['policy_number']) ?>
                            </td>

                            <td style="padding:12px 8px;">
                                <?= htmlspecialchars($policy['user_name']) ?>
                            </td>

                            <td style="padding:12px 8px;">
                                <?= htmlspecialchars($policy['insurance_company_name']) ?>
                            </td>

                            <td style="padding:12px 8px;">
                                <?= htmlspecialchars($policy['insurance_type_name']) ?>
                            </td>

                            <td style="padding:12px 8px;">
                                <?= htmlspecialchars($policy['date_start']) ?>
                            </td>

                            <td style="padding:12px 8px;">
                                <?= htmlspecialchars($policy['date_expiration']) ?>
                            </td>

                            <td style="padding:12px 8px;">
                                <?= nl2br(htmlspecialchars($policy['coverage_summary'])) ?>
                            </td>

                            <td style="padding:12px 8px;">
                                Q<?= number_format($policy['total_coverage_amount'], 2) ?>
                            </td>

                            <td style="padding:12px 8px;">
                                Q<?= number_format($policy['total_deductible_amount'], 2) ?>
                            </td>

                            <td style="padding:12px 8px;">
                                Q<?= number_format($policy['total_premium_amount'], 2) ?>
                            </td>

                            <td style="padding:12px 8px;">
                                <?= $policy['renewable'] ? 'Sí' : 'No' ?>
                            </td>

                            <td style="padding:12px 8px;">
                                <?= htmlspecialchars($policy['status']) ?>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="13" style="padding:12px 8px;">
                            No se encontraron pólizas.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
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
