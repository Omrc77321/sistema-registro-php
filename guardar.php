<?php
require "conexion.php"; header("Content-Type: application/json; charset=utf-8");
if($_SERVER["REQUEST_METHOD"]!=="POST"){http_response_code(405);echo json_encode(["ok"=>false,"mensaje"=>"Método no permitido"]);exit;}
$id=(int)($_POST["id"]??0); $nombre=trim($_POST["nombre"]??""); $correo=trim($_POST["correo"]??""); $telefono=trim($_POST["telefono"]??""); $ciudad=trim($_POST["ciudad"]??"");
if($nombre===""||$correo===""){http_response_code(422);echo json_encode(["ok"=>false,"mensaje"=>"Nombre y correo son obligatorios"]);exit;}
if(!filter_var($correo,FILTER_VALIDATE_EMAIL)){http_response_code(422);echo json_encode(["ok"=>false,"mensaje"=>"El correo no es válido"]);exit;}
if($id>0){$s=$conn->prepare("UPDATE registros SET nombre=?,correo=?,telefono=?,ciudad=? WHERE id=?");$s->bind_param("ssssi",$nombre,$correo,$telefono,$ciudad,$id);$ok=$s->execute();$s->close();echo json_encode(["ok"=>$ok,"mensaje"=>$ok?"Registro actualizado correctamente.":"No se pudo actualizar."]);exit;}
$s=$conn->prepare("INSERT INTO registros(nombre,correo,telefono,ciudad) VALUES(?,?,?,?)");$s->bind_param("ssss",$nombre,$correo,$telefono,$ciudad);$ok=$s->execute();$nuevo=$conn->insert_id;$s->close();
echo json_encode(["ok"=>$ok,"id"=>$nuevo,"mensaje"=>$ok?"Registro guardado correctamente.":"No se pudo guardar."]);
?>