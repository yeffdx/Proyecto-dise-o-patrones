<?php
// views/login.php

// Requiere la configuración y el modelo Agente
require_once 'models/Agente.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $agente = new Agente();
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    // Llama al método login del modelo Agente
    if ($agente->login($usuario, $password)) {
        // Credenciales válidas
        $_SESSION['user_id'] = $agente->id;
        $_SESSION['user_name'] = $agente->nombre;
        header('Location: index.php?view=dashboard');
        exit();
    } else {
        $error = '❌ Usuario o contraseña incorrectos. (Prueba con "admin" y "1234")';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - <?php echo APP_NAME; ?></title>
    
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #3498db, #2c3e50); /* Degradado de azul */
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
        }
        .login-container { 
            background: white; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.2); 
            width: 350px; 
            text-align: center;
        }
        h2 { 
            color: #3498db; 
            margin-bottom: 30px; 
            font-weight: 600;
        }
        label {
            display: block;
            text-align: left;
            margin-top: 15px;
            font-weight: 500;
            color: #555;
        }
        input[type="text"], input[type="password"] { 
            width: 100%; 
            padding: 12px; 
            margin: 8px 0; 
            border: 1px solid #ccc; 
            border-radius: 6px; 
            box-sizing: border-box; 
            transition: border-color 0.3s;
        }
        input[type="text"]:focus, input[type="password"]:focus {
            border-color: #3498db;
            outline: none;
        }
        button { 
            background-color: #2ecc71; /* Botón verde para llamar la atención */
            color: white; 
            padding: 14px 20px; 
            margin-top: 25px; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            width: 100%; 
            font-size: 1.1em;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        button:hover { 
            background-color: #27ae60; 
        }
        .error { 
            color: #e74c3c; 
            background-color: #fceae9;
            border: 1px solid #e74c3c;
            padding: 10px;
            border-radius: 4px;
            text-align: center; 
            margin-bottom: 20px; 
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2><?php echo APP_NAME; ?></h2>
        
        <?php if ($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
        
        <form method="POST">
            <label for="usuario">Usuario</label>
            <input type="text" placeholder="admin" name="usuario" required>

            <label for="password">Contraseña</label>
            <input type="password" placeholder="1234" name="password" required>
                
            <button type="submit">Iniciar Sesión</button>
        </form>
    </div>
</body>
</html>