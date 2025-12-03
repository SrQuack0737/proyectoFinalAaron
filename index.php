<?php
// index.php - SOLO INTERFAZ
// Incluir el archivo de procesamiento
include 'procesar.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Usuarios</title>
    <style>
        /* ESTILOS CSS - Coloca aquí tu CSS completo */
        :root {
            --primario: #6366f1;
            --primario-oscuro: #4f46e5;
            --secundario: #10b981;
            --secundario-oscuro: #0da271;
            --peligro: #ef4444;
            --peligro-oscuro: #dc2626;
            --fondo: #f8fafc;
            --fondo-card: #ffffff;
            --texto: #1e293b;
            --texto-secundario: #64748b;
            --borde: #e2e8f0;
            --sombra: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            --gris: #94a3b8;
            --verde-claro: #34d399;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
        }

        .header {
            background: white;
            border-radius: 20px 20px 0 0;
            padding: 40px;
            position: relative;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: var(--sombra);
        }

        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        @media (max-width: 1024px) {
            .main-content {
                grid-template-columns: 1fr;
            }
        }

        .section {
            background: var(--fondo-card);
            border-radius: 15px;
            padding: 30px;
            box-shadow: var(--sombra);
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 15px;
            color: var(--primario);
            margin-bottom: 25px;
            font-size: 1.5rem;
        }

        .icono {
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--texto);
        }

        .form-label.required::after {
            content: " *";
            color: var(--peligro);
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--borde);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--fondo);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primario);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primario), var(--primario-oscuro));
            color: white;
        }

        .btn-success {
            background: linear-gradient(135deg, var(--secundario), var(--secundario-oscuro));
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--peligro), var(--peligro-oscuro));
            color: white;
        }

        .btn-secondary {
            background: var(--fondo);
            color: var(--texto);
            border: 2px solid var(--borde);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .mensaje-exito {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            border: 2px solid var(--verde-claro);
            color: #065f46;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-weight: 500;
            animation: fadeIn 0.5s ease;
        }

        .mensaje-error {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            border: 2px solid var(--peligro);
            color: #7f1d1d;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-weight: 500;
            animation: fadeIn 0.5s ease;
        }

        .tabla-container {
            background: var(--fondo-card);
            border-radius: 15px;
            padding: 30px;
            box-shadow: var(--sombra);
            grid-column: 1 / -1;
        }

        .tabla-scroll {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th {
            background: var(--fondo);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: var(--texto);
            border-bottom: 3px solid var(--borde);
        }

        td {
            padding: 15px;
            border-bottom: 1px solid var(--borde);
            color: var(--texto);
        }

        tr:hover {
            background: var(--fondo);
        }

        .footer {
            background: var(--texto);
            color: white;
            padding: 30px;
            border-radius: 0 0 20px 20px;
            text-align: center;
            box-shadow: var(--sombra);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER ELEGANTE -->
        <div class="header">
            <h1>Sistema de Gestión de Usuarios</h1>
            <p style="color: var(--gris); margin-top: 10px;">Administración elegante y segura de usuarios</p>
        </div>
        
        <!-- CONTENIDO PRINCIPAL -->
        <div class="main-content">
            <!-- MENSAJES DEL SISTEMA -->
            <?php 
            if (!empty($mensaje)) {
                echo '<div class="mensaje-exito">✓ ' . $mensaje . '</div>';
            }
            if (!empty($error)) {
                echo '<div class="mensaje-error">✗ ' . $error . '</div>';
            }
            ?>
            
            <!-- SECCIÓN 1: FORMULARIO DE REGISTRO/EDICIÓN -->
            <div class="section">
                <h2 class="section-title">
                    <div class="icono"><?php echo ($modo == 'editar' && isset($usuario_actual)) ? '✏️' : '📝'; ?></div>
                    <?php echo ($modo == 'editar' && isset($usuario_actual)) ? 'Editar Usuario' : 'Registrar Nuevo Usuario'; ?>
                </h2>
                
                <form method="POST" action="">
                    <?php if ($modo == 'editar' && isset($usuario_actual)): ?>
                        <input type="hidden" name="id" value="<?php echo $usuario_actual['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label class="form-label required" for="usuario">Usuario</label>
                        <input type="text" id="usuario" name="usuario" class="form-control" 
                               value="<?php echo ($modo == 'editar' && isset($usuario_actual)) ? $usuario_actual['usuario'] : ''; ?>"
                               <?php echo ($modo == 'editar') ? 'readonly' : 'required'; ?>>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required" for="nombre">Nombre Completo</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" 
                               value="<?php echo ($modo == 'editar' && isset($usuario_actual)) ? $usuario_actual['nombre'] : ''; ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required" for="correo">Correo Electrónico</label>
                        <input type="email" id="correo" name="correo" class="form-control" 
                               value="<?php echo ($modo == 'editar' && isset($usuario_actual)) ? $usuario_actual['correo'] : ''; ?>"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required" for="contrasena">
                            <?php echo ($modo == 'editar') ? 'Nueva Contraseña (dejar vacío para no cambiar)' : 'Contraseña'; ?>
                        </label>
                        <input type="password" id="contrasena" name="<?php echo ($modo == 'editar') ? 'nueva_contrasena' : 'contrasena'; ?>" 
                               class="form-control" <?php echo ($modo != 'editar') ? 'required' : ''; ?>>
                        <small style="color: var(--gris); font-size: 0.85rem; display: block; margin-top: 5px;">
                            Mínimo 6 caracteres
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="comentario">Comentario</label>
                        <textarea id="comentario" name="comentario" class="form-control"><?php echo ($modo == 'editar' && isset($usuario_actual)) ? $usuario_actual['comentario'] : ''; ?></textarea>
                    </div>
                    
                    <div class="btn-group">
                        <?php if ($modo == 'editar' && isset($usuario_actual)): ?>
                            <button type="submit" name="actualizar_usuario" class="btn btn-success">
                                <span>💾</span> Actualizar Usuario
                            </button>
                            <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <?php else: ?>
                            <button type="submit" name="registrar_usuario" class="btn btn-primary">
                                <span>📋</span> Registrar Usuario
                            </button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- SECCIÓN 2: AUTENTICACIÓN PARA EDITAR/ELIMINAR -->
            <div class="section">
                <h2 class="section-title">
                    <div class="icono">🔐</div>
                    Gestión de Usuario Existente
                </h2>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label required" for="usuario_login">Usuario</label>
                        <input type="text" id="usuario_login" name="usuario_login" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label required" for="contrasena_login">Contraseña</label>
                        <input type="password" id="contrasena_login" name="contrasena_login" class="form-control" required>
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" name="accion" value="editar" class="btn btn-success">
                            <span>✏️</span> Editar Usuario
                        </button>
                        <button type="submit" name="accion" value="eliminar" class="btn btn-danger">
                            <span>🗑️</span> Eliminar Usuario
                        </button>
                    </div>
                    
                    <!-- CAMPO OCULTO PARA IDENTIFICAR QUE ES AUTENTICACIÓN -->
                    <input type="hidden" name="autenticar_usuario" value="1">
                </form>
                
                <?php if ($modo == 'eliminar' && isset($usuario_actual)): ?>
                <!-- TARJETA DE CONFIRMACIÓN DE ELIMINACIÓN -->
                <div style="margin-top: 20px; background: #fee2e2; padding: 20px; border-radius: 10px; border: 2px solid var(--peligro);">
                    <h3 style="color: var(--peligro-oscuro); margin-bottom: 15px;">Confirmar Eliminación</h3>
                    <p style="margin-bottom: 20px; color: #7f1d1d;">
                        ¿Estás seguro de que deseas eliminar permanentemente al usuario <strong><?php echo $usuario_actual['nombre']; ?></strong>?
                        Esta acción no se puede deshacer.
                    </p>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="id" value="<?php echo $usuario_actual['id']; ?>">
                        <button type="submit" name="confirmar_eliminar" class="btn btn-danger" style="width: 100%;">
                            <span>⚠️</span> Confirmar Eliminación Permanente
                        </button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- SECCIÓN 3: TABLA DE USUARIOS -->
            <div class="tabla-container">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2 class="section-title">
                        <div class="icono">📊</div>
                        Vista de Usuarios Registrados
                    </h2>
                    <div style="color: var(--verde-claro); font-weight: 500;">
                        Total: <?php echo count($usuarios); ?> usuarios
                    </div>
                </div>
                
                <div class="tabla-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Comentario</th>
                                <th>Registro</th>
                                <th>Actualización</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($usuarios)): ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 40px; color: var(--gris);">
                                        No hay usuarios registrados todavía
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td><?php echo $usuario['id']; ?></td>
                                    <td><strong><?php echo $usuario['usuario']; ?></strong></td>
                                    <td><?php echo $usuario['nombre']; ?></td>
                                    <td><?php echo $usuario['correo']; ?></td>
                                    <td><?php echo !empty($usuario['comentario']) ? $usuario['comentario'] : '—'; ?></td>
                                    <td><?php echo $usuario['fecha_registro']; ?></td>
                                    <td><?php echo $usuario['fecha_actualizacion']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- FOOTER -->
        <div class="footer">
            <p>Sistema de Gestión de Usuarios &copy; <?php echo date('Y'); ?> - Desarrollado con PHP, MySQL y CSS3</p>
        </div>
    </div>
</body>
</html>