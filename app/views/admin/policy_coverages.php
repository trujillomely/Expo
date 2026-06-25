<?php $coverages = $coverages ?? []; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coberturas | Panel Administrador</title>
    <link rel="stylesheet" href="<?= URL ?>assets/css/panel.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
<div class="panel-layout">
    <?php include ROOT_PATH . '/app/views/layouts/sidebar_admin.php'; ?>
    <main class="panel-main">
        <header class="panel-topbar">
            <button class="sidebar-toggle" type="button"><i class="bi bi-list"></i></button>
            <div>
                <p class="panel-subtitle">Administración</p>
                <h1 class="panel-title">Coberturas de Pólizas</h1>
            </div>
        </header>
        <div class="panel-content">
            <table class="table table-striped" style="background:#fff;border-radius:8px;padding:1rem;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Póliza</th>
                        <th>Tipo de cobertura</th>
                        <th>Monto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($coverages)): ?>
                        <tr><td colspan="4" style="text-align:center;color:#64748b;">Sin coberturas registradas</td></tr>
                    <?php else: foreach ($coverages as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['id_policy_coverage']) ?></td>
                            <td><?= htmlspecialchars($c['policy_number'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($c['coverage_type'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($c['amount'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
