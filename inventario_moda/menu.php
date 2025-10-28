<?php
require_once 'includes/config.php';
require_once 'includes/auth_functions.php';

if (!$auth->isLoggedIn()) {
    exit();
}

// Menú base para todos los usuarios
$menuItems = [
    [
        'url' => 'modules/inventory/view_inventory.php',
        'text' => 'Ver Inventario',
        'roles' => [ROLE_ADMIN, ROLE_DESPACHADOR, ROLE_RECEPTOR]
    ],
    [
        'url' => 'modules/reports/generate_reports.php',
        'text' => 'Reportes',
        'roles' => [ROLE_ADMIN, ROLE_DESPACHADOR]
    ]
];

// Menú solo para administradores
if ($_SESSION['usuario_rol_id'] == ROLE_ADMIN) {
    $adminItems = [
        [
            'url' => 'modules/inventory/add_product.php',
            'text' => 'Agregar Producto',
            'roles' => [ROLE_ADMIN]
        ],
        [
            'url' => 'modules/users/manage_users.php',
            'text' => 'Gestionar Usuarios',
            'roles' => [ROLE_ADMIN]
        ]
    ];
    
    $menuItems = array_merge($adminItems, $menuItems);
}

// Filtrar items según rol
$filteredItems = array_filter($menuItems, function($item) {
    return in_array($_SESSION['usuario_rol_id'], $item['roles']);
});
?>

<nav class="menu">
    <?php foreach ($filteredItems as $item): ?>
        <a href="<?php echo htmlspecialchars($item['url']); ?>">
            <?php echo htmlspecialchars($item['text']); ?>
        </a>
    <?php endforeach; ?>
</nav>