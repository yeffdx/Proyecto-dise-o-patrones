<?php
// views/llamadas.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?view=login');
    exit();
}

require_once 'patterns/structural/CallCenterFacade.php';

$result_message = 'No se ha realizado ninguna acción.';
$llamadaId = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;

if ($llamadaId && $action === 'atender') {
    $facade = new CallCenterFacade();
    
    // Demostración: Simulación para aplicar el Decorator (Encuesta)
    // El Decorator (y el State) son invisibles para este código gracias al Facade
    $requiereEncuesta = (bool)(rand(0, 1) === 1); 
    
    $result_message = $facade->procesarLlamada((int)$llamadaId, $requiereEncuesta);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Procesamiento de Llamada</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; margin: 0; }
        .header { background-color: #333; color: white; padding: 15px; }
        .container { padding: 20px; max-width: 800px; margin: 20px auto; background: white; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { color: #007bff; }
        pre { background: #f0f0f0; padding: 15px; border-radius: 5px; overflow-x: auto; white-space: pre-wrap; word-wrap: break-word; }
        .back-button { display: block; margin-top: 20px; padding: 10px 15px; background-color: #6c757d; color: white; text-align: center; text-decoration: none; border-radius: 5px; }
        .back-button:hover { background-color: #5a6268; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Procesamiento de Llamada (Patrones en Acción)</h1>
    </div>

    <div class="container">
        <h2>Resultado de la Acción:</h2>
        
        <p>Se ejecutó la lógica simplificada a través del **Patrón Facade**.</p>
        
        <h3>Mensaje del Facade:</h3>
        <pre style="background-color: #e6ffed; border: 1px solid #c3e6cb;"><?php echo htmlspecialchars($result_message); ?></pre>

        <h3>Detalles de la Ejecución de Patrones:</h3>
        <p>A continuación, se muestra el *output* de los patrones que fueron llamados internamente:</p>
        <ul>
            <li>**Singleton:** Usado para la conexión a la BD.</li>
            <li>**State:** Manejó la transición del estado de la llamada (Persistiendo el cambio en la BD).</li>
            <li>**Observer:** Notificó a los observadores (Agentes) sobre el cambio de estado.</li>
            <li>**Decorator:** Aplicó funcionalidades extra (Costo/Descripción) antes de retornar el resumen.</li>
        </ul>

        <a href="index.php?view=dashboard" class="back-button">Volver al Dashboard</a>
    </div>
</body>
</html>