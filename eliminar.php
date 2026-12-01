<?php
require "conexion.php"; header("Content-Type: application/json; charset=utf-8");
$id=(int)($_POST["id"]??0); if($id<=0){http_response_code(422);echo json_encode(["ok"=>false,"mensaje"=>"ID inválido"]);exit;}
$s=$conn->prepare("DELETE FROM registros WHERE id=?");$s->bind_param("i",$id);$ok=$s->execute();$s->close();
echo json_encode(["ok"=>$ok,"mensaje"=>$ok?"Registro eliminado.":"No se pudo eliminar."]);
?>