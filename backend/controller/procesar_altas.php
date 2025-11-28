<?php
include_once("DAO.php");
include_once('../model/allModels.php');
header("Content-Type: application/json");
$alumboResult = false;

$dao = new DAO();

$modelo = array();

$filtrados = array();

$tabla = $_POST["tabla"];
unset($_POST['tabla']);

$modelo = Models::cleanKeys($_POST, "caja_");

//==============VALIDAR (hagalo lado de cliente)
$datos_correctos = true;
$res = false;
if ($datos_correctos) { $res = $dao->agregar($tabla, $modelo); }
if($res != false) $res = true;
$json = array("status" => $res);

echo json_encode($json);
?>

