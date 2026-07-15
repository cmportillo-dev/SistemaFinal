<?php
/**
 * sidebar.php — Menú lateral dinámico según el rol del usuario
 * 
 * Muestra diferentes enlaces de navegación dependiendo de si el usuario
 * es admin, empleado o cliente.
 * 
 * Se espera que $paginaActual esté definida antes de incluir este archivo
 * para resaltar el enlace activo.
 */

$rolSidebar = rolActual();
$usernameSidebar = $_SESSION['username'] ?? 'Usuario';
$inicialSidebar = strtoupper(substr($usernameSidebar, 0, 1));

if (!isset($paginaActual)) {
    $paginaActual = '';
}
?>
<aside class="sidebar">
    <!-- Marca -->
    <a href="/gestion_produccion/index.html" class="sidebar-brand">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">
            <path d="M95.6,44.2l-9.8-1.5c-0.8-2.9-2.1-5.7-3.8-8.2l5.8-8.1c1-1.4,0.8-3.3-0.5-4.4l-7.4-7.4c-1.1-1.1-2.9-1.4-4.4-0.5l-8.1,5.8c-2.5-1.7-5.3-3-8.2-3.8l-1.5-9.8C57.4,5,56,4,54.4,4h-8.8c-1.6,0-3,1-3.2,2.3L41,16.1c-2.9,0.8-5.7,2.1-8.2,3.8l-8.1-5.8c-1.4-1-3.3-0.8-4.4,0.5l-7.4,7.4c-1.1,1.1-1.4,2.9-0.5,4.4l5.8,8.1c-1.7,2.5-3,5.3-3.8,8.2l-9.8,1.5C3,44.6,2,46,2,47.6v8.8c0,1.6,1,3,2.3,3.2l9.8,1.5c0.8,2.9,2.1,5.7,3.8,8.2l-5.8,8.1c-1,1.4-0.8,3.3,0.5,4.4l7.4,7.4c1.1,1.1,2.9,1.4,4.4,0.5l8.1-5.8c2.5,1.7,5.3,3,8.2,3.8l1.5,9.8C42.6,95,44,96,45.6,96h8.8c1.6,0,3-1,3.2-2.3l1.5-9.8c2.9-0.8,5.7-2.1,8.2-3.8l8.1,5.8c1.4,1,3.3,0.8,4.4-0.5l7.4-7.4c1.1-1.1,1.4-2.9,0.5-4.4l-5.8-8.1c1.7-2.5,3-5.3,3.8-8.2l9.8-1.5c1.4-0.2,2.3-1.6,2.3-3.2v-8.8C98,46,97,44.6,95.6,44.2z M50,71c-11.6,0-21-9.4-21-21s9.4-21,21-21s21,9.4,21,21S61.6,71,50,71z"/>
        </svg>
        MetalGest
    </a>

    <nav class="sidebar-nav">
        <?php if ($rolSidebar === 'admin'): ?>
            <!-- ADMIN: acceso total -->
            <div class="sidebar-section">
                <div class="sidebar-section-title">Panel</div>
                <a href="/gestion_produccion/panel_admin.php" class="sidebar-link <?php echo $paginaActual === 'dashboard' ? 'active' : ''; ?>">
                    <span class="link-icon">📊</span> Dashboard
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Gestión de Personal</div>
                <a href="/gestion_produccion/modules/empleados/listar.php" class="sidebar-link <?php echo $paginaActual === 'empleados' ? 'active' : ''; ?>">
                    <span class="link-icon">👷</span> Empleados
                </a>
                <a href="/gestion_produccion/modules/clientes/listar.php" class="sidebar-link <?php echo $paginaActual === 'clientes' ? 'active' : ''; ?>">
                    <span class="link-icon">🏢</span> Clientes
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Producción</div>
                <a href="/gestion_produccion/modules/productos/listar.php" class="sidebar-link <?php echo $paginaActual === 'productos' ? 'active' : ''; ?>">
                    <span class="link-icon">📦</span> Productos
                </a>
                <a href="/gestion_produccion/modules/ordenes_produccion/listar.php" class="sidebar-link <?php echo $paginaActual === 'ordenes_produccion' ? 'active' : ''; ?>">
                    <span class="link-icon">🏭</span> Órdenes de Producción
                </a>
                <a href="/gestion_produccion/modules/detalle_produccion/listar.php" class="sidebar-link <?php echo $paginaActual === 'detalle_produccion' ? 'active' : ''; ?>">
                    <span class="link-icon">⚙️</span> Detalle Producción
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Inventario y Compras</div>
                <a href="/gestion_produccion/modules/materiales/listar.php" class="sidebar-link <?php echo $paginaActual === 'materiales' ? 'active' : ''; ?>">
                    <span class="link-icon">🔩</span> Materiales
                </a>
                <a href="/gestion_produccion/modules/proveedores/listar.php" class="sidebar-link <?php echo $paginaActual === 'proveedores' ? 'active' : ''; ?>">
                    <span class="link-icon">🚚</span> Proveedores
                </a>
                <a href="/gestion_produccion/modules/maquinas/listar.php" class="sidebar-link <?php echo $paginaActual === 'maquinas' ? 'active' : ''; ?>">
                    <span class="link-icon">🔧</span> Máquinas
                </a>
                <a href="/gestion_produccion/modules/ordenes_compra/listar.php" class="sidebar-link <?php echo $paginaActual === 'ordenes_compra' ? 'active' : ''; ?>">
                    <span class="link-icon">🛒</span> Órdenes de Compra
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Finanzas</div>
                <a href="/gestion_produccion/modules/costos/listar.php" class="sidebar-link <?php echo $paginaActual === 'costos' ? 'active' : ''; ?>">
                    <span class="link-icon">💰</span> Costos
                </a>
                <a href="/gestion_produccion/modules/consumo_materiales/listar.php" class="sidebar-link <?php echo $paginaActual === 'consumo_materiales' ? 'active' : ''; ?>">
                    <span class="link-icon">📋</span> Consumo Materiales
                </a>
            </div>

        <?php elseif ($rolSidebar === 'empleado'): ?>
            <!-- EMPLEADO: perfil propio y módulos operativos -->
            <div class="sidebar-section">
                <div class="sidebar-section-title">Mi Panel</div>
                <a href="/gestion_produccion/panel_empleado.php" class="sidebar-link <?php echo $paginaActual === 'dashboard' ? 'active' : ''; ?>">
                    <span class="link-icon">📊</span> Dashboard
                </a>
                <a href="/gestion_produccion/panel_empleado.php?seccion=perfil" class="sidebar-link <?php echo $paginaActual === 'perfil' ? 'active' : ''; ?>">
                    <span class="link-icon">👤</span> Mi Perfil
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Operaciones</div>
                <a href="/gestion_produccion/panel_empleado.php?seccion=ordenes" class="sidebar-link <?php echo $paginaActual === 'ordenes' ? 'active' : ''; ?>">
                    <span class="link-icon">🏭</span> Mis Órdenes
                </a>
            </div>

        <?php elseif ($rolSidebar === 'cliente'): ?>
            <!-- CLIENTE: perfil propio y consulta de órdenes -->
            <div class="sidebar-section">
                <div class="sidebar-section-title">Mi Panel</div>
                <a href="/gestion_produccion/panel_cliente.php" class="sidebar-link <?php echo $paginaActual === 'dashboard' ? 'active' : ''; ?>">
                    <span class="link-icon">📊</span> Dashboard
                </a>
                <a href="/gestion_produccion/panel_cliente.php?seccion=perfil" class="sidebar-link <?php echo $paginaActual === 'perfil' ? 'active' : ''; ?>">
                    <span class="link-icon">👤</span> Mi Perfil
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Consultas</div>
                <a href="/gestion_produccion/panel_cliente.php?seccion=ordenes" class="sidebar-link <?php echo $paginaActual === 'ordenes' ? 'active' : ''; ?>">
                    <span class="link-icon">🏭</span> Mis Órdenes
                </a>
            </div>
        <?php endif; ?>
    </nav>

    <!-- Usuario actual y logout -->
    <div class="sidebar-user">
        <div class="sidebar-user-info">
            <div class="user-avatar"><?php echo htmlspecialchars($inicialSidebar); ?></div>
            <div class="user-details">
                <div class="user-name"><?php echo htmlspecialchars($usernameSidebar); ?></div>
                <div class="user-role"><?php echo htmlspecialchars($rolSidebar); ?></div>
            </div>
        </div>
        <a href="/gestion_produccion/logout.php" class="btn-logout">🚪 Cerrar Sesión</a>
    </div>
</aside>
