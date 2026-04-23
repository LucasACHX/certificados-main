<?php
// prueba 1.0
require_once '../vendor/autoload.php';
include '../db.php';

use PhpOffice\PhpWord\TemplateProcessor;

// prueba 2.000
$id = $_GET['id'] ?? null;

if (!$id) {
    die("Error: No se proporcionó el ID.");
}

// 3. Consultamos los datos en la base de datos
try {
    $stmt = $pdo->prepare("SELECT * FROM certificados WHERE id = ?");
    $stmt->execute([$id]);
    $c = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$c) {
        die("Error: Certificado no encontrado.");
    }
} catch (Exception $e) {
    die("Error de conexión: " . $e->getMessage());
}

try {
    // 4. Cargamos tu plantilla (Asegúrate de que esté en la carpeta admin)
    $archivoPlantilla = 'plantilla.docx';
    
    if (!file_exists($archivoPlantilla)) {
        die("Error: No se encuentra el archivo $archivoPlantilla en la carpeta admin.");
    }

    $template = new TemplateProcessor($archivoPlantilla);

    // 5. Reemplazamos las etiquetas del Word
    // Asegúrate de que en tu Word diga exactamente ${nombre}, ${grado}, etc.
    $template->setValue('nombre', $c['nombre']);
    $template->setValue('grado', $c['grado']);
    $template->setValue('codigo', $c['codigo']);
    $template->setValue('fecha', date('d/m/Y', strtotime($c['fecha'])));

    // 6. Forzamos la descarga del archivo .docx
    $nombreArchivo = "Certificado_" . str_replace(' ', '_', $c['dni']) . ".docx";
    
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: attachment; filename="'.$nombreArchivo.'"');
    header('Cache-Control: max-age=0');
    
    $template->saveAs('php://output');
    exit;

} catch (Exception $e) {
    echo "Error al generar el Word: " . $e->getMessage();
}