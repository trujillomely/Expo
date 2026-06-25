<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constructor de Formularios | Panel Administrador</title>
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
                <h1 class="panel-title">Constructor de Formularios</h1>
            </div>
        </header>
        <div class="panel-content" style="padding:2rem;">
            <div style="background:#fff;border-radius:12px;padding:2rem;text-align:center;color:#64748b;">
                <i class="bi bi-tools" style="font-size:2rem;display:block;margin-bottom:1rem;"></i>
                <p>Módulo en construcción</p>
            </div>
        </div>
    </main>
</div>
</body>
</html>
