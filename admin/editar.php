<?php
require_once '../db.php';

$id = intval($_GET['id'] ?? 0);
$error = '';

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM certificados WHERE id = ?");
$stmt->execute([$id]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$c) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo           = trim($_POST['codigo'] ?? '');
    $nombre           = trim($_POST['nombre'] ?? '');
    $dni              = trim($_POST['dni'] ?? '');
    $grado            = trim($_POST['grado'] ?? '');
    $tipo_certificado = trim($_POST['tipo_certificado'] ?? '');
    $nro_registro     = trim($_POST['nro_registro'] ?? '');
    $fecha            = trim($_POST['fecha'] ?? '');

    if (!$codigo || !$nombre || !$dni || !$grado || !$tipo_certificado || !$nro_registro || !$fecha) {
        $error = "Todos los campos son obligatorios.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE certificados SET codigo=?, nombre=?, dni=?, grado=?, tipo_certificado=?, nro_registro=?, fecha=? WHERE id=?");
            $stmt->execute([$codigo, $nombre, $dni, $grado, $tipo_certificado, $nro_registro, $fecha, $id]);
            header("Location: index.php?guardado=1");
            exit;
        } catch (PDOException $e) {
            $error = "El código ya existe o hubo un error al actualizar.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Certificado - INFOUNA</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #EAF3FB; font-family: 'Plus Jakarta Sans', sans-serif; color: #0D1E30; min-height: 100vh; }

        .topbar {
            background: linear-gradient(135deg, #1E3A5F, #0D1E30);
            padding: 1.25rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar h1 { font-family: 'Playfair Display', serif; color: #EAF3FB; font-size: 1.25rem; }
        .topbar a { color: rgba(234,243,251,0.7); font-size: 0.8rem; text-decoration: none; }
        .topbar a:hover { color: #EAF3FB; }

        .container { max-width: 640px; margin: 2rem auto; padding: 0 1.5rem; }

        .card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid rgba(74,142,196,0.14);
            box-shadow: 0 2px 16px rgba(30,58,95,0.06);
            overflow: hidden;
        }

        .card-header {
            background: #f5f9fd;
            border-bottom: 1px solid rgba(74,142,196,0.14);
            padding: 1.25rem 1.5rem;
        }
        .card-header h2 { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: #1E3A5F; }

        .card-body { padding: 1.5rem; }

        .field { margin-bottom: 1.25rem; }
        .field label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: #4A8EC4;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 0.4rem;
        }
        .field input, .field select {
            width: 100%;
            padding: 0.65rem 0.875rem;
            border: 1px solid rgba(74,142,196,0.3);
            border-radius: 8px;
            font-size: 0.9rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0D1E30;
            background: #fff;
            outline: none;
            transition: border-color 0.2s;
        }
        .field input:focus, .field select:focus { border-color: #4A8EC4; }

        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        .error {
            background: #fff0f0;
            border: 1px solid rgba(192,57,43,0.2);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            color: #c0392b;
            font-size: 0.875rem;
            margin-bottom: 1.25rem;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .btn {
            padding: 0.65rem 1.5rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .btn-primary { background: linear-gradient(135deg, #4A8EC4, #1E3A5F); color: #fff; }
        .btn-secondary { background: #EAF3FB; color: #1E3A5F; border: 1px solid rgba(74,142,196,0.3); }
    </style>
</head>
<body>

<div class="topbar">
    <h1>Editar Certificado</h1>
    <a href="index.php">← Volver al panel</a>
</div>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>Editando: <?= htmlspecialchars($c['codigo']) ?></h2>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="field">
                        <label>Código</label>
                        <input type="text" name="codigo" value="<?= htmlspecialchars($_POST['codigo'] ?? $c['codigo']) ?>">
                    </div>
                    <div class="field">
                        <label>DNI</label>
                        <input type="text" name="dni" value="<?= htmlspecialchars($_POST['dni'] ?? $c['dni']) ?>">
                    </div>
                </div>

                <div class="field">
                    <label>Nombre completo</label>
                    <input type="text" name="nombre" value="<?= htmlspecialchars($_POST['nombre'] ?? $c['nombre']) ?>">
                </div>

                <div class="field">
                    <label>Grado alcanzado</label>
                    <input type="text" name="grado" value="<?= htmlspecialchars($_POST['grado'] ?? $c['grado']) ?>">
                </div>

                <div class="row">
                    <div class="field">
                        <label>Tipo de certificado</label>
                        <select name="tipo_certificado">
                            <option value="Diplomado" <?= ($_POST['tipo_certificado'] ?? $c['tipo_certificado']) === 'Diplomado' ? 'selected' : '' ?>>Diplomado</option>
                            <option value="Certificado" <?= ($_POST['tipo_certificado'] ?? $c['tipo_certificado']) === 'Certificado' ? 'selected' : '' ?>>Certificado</option>
                            <option value="Diploma" <?= ($_POST['tipo_certificado'] ?? $c['tipo_certificado']) === 'Diploma' ? 'selected' : '' ?>>Diploma</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>N° de registro</label>
                        <input type="text" name="nro_registro" value="<?= htmlspecialchars($_POST['nro_registro'] ?? $c['nro_registro']) ?>">
                    </div>
                </div>

                <div class="field">
                    <label>Fecha</label>
                    <input type="date" name="fecha" value="<?= htmlspecialchars($_POST['fecha'] ?? $c['fecha']) ?>">
                </div>

                <div class="actions">
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar certificado</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
