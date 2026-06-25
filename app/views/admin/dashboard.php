<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador | Arco Seguros</title>
    <link rel="stylesheet" href="<?= URL ?>assets/css/panel.css">
    <link rel="stylesheet" href="<?= URL ?>assets/css/dashboard-admin.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
    <div class="dash-layout">
    <?php include ROOT_PATH . '/app/views/layouts/sidebar_admin.php'; ?>
    <!-- ── Main ── -->
    <div class="dash-main">

        <!-- Topbar -->
        <header class="dash-topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle-btn" id="sidebarToggle" aria-label="Menú">
                    <i class="bi bi-list" style="font-size:1.2rem;"></i>
                </button>
                <div>
                    <h1>Dashboard</h1>
                    <p>Resumen general del sistema</p>
                </div>
            </div>
            <div class="topbar-right">
                <button class="topbar-icon-btn" title="Notificaciones">
                    <i class="bi bi-bell"></i>
                    <span class="badge">8</span>
                </button>
                <button class="topbar-icon-btn" title="Mensajes">
                    <i class="bi bi-chat-dots"></i>
                    <span class="badge">3</span>
                </button>
                <button class="topbar-icon-btn" title="Calendario">
                    <i class="bi bi-calendar3"></i>
                </button>
                <div class="topbar-divider"></div>
                <div class="topbar-date">
                    <div class="date-main" id="topbarDate"></div>
                    <div class="date-sub" id="topbarDay"></div>
                </div>
                <a href="?url=logout" class="topbar-logout" title="Cerrar sesión">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </header>

        <!-- Content -->
        <div class="dash-content">

            <!-- KPIs -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-icon lino"><i class="bi bi-file-earmark-check"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-label">Pólizas Activas</div>
                        <div class="kpi-value">1,248</div>
                        <div class="kpi-delta up"><i class="bi bi-arrow-up-short"></i>+8.4% vs mes anterior</div>
                    </div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon perla"><i class="bi bi-clipboard-x"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-label">Reclamos Pendientes</div>
                        <div class="kpi-value">32</div>
                        <div class="kpi-delta down"><i class="bi bi-arrow-down-short"></i>-5.6% vs mes anterior</div>
                    </div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon dorado"><i class="bi bi-currency-dollar"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-label">Primas Este Mes</div>
                        <div class="kpi-value" style="font-size:1.25rem;">Q 1,285,450</div>
                        <div class="kpi-delta up"><i class="bi bi-arrow-up-short"></i>+12.7% vs mes anterior</div>
                    </div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon pizarra"><i class="bi bi-people"></i></div>
                    <div class="kpi-body">
                        <div class="kpi-label">Clientes Activos</div>
                        <div class="kpi-value">2,356</div>
                        <div class="kpi-delta up"><i class="bi bi-arrow-up-short"></i>+6.2% vs mes anterior</div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="charts-row">
                <!-- Pólizas por estado -->
                <div class="chart-card">
                    <div class="chart-card-header">
                        <span class="chart-card-title">Pólizas por Estado</span>
                    </div>
                    <div class="donut-wrap">
                        <canvas id="chartPolizas" height="180"></canvas>
                        <div class="donut-center">
                            <span class="dc-val">1,548</span>
                            <span class="dc-lbl">Total</span>
                        </div>
                    </div>
                    <ul class="legend-list">
                        <li><span class="legend-left"><span class="legend-dot" style="background:#8C7B6E"></span>Activas</span><span class="legend-pct">80.6%</span></li>
                        <li><span class="legend-left"><span class="legend-dot" style="background:#f2bf4a"></span>Expiradas</span><span class="legend-pct">13.6%</span></li>
                        <li><span class="legend-left"><span class="legend-dot" style="background:#ef4444"></span>Canceladas</span><span class="legend-pct">5.8%</span></li>
                    </ul>
                </div>

                <!-- Primas por mes -->
                <div class="chart-card">
                    <div class="chart-card-header">
                        <span class="chart-card-title">Primas por Mes (GTQ)</span>
                        <span class="chart-year-badge">Este año ▾</span>
                    </div>
                    <canvas id="chartPrimas" height="190"></canvas>
                </div>

                <!-- Reclamos por estado -->
                <div class="chart-card">
                    <div class="chart-card-header">
                        <span class="chart-card-title">Reclamos por Estado</span>
                    </div>
                    <div class="donut-wrap">
                        <canvas id="chartReclamos" height="180"></canvas>
                        <div class="donut-center">
                            <span class="dc-val">98</span>
                            <span class="dc-lbl">Total</span>
                        </div>
                    </div>
                    <ul class="legend-list">
                        <li><span class="legend-left"><span class="legend-dot" style="background:#f2bf4a"></span>Pendiente</span><span class="legend-pct">32.7%</span></li>
                        <li><span class="legend-left"><span class="legend-dot" style="background:#4A4A52"></span>Aprobados</span><span class="legend-pct">45.9%</span></li>
                        <li><span class="legend-left"><span class="legend-dot" style="background:#8C7B6E"></span>Pagados</span><span class="legend-pct">18.4%</span></li>
                        <li><span class="legend-left"><span class="legend-dot" style="background:#ef4444"></span>Inactivos</span><span class="legend-pct">3.0%</span></li>
                    </ul>
                </div>
            </div>

            <!-- Lower: Accesos rápidos + Vencimientos + Actividad -->
            <div class="lower-grid">
                <!-- Accesos rápidos (span 1, but styled as full on small) -->
                <div class="panel-card">
                    <div class="panel-card-header">
                        <span class="panel-card-title">Accesos Rápidos</span>
                    </div>
                    <div class="quick-grid">
                        <a href="?url=admin/policy" class="quick-item"><i class="bi bi-file-earmark-plus"></i>Nueva Póliza</a>
                        <a href="?url=admin/claims" class="quick-item"><i class="bi bi-clipboard-plus"></i>Nuevo Reclamo</a>
                        <a href="?url=admin/transactions" class="quick-item"><i class="bi bi-cash-coin"></i>Cobros</a>
                        <a href="?url=admin/users" class="quick-item"><i class="bi bi-person-plus"></i>Clientes</a>
                        <a href="?url=admin/insurance-companies" class="quick-item"><i class="bi bi-building"></i>Aseguradoras</a>
                        <a href="?url=admin/services" class="quick-item"><i class="bi bi-headset"></i>Servicios</a>
                        <a href="?url=admin/providers" class="quick-item"><i class="bi bi-briefcase"></i>Proveedores</a>
                        <a href="?url=admin/form-builder" class="quick-item"><i class="bi bi-file-earmark-check"></i>Formularios</a>
                        <a href="#" class="quick-item"><i class="bi bi-bar-chart-line"></i>Reportes</a>
                        <a href="?url=admin/payment-calendar" class="quick-item"><i class="bi bi-calendar3"></i>Calendario</a>
                    </div>
                </div>

                <!-- Próximos vencimientos -->
                <div class="panel-card">
                    <div class="panel-card-header">
                        <span class="panel-card-title">Próximos Vencimientos</span>
                    </div>
                    <div class="venc-list">
                        <div class="venc-item">
                            <div class="venc-avatar"><i class="bi bi-person"></i></div>
                            <div class="venc-info">
                                <div class="venc-pol">POL-2025-00231</div>
                                <div class="venc-name">Juan Pérez García</div>
                            </div>
                            <div class="venc-right">
                                <span class="venc-tipo">Auto Seguro</span>
                                <span class="venc-badge urgent">3 días</span>
                            </div>
                        </div>
                        <div class="venc-item">
                            <div class="venc-avatar"><i class="bi bi-person"></i></div>
                            <div class="venc-info">
                                <div class="venc-pol">POL-2025-00187</div>
                                <div class="venc-name">María López Aceituno</div>
                            </div>
                            <div class="venc-right">
                                <span class="venc-tipo">Vida Colectivo</span>
                                <span class="venc-badge soon">6 días</span>
                            </div>
                        </div>
                        <div class="venc-item">
                            <div class="venc-avatar"><i class="bi bi-person"></i></div>
                            <div class="venc-info">
                                <div class="venc-pol">POL-2025-00152</div>
                                <div class="venc-name">Carlos Ruiz Martínez</div>
                            </div>
                            <div class="venc-right">
                                <span class="venc-tipo">Gastos Médicos</span>
                                <span class="venc-badge ok">11 días</span>
                            </div>
                        </div>
                        <div class="venc-item">
                            <div class="venc-avatar"><i class="bi bi-building"></i></div>
                            <div class="venc-info">
                                <div class="venc-pol">POL-2025-00120</div>
                                <div class="venc-name">Empresa XYZ, S.A.</div>
                            </div>
                            <div class="venc-right">
                                <span class="venc-tipo">Responsabilidad Civil</span>
                                <span class="venc-badge ok">14 días</span>
                            </div>
                        </div>
                    </div>
                    <a href="?url=admin/policy" class="venc-link">Ver todas las pólizas próximas a vencer →</a>
                </div>

                <!-- Actividad reciente -->
                <div class="panel-card">
                    <div class="panel-card-header">
                        <span class="panel-card-title">Actividad Reciente</span>
                    </div>
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-icon green"><i class="bi bi-file-earmark-plus"></i></div>
                            <div class="activity-body">
                                <div class="activity-title">Nueva póliza creada</div>
                                <div class="activity-desc">Póliza POL-2025-00254 creada por Ana López</div>
                                <div class="activity-time">Hace 15 min</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon amber"><i class="bi bi-clipboard-check"></i></div>
                            <div class="activity-body">
                                <div class="activity-title">Reclamo actualizado</div>
                                <div class="activity-desc">REC-2025-00078 cambiado a estado Aprobado</div>
                                <div class="activity-time">Hace 45 min</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon blue"><i class="bi bi-cash-coin"></i></div>
                            <div class="activity-body">
                                <div class="activity-title">Pago registrado</div>
                                <div class="activity-desc">Q5,850.00 para póliza POL-2025-00115</div>
                                <div class="activity-time">Hace 1 h</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon purple"><i class="bi bi-person-plus"></i></div>
                            <div class="activity-body">
                                <div class="activity-title">Nuevo usuario</div>
                                <div class="activity-desc">Roberto Salazar agregado al sistema</div>
                                <div class="activity-time">Hace 2 h</div>
                            </div>
                        </div>
                    </div>
                    <a href="#" class="activity-link">Ver toda la actividad →</a>
                </div>
            </div>

            <!-- Resumen financiero -->
            <div>
                <p class="section-heading">Resumen Financiero del Mes</p>
            </div>
            <div class="fin-grid">
                <div class="fin-card">
                    <div class="fin-label">Primas Totales</div>
                    <div class="fin-value">Q 1,285,450</div>
                    <div class="fin-delta up"><i class="bi bi-arrow-up-short"></i>+12.7%</div>
                </div>
                <div class="fin-card">
                    <div class="fin-label">Pagos Recibidos</div>
                    <div class="fin-value">Q 1,102,350</div>
                    <div class="fin-delta up"><i class="bi bi-arrow-up-short"></i>+10.2%</div>
                </div>
                <div class="fin-card">
                    <div class="fin-label">Reclamos Pagados</div>
                    <div class="fin-value">Q 456,780</div>
                    <div class="fin-delta down"><i class="bi bi-arrow-down-short"></i>-3.4%</div>
                </div>
                <div class="fin-card">
                    <div class="fin-label">Gastos Proveedores</div>
                    <div class="fin-value">Q 215,450</div>
                    <div class="fin-delta down"><i class="bi bi-arrow-down-short"></i>+2.1%</div>
                </div>
                <div class="fin-card" style="border-left: 3px solid var(--arco-siena);">
                    <div class="fin-label">Saldo Neto</div>
                    <div class="fin-value" style="color:var(--arco-siena);">Q 430,120</div>
                    <div class="fin-delta up"><i class="bi bi-arrow-up-short"></i>+7.5%</div>
                </div>
            </div>

        </div><!-- /dash-content -->
    </div><!-- /dash-main -->
</div><!-- /dash-layout -->

<script>
// ── Sidebar toggle ──
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
    document.getElementById('dashSidebar').classList.toggle('active');
    document.querySelector('.dash-layout').classList.toggle('sidebar-open');
});
// Cerrar sidebar al hacer clic en el overlay
document.querySelector('.dash-layout')?.addEventListener('click', (e) => {
    const layout = e.currentTarget;
    if (layout.classList.contains('sidebar-open') && !e.target.closest('.dash-sidebar')) {
        document.getElementById('dashSidebar').classList.remove('active');
        layout.classList.remove('sidebar-open');
    }
});

// ── Accordion ──
document.querySelectorAll('[data-section] .sidebar-section-title').forEach(btn => {
    btn.addEventListener('click', () => {
        const section = btn.closest('[data-section]');
        const isOpen = section.classList.contains('expanded');
        document.querySelectorAll('[data-section]').forEach(s => s.classList.remove('expanded'));
        if (!isOpen) section.classList.add('expanded');
    });
});

// ── Date ──
(function() {
    const days = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
    const months = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    const now = new Date();
    document.getElementById('topbarDate').textContent = `${now.getDate()} de ${months[now.getMonth()]}, ${now.getFullYear()}`;
    document.getElementById('topbarDay').textContent = days[now.getDay()];
})();

// ── Charts (Chart.js) ──
const siena   = '#8C7B6E';
const dorado  = '#f2bf4a';
const pizarra = '#4A4A52';
const perla   = '#E2DCDA';
const red     = '#ef4444';
const carbon  = '#1C1C1E';

// Donut – Pólizas
new Chart(document.getElementById('chartPolizas'), {
    type: 'doughnut',
    data: {
        labels: ['Activas', 'Expiradas', 'Canceladas'],
        datasets: [{ data: [80.6, 13.6, 5.8], backgroundColor: [siena, dorado, red], borderWidth: 0, hoverOffset: 6 }]
    },
    options: { cutout: '72%', plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.parsed}%` } } } }
});

// Line – Primas
new Chart(document.getElementById('chartPrimas'), {
    type: 'line',
    data: {
        labels: ['Dic','Ene','Feb','Mar','Abr','May'],
        datasets: [{
            data: [1050000, 1100000, 980000, 1200000, 1150000, 1285450],
            borderColor: siena,
            backgroundColor: 'rgba(140,123,110,.08)',
            borderWidth: 2,
            pointRadius: 4,
            pointBackgroundColor: siena,
            fill: true,
            tension: .4
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { color: 'rgba(0,0,0,.05)' }, ticks: { color: pizarra, callback: v => 'Q ' + (v/1000).toFixed(0) + 'K', font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { color: pizarra, font: { size: 11 } } }
        }
    }
});

// Donut – Reclamos
new Chart(document.getElementById('chartReclamos'), {
    type: 'doughnut',
    data: {
        labels: ['Pendiente', 'Aprobados', 'Pagados', 'Inactivos'],
        datasets: [{ data: [32.7, 45.9, 18.4, 3.0], backgroundColor: [dorado, pizarra, siena, red], borderWidth: 0, hoverOffset: 6 }]
    },
    options: { cutout: '72%', plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.parsed}%` } } } }
});
</script>
</body>
</html>
