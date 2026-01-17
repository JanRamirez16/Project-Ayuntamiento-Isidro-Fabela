<?php
require("conexion.php");
require("procesarArchivos.php");

session_start();

$idUsuario = $_SESSION['id'];

$archivo = $_FILES['archivo'];

// Define los formatos válidos
$formatos = array('.docx', '.doc', '.pdf');

// Datos extra
$tramite = "Apoyo para el registro de becas escolares";
$tipo1 = "Solicitud";

// Verificar si se han enviado archivos
if (isset($archivo)) {
    $dir = '../files/'; // Directorio donde se guardarán los archivos
    if (!file_exists($dir)) { // Comprueba si el directorio no existe y lo crea
        mkdir($dir, 0777, true);
    }

    // Procesar el primer archivo
    $result1 = procesarArchivo($archivo, $dir, $tramite, $tipo1, $idUsuario);

    // Verificar si todos los archivos se procesaron correctamente
    if ($result1['success']) {
        if ($result1['estado'] == 1) {
            $mensaje = "Ya subiste estos archivos";
            $opc = 3;
        } else {
            $opc = 1;
            $mensaje = "Archivos subidos con éxito";
        }
    } else {
        $mensaje = "Error al subir los archivos.";
        $opc = 2;
    }
} else {
    // No se han enviado archivos
    $mensaje = "No se ha seleccionado ningún archivo para subir.";
    $opc = 2;
}

$areglo = '[{"v0":"' . $res . '","v1":"' . $mensaje . '","v2":"' . $opc . '"}]';
echo ($areglo);
?>
