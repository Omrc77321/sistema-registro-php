<?php
require "conexion.php"; header("Content-Type: application/json; charset=utf-8");
$ok=$conn->query("DELETE FROM registros"); echo json_encode(["ok"=>$ok,"mensaje"=>$ok?"Todos los registros fueron eliminados.":"No se pudieron eliminar."]);
?>