<?php
require_once 'db.php';

$codigo = trim($_GET['codigo'] ?? '');

if (empty($codigo)) {
    $error = "Código de certificado no proporcionado.";
} else {
    $stmt = $pdo->prepare("SELECT * FROM certificados WHERE codigo = ?");
    $stmt->execute([$codigo]);
    $certificado = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$certificado) {
        $error = "No se encontró ningún certificado con ese código.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Certificado - INFOUNA</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: #EAF3FB;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0D1E30;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .card {
            background: #fff;
            border: 1px solid rgba(74,142,196,0.14);
            border-radius: 16px;
            max-width: 580px;
            width: 100%;
            overflow: hidden;
            box-shadow: 0 4px 32px rgba(30,58,95,0.08);
        }

        .card-header {
            background: linear-gradient(135deg, #1E3A5F, #0D1E30);
            padding: 2rem;
            text-align: center;
            color: #EAF3FB;
        }

        .card-header p {
            font-size: 0.85rem;
            opacity: 0.7;
            margin-top: 0.25rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .card-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .badge {
            display: inline-block;
            margin-top: 1rem;
            background: rgba(74,142,196,0.2);
            color: #EAF3FB;
            border: 1px solid rgba(74,142,196,0.4);
            border-radius: 999px;
            padding: 0.25rem 1rem;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
        }

        .card-body {
            padding: 2rem;
        }

        .field {
            margin-bottom: 1.25rem;
        }

        .field label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            color: #4A8EC4;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.25rem;
        }

        .field span {
            font-size: 1rem;
            font-weight: 500;
            color: #0D1E30;
        }

        .divider {
            border: none;
            border-top: 1px solid rgba(74,142,196,0.14);
            margin: 1.25rem 0;
        }

        .verified {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #EAF3FB;
            border: 1px solid rgba(74,142,196,0.2);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            color: #1E3A5F;
            font-weight: 500;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #4A8EC4;
            flex-shrink: 0;
        }

        .error-box {
            text-align: center;
            padding: 2rem;
        }

        .error-box h2 {
            font-family: 'Playfair Display', serif;
            color: #1E3A5F;
            margin-bottom: 0.5rem;
        }

        .error-box p {
            color: #4A8EC4;
            font-size: 0.9rem;
        }

        .card-footer {
            text-align: center;
            padding: 1rem 2rem;
            font-size: 0.75rem;
            color: #4A8EC4;
            border-top: 1px solid rgba(74,142,196,0.14);
        }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <p>Instituto de Informática</p>
        <h1>Universidad Nacional del Altiplano</h1>
        <span class="badge">Verificación de Certificado</span>
    </div>

    <div class="card-body">
        <?php if (isset($error)): ?>
            <div class="error-box">
                <h2>Certificado no encontrado</h2>
                <p><?= htmlspecialchars($error) ?></p>
            </div>
        <?php else: ?>
            <div class="field">
                <label>Nombre completo</label>
                <span><?= htmlspecialchars($certificado['nombre']) ?></span>
            </div>
            <div class="field">
                <label>DNI</label>
                <span><?= htmlspecialchars($certificado['dni']) ?></span>
            </div>
            <hr class="divider">
            <div class="field">
                <label>Grado alcanzado</label>
                <span><?= htmlspecialchars($certificado['grado']) ?></span>
            </div>
            <div class="field">
                <label>Tipo de certificado</label>
                <span><?= htmlspecialchars($certificado['tipo_certificado']) ?></span>
            </div>
            <div class="field">
                <label>N° de registro</label>
                <span><?= htmlspecialchars($certificado['nro_registro']) ?></span>
            </div>
            <div class="field">
                <label>Fecha</label>
                <span><?= date('d/m/Y', strtotime($certificado['fecha'])) ?></span>
            </div>
            <hr class="divider">
            <div class="verified">
                <div class="dot"></div>
                Certificado verificado — Código: <?= htmlspecialchars($certificado['codigo']) ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="card-footer">
        infouna.edu.pe &nbsp;·&nbsp; Verificación oficial de certificados
    </div>
</div>
</body>
</html>
