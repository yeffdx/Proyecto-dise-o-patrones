<?php
// views/dashboard.php

// Comprobar la sesión (la sesión ya se inició en index.php)
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?view=login');
    exit();
}

// Estos require_once ya deberían estar en index.php, pero los mantenemos por robustez
require_once 'models/Llamada.php'; 

// Lógica para obtener todas las llamadas
$llamadaModel = new Llamada();
$stmt = $llamadaModel->readAll();
$calls = $stmt->fetchAll(PDO::FETCH_ASSOC);

$user_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
    
    <style>
        /* Estilos Generales y Tipografía */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background-color: #f4f4f9; color: #333; }
        .container { padding: 30px; max-width: 1200px; margin: 0 auto; }
        
        /* Header (Cabecera) */
        .header { 
            background-color: #2c3e50; /* Azul oscuro */
            color: white; 
            padding: 15px 30px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .header h1 { margin: 0; font-size: 1.6em; font-weight: 500; }
        .header a { 
            color: #ecf0f1; 
            text-decoration: none; 
            padding: 8px 15px; 
            border: 1px solid #ecf0f1; 
            border-radius: 4px; 
            transition: background-color 0.3s;
        }
        .header a:hover { 
            background-color: #34495e; /* Oscurece al pasar el ratón */
        }
        
        /* Títulos de Sección */
        h2 { 
            color: #2980b9; 
            border-bottom: 3px solid #3498db; 
            padding-bottom: 10px; 
            margin-top: 25px; 
            font-weight: 600;
        }
        
        /* Estilos de Tabla */
        table { 
            width: 100%; 
            border-collapse: separate; 
            border-spacing: 0; 
            margin-top: 20px; 
            background: white; 
            border-radius: 8px; 
            overflow: hidden; 
            box-shadow: 0 8px 16px rgba(0,0,0,0.1); 
        }
        th, td { 
            padding: 12px 15px; 
            text-align: left; 
            border-bottom: 1px solid #ecf0f1; 
        }
        th { 
            background-color: #3498db; /* Azul primario */
            color: white; 
            font-weight: 600; 
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover {
            background-color: #f8f9fa;
        }

        /* Estilos de Estado Dinámico */
        .status-pendiente { background-color: #f1c40f; color: #856404; font-weight: 600; } /* Amarillo */
        .status-atendida { background-color: #2ecc71; color: white; font-weight: 600; } /* Verde Esmeralda */
        .status-finalizada { background-color: #95a5a6; color: white; font-weight: 600; } /* Gris */
        
        /* Estilos de Botón de Acción */
        .action-button { 
            background-color: #e74c3c; /* Rojo Ladrillo */
            color: white; 
            padding: 8px 12px; 
            text-decoration: none; 
            border-radius: 5px; 
            font-weight: 500;
            transition: background-color 0.3s;
            display: inline-block;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .action-button:hover { 
            background-color: #c0392b; 
        }
        
        /* Nota a pie de tabla */
        .note { 
            margin-top: 25px; 
            font-size: 0.9em; 
            color: #7f8c8d;
            padding: 10px;
            border-left: 5px solid #3498db;
            background-color: #ecf0f1;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dashboard - Bienvenido, <?php echo $user_name; ?> (Agente #<?php echo $_SESSION['user_id']; ?>)</h1>
        <a href="index.php?view=logout">Cerrar Sesión</a>
    </div>

    <div class="container">
        <h2>Gestión de Llamadas (Patrones State & Decorator)</h2>
        
        <?php if (count($calls) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Agente Asignado</th>
                        <th>Descripción</th>
                        <th>Estado Actual</th>
                        <th>Acción (Facade)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($calls as $call): ?>
                    <tr>
                        <td><?php echo $call['id']; ?></td>
                        <td><?php echo htmlspecialchars($call['nombre_cliente']); ?></td>
                        <td><?php echo htmlspecialchars($call['nombre_agente']); ?></td>
                        <td><?php echo htmlspecialchars($call['descripcion']); ?></td>
                        <td class="status-<?php echo $call['estado']; ?>">
                            <strong><?php echo strtoupper($call['estado']); ?></strong>
                        </td>
                        <td>
                            <?php if ($call['estado'] !== 'finalizada'): ?>
                                <a href="index.php?view=llamadas&action=atender&id=<?php echo $call['id']; ?>" 
                                   class="action-button">
                                    ATENDER / PROCESAR (Facade)
                                </a>
                            <?php else: ?>
                                ✅ Finalizada
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay llamadas registradas en la base de datos.</p>
        <?php endif; ?>
        <p class="note">
            * Al hacer clic en ATENDER/PROCESAR, se invoca el **Patrón Facade** que a su vez ejecuta el **Patrón State** (cambio de estado) y el **Patrón Decorator** (añadir funcionalidades/costos).
        </p>
    </div>
</body>
</html>