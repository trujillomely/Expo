<header class="panel-topbar">
    <div class="topbar-left">
        <button class="sidebar-toggle" type="button" aria-label="Abrir menu"><i class="bi bi-list"></i></button>
    </div>
    <div class="topbar-center">
        <p class="panel-subtitle"><?= $subtitle ?? 'Panel administrativo' ?></p>
        <h1 class="panel-title"><?= $pageTitle ?? 'Administrador' ?></h1>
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
