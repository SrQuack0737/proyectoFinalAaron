<?php
// procesar.php - SOLO PROCESAMIENTO
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ============================================
// TUS DATOS DE INFINITYFREE
// ============================================
$servername = "sql213.infinityfree.com";
$username = "if0_40572603";
$password = "M2WrTrTqaG4WI";
$dbname = "if0_40572603_usuarios_db";

// ============================================
// CREAR CONEXIÓN
// ============================================
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Seleccionar base de datos
if (!$conn->select_db($dbname)) {
    die("Error al seleccionar la base de datos: " . $conn->error);
}

// ============================================
// CREAR TABLA SI NO EXISTE
// ============================================
$sql_create_table = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) UNIQUE NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    comentario TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!$conn->query($sql_create_table)) {
    die("Error creando tabla: " . $conn->error);
}

// ============================================
// FUNCIONES AUXILIARES
// ============================================
function limpiarDato($dato) {
    return htmlspecialchars(strip_tags(trim($dato)));
}

function generarHash($contrasena) {
    return password_hash($contrasena, PASSWORD_DEFAULT);
}

function verificarHash($contrasena, $hash) {
    return password_verify($contrasena, $hash);
}

// ============================================
// PROCESAR FORMULARIOS
// ============================================
$mensaje = '';
$error = '';
$modo = '';
$usuario_actual = null;

// REGISTRAR NUEVO USUARIO
if (isset($_POST['registrar_usuario'])) {
    $usuario = limpiarDato($_POST['usuario']);
    $nombre = limpiarDato($_POST['nombre']);
    $correo = limpiarDato($_POST['correo']);
    $comentario = limpiarDato($_POST['comentario']);
    $contrasena = $_POST['contrasena'];
    
    // Validaciones básicas
    if (empty($usuario) || empty($nombre) || empty($correo) || empty($contrasena)) {
        $error = "Todos los campos marcados con * son obligatorios";
    } elseif (strlen($contrasena) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres";
    } else {
        // Verificar si el usuario ya existe
        $sql = "SELECT id FROM usuarios WHERE usuario = ? OR correo = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $usuario, $correo);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error = "El usuario o correo ya existe";
        } else {
            // Insertar nuevo usuario
            $hash_contrasena = generarHash($contrasena);
            $sql = "INSERT INTO usuarios (usuario, nombre, correo, contrasena, comentario) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssss", $usuario, $nombre, $correo, $hash_contrasena, $comentario);
            
            if ($stmt->execute()) {
                $mensaje = "Usuario registrado exitosamente";
            } else {
                $error = "Error al registrar usuario: " . $conn->error;
            }
        }
        $stmt->close();
    }
}

// AUTENTICAR PARA EDITAR/ELIMINAR
if (isset($_POST['autenticar_usuario'])) {
    $usuario = limpiarDato($_POST['usuario_login']);
    $contrasena = $_POST['contrasena_login'];
    $accion = $_POST['accion'];
    
    if (empty($usuario) || empty($contrasena)) {
        $error = "Usuario y contraseña son requeridos";
    } else {
        // Buscar usuario
        $sql = "SELECT * FROM usuarios WHERE usuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $usuario_data = $result->fetch_assoc();
            
            // Verificar contraseña
            if (verificarHash($contrasena, $usuario_data['contrasena'])) {
                $modo = $accion;
                $usuario_actual = $usuario_data;
                
                if ($accion == 'eliminar') {
                    $mensaje = "Usuario autenticado. Confirma la eliminación abajo.";
                }
            } else {
                $error = "Contraseña incorrecta";
            }
        } else {
            $error = "Usuario no encontrado";
        }
        $stmt->close();
    }
}

// ACTUALIZAR USUARIO
if (isset($_POST['actualizar_usuario'])) {
    $id = $_POST['id'];
    $nombre = limpiarDato($_POST['nombre']);
    $correo = limpiarDato($_POST['correo']);
    $comentario = limpiarDato($_POST['comentario']);
    
    if (empty($nombre) || empty($correo)) {
        $error = "Nombre y correo son obligatorios";
    } else {
        // Si se proporciona nueva contraseña
        if (!empty($_POST['nueva_contrasena'])) {
            $nueva_contrasena = generarHash($_POST['nueva_contrasena']);
            $sql = "UPDATE usuarios SET nombre = ?, correo = ?, comentario = ?, contrasena = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssi", $nombre, $correo, $comentario, $nueva_contrasena, $id);
        } else {
            $sql = "UPDATE usuarios SET nombre = ?, correo = ?, comentario = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $nombre, $correo, $comentario, $id);
        }
        
        if ($stmt->execute()) {
            $mensaje = "Usuario actualizado exitosamente";
            $modo = '';
            $usuario_actual = null;
        } else {
            $error = "Error al actualizar usuario: " . $conn->error;
        }
        $stmt->close();
    }
}

// ELIMINAR USUARIO
if (isset($_POST['confirmar_eliminar'])) {
    $id = $_POST['id'];
    
    $sql = "DELETE FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $mensaje = "Usuario eliminado exitosamente";
        $modo = '';
        $usuario_actual = null;
    } else {
        $error = "Error al eliminar usuario: " . $conn->error;
    }
    $stmt->close();
}

// ============================================
// OBTENER LISTA DE USUARIOS
// ============================================
$usuarios = [];
$sql = "SELECT id, usuario, nombre, correo, comentario, 
               DATE_FORMAT(fecha_registro, '%d/%m/%Y %H:%i') as fecha_registro,
               DATE_FORMAT(fecha_actualizacion, '%d/%m/%Y %H:%i') as fecha_actualizacion 
        FROM usuarios 
        ORDER BY fecha_registro DESC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    $usuarios = $result->fetch_all(MYSQLI_ASSOC);
}
?>