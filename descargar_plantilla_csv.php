<?php
// Crear plantilla CSV para carga de productos

$nombreArchivo = 'plantilla_productos_' . date('Y-m-d') . '.csv';

// Configurar cabeceras para descarga
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
header('Pragma: no-cache');
header('Expires: 0');

// Crear el archivo CSV
$output = fopen('php://output', 'w');

// Agregar BOM para UTF-8 (para que Excel lo reconozca correctamente)
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Encabezados
$encabezados = [
    'nombre',
    'url_foto',
    'descripcion',
    'cantidad',
    'valor_de_compra',
    'valor_de_venta',
    'id_categoriaproducto',
    'id_categoriaedad',
    'id_estilo',
    'id_tallas'
];

fputcsv($output, $encabezados);

// Ejemplos de datos
$ejemplos = [
    [
        'Camisa Casual Azul',
        'https://ejemplo.com/imagen1.jpg',
        'Camisa casual de algodón color azul',
        50,
        15000,
        25000,
        4,
        2,
        1,
        3
    ],
    [
        'Zapatos Deportivos',
        'https://ejemplo.com/imagen2.jpg',
        'Zapatos deportivos para correr',
        30,
        45000,
        75000,
        8,
        1,
        2,
        5
    ],
    [
        'Collar de Plata',
        'https://ejemplo.com/imagen3.jpg',
        'Collar elegante de plata 925',
        20,
        30000,
        50000,
        1,
        '',
        3,
        ''
    ]
];

foreach ($ejemplos as $ejemplo) {
    fputcsv($output, $ejemplo);
}

fclose($output);
exit;
?>
