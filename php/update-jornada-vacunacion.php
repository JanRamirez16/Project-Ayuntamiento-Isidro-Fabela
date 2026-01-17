<?php
require("conexion.php");
require("actualizarArchivos.php");

session_start();

$idUsuario = $_SESSION['id'];

$archivo = $_FILES['archivo'];
$archivo2 = $_FILES['archivo2'];
$archivo3 = $_FILES['archivo3'];

// Define los formatos válidos
$formatos = array('.docx', '.doc', '.pdf');

// Datos extra
$tramite = "Jornada de Vacunacion";
$tipo1 = "cartilla de vacunacion";
$tipo2 = "curp";
$tipo3 = "solicitud de campaña";

// Verificar si se han enviado archivos
if (isset($archivo) && isset($archivo2) && isset($archivo3)) {
    $dir = '../files/'; // Directorio donde se guardarán los archivos
    if (!file_exists($dir)) { // Comprueba si el directorio no existe y lo crea
        mkdir($dir, 0777, true);
    }

    // Procesar el primer archivo
    $result1 = actualizarArchivo($archivo, $dir, $tramite, $tipo1, $idUsuario);

    // Procesar el segundo archivo
    $result2 = actualizarArchivo($archivo2, $dir, $tramite, $tipo2, $idUsuario);

    // Procesar el tercer archivo
    $result3 = actualizarArchivo($archivo3, $dir, $tramite, $tipo3, $idUsuario);

    // Verificar si todos los archivos se procesaron correctamente
    if ($result1['success'] && $result2['success'] && $result3['success']) {
        $opc = 1;
        $mensaje = "Archivos actualizados con éxito";
    } else {
        $mensaje = "Error al actualizar los archivos.";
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