<?php
require_once '../db.php';

// Consultamos los certificados
$stmt = $pdo->query("SELECT * FROM certificados ORDER BY created_at DESC");
$certificados = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mensajes de confirmación
if (isset($_GET['eliminado'])) $msg = "Certificado eliminado correctamente.";
if (isset($_GET['guardado'])) $msg = "Certificado guardado correctamente.";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - INFOUNA</title>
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
        .topbar span { color: rgba(234,243,251,0.6); font-size: 0.8rem; }

        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem; }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .toolbar h2 { font-size: 1rem; font-weight: 600; color: #1E3A5F; }

        .btn {
            display: inline-block;
            padding: 0.6rem 1.25rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: 0.3s;
        }
        .btn-primary { background: linear-gradient(135deg, #4A8EC4, #1E3A5F); color: #fff; }
        .btn-edit { background: #EAF3FB; color: #1E3A5F; border: 1px solid rgba(74,142,196,0.3); }
        .btn-delete { background: #fff0f0; color: #c0392b; border: 1px solid rgba(192,57,43,0.2); }
        .btn-download { background: #f0f7ff; color: #1E3A5F; border: 1px solid rgba(74,142,196,0.3); }
        .btn:hover { opacity: 0.8; transform: translateY(-1px); }

        .msg {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
            color: #155724;
            font-size: 0.875rem;
        }

        .table-wrap {
            background: #fff;
            border-radius: 12px;
            border: 1px solid rgba(74,142,196,0.14);
            overflow: hidden;
            box-shadow: 0 2px 16px rgba(30,58,95,0.06);
        }

        table { width: 100%; border-collapse: collapse; }
        thead { background: #1E3A5F; }
        thead th { color: #EAF3FB; padding: 0.875rem 1rem; text-align: left; font-size: 0.78rem; font-weight: 600; text-transform: uppercase; }
        tbody tr { border-bottom: 1px solid rgba(74,142,196,0.1); }
        tbody td { padding: 0.875rem 1rem; font-size: 0.875rem; }

        .badge { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
        .badge-certificado { background: rgba(30,58,95,0.08); color: #1E3A5F; }

        .actions { display: flex; gap: 0.5rem; }
    </style>
</head>
<body>

<div class="topbar">
    <h1>Panel de Certificados — INFOUNA</h1>
    <span>infouna.unap.edu.pe</span>
</div>

<div class="container">
    <?php if (isset($msg)): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="toolbar">
        <h2>Total: <?= count($certificados) ?> certificado(s)</h2>
        <a href="crear.php" class="btn btn-primary">+ Nuevo certificado</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>DNI</th>
                    <th>Grado</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($certificados)): ?>
                    <tr><td colspan="6" style="text-align:center; padding:2rem;">No hay registros.</td></tr>
                <?php else: ?>
                    <?php foreach ($certificados as $c): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($c['codigo']) ?></strong></td>
                        <td><?= htmlspecialchars($c['nombre']) ?></td>
                        <td><?= htmlspecialchars($c['dni']) ?></td>
                        <td><?= htmlspecialchars($c['grado']) ?></td>
                        <td>
                            <span class="badge badge-certificado">
                                <?= htmlspecialchars($c['tipo_certificado']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="editar.php?id=<?= $c['id'] ?>" class="btn btn-edit">Editar</a>
                                <a href="eliminar.php?id=<?= $c['id'] ?>" class="btn btn-delete" onclick="return confirm('¿Eliminar certificado?')">Eliminar</a>
                                <a href="generar_certificado.php?id=<?= $c['id'] ?>" class="btn btn-download">Descargar</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>