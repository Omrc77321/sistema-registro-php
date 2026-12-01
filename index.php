<?php
require_once "conexion.php";
$q=$conn->query("SELECT id,nombre,correo,telefono,ciudad,fecha_registro FROM registros ORDER BY id DESC");
$registros=[]; while($q && $row=$q->fetch_assoc()) $registros[]=$row;
?>
<!DOCTYPE html><html lang="es"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>RegistroPro | Landing Page</title>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
<link rel="stylesheet" href="css/style.css"></head><body>
<nav><div class="nav-wrapper container"><a href="#inicio" class="brand-logo">RegistroPro</a><a href="#" data-target="mobile-menu" class="sidenav-trigger"><i class="material-icons">menu</i></a><ul class="right hide-on-med-and-down"><li><a href="#beneficios">Beneficios</a></li><li><a href="#registro">Registro</a></li><li><a href="#registros">Mis registros</a></li></ul></div></nav>
<ul class="sidenav" id="mobile-menu"><li><a href="#beneficios">Beneficios</a></li><li><a href="#registro">Registro</a></li><li><a href="#registros">Mis registros</a></li></ul>
<section id="inicio" class="hero"><div class="container"><div class="row valign-wrapper" style="margin-bottom:0"><div class="col s12 m7"><h1>Organiza tus registros de forma sencilla</h1><p>Captura, consulta, edita, elimina y envía tus registros por correo desde una interfaz moderna y responsive.</p><a href="#registro" class="btn-large waves-effect waves-light white indigo-text text-darken-2">Comenzar ahora</a></div><div class="col m5 hide-on-small-only center"><i class="material-icons hero-icon">app_registration</i></div></div></div></section>
<section id="beneficios" class="section"><div class="container"><h4 class="center section-title">Todo en un solo lugar</h4><p class="center grey-text text-darken-1">Los registros se almacenan en MariaDB y pueden administrarse desde esta interfaz.</p><div class="row"><div class="col s12 m4"><div class="card-panel center"><i class="material-icons feature-icon">storage</i><h5>MariaDB</h5><p>Los registros se guardan de forma persistente.</p></div></div><div class="col s12 m4"><div class="card-panel center"><i class="material-icons feature-icon">edit</i><h5>Edición sencilla</h5><p>Modifica cualquier registro sin recapturarlo.</p></div></div><div class="col s12 m4"><div class="card-panel center"><i class="material-icons feature-icon">email</i><h5>Envío por correo</h5><p>Envía la información de un registro por correo.</p></div></div></div></div></section>
<section id="registro" class="section white"><div class="container"><div class="row"><div class="col s12 l8 offset-l2"><div class="card"><div class="card-content"><span class="card-title center" id="form-title">Crear nuevo registro</span><form id="registro-form" novalidate><input type="hidden" id="registro-id" name="id"><div class="row">
<div class="input-field col s12 m6"><i class="material-icons prefix">person</i><input id="nombre" name="nombre" type="text" required maxlength="100"><label for="nombre">Nombre completo *</label></div>
<div class="input-field col s12 m6"><i class="material-icons prefix">email</i><input id="correo" name="correo" type="email" required maxlength="150"><label for="correo">Correo electrónico *</label></div>
<div class="input-field col s12 m6"><i class="material-icons prefix">phone</i><input id="telefono" name="telefono" type="tel" maxlength="30"><label for="telefono">Teléfono</label></div>
<div class="input-field col s12 m6"><i class="material-icons prefix">location_city</i><input id="ciudad" name="ciudad" type="text" maxlength="100"><label for="ciudad">Ciudad</label></div></div>
<div class="center"><button class="btn waves-effect waves-light" type="submit"><span id="submit-text">Guardar registro</span><i class="material-icons right">save</i></button><button class="btn-flat waves-effect" type="button" id="cancelar-edicion" style="display:none">Cancelar edición</button></div></form></div></div></div></div></div></section>
<section id="registros" class="section"><div class="container"><div class="row valign-wrapper"><div class="col s8"><h4 class="section-title">Registros almacenados</h4></div><div class="col s4 right-align"><button id="borrar-todos" class="btn red darken-1 waves-effect"><i class="material-icons left">delete_sweep</i><span class="hide-on-small-only">Borrar todos</span><span class="hide-on-med-and-up">Borrar</span></button></div></div>
<div class="card"><div class="card-content table-wrap"><table class="highlight responsive-table"><thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Ciudad</th><th>Fecha</th><th>Acciones</th></tr></thead><tbody id="tabla-registros">
<?php foreach($registros as $r): ?><tr><td><?=htmlspecialchars($r["nombre"])?></td><td><?=htmlspecialchars($r["correo"])?></td><td><?=htmlspecialchars($r["telefono"]?: "—")?></td><td><?=htmlspecialchars($r["ciudad"]?: "—")?></td><td><?=htmlspecialchars($r["fecha_registro"])?></td><td class="acciones">
<button class="btn-small indigo editar" data-id="<?=$r["id"]?>" data-nombre="<?=htmlspecialchars($r["nombre"],ENT_QUOTES)?>" data-correo="<?=htmlspecialchars($r["correo"],ENT_QUOTES)?>" data-telefono="<?=htmlspecialchars($r["telefono"]??"",ENT_QUOTES)?>" data-ciudad="<?=htmlspecialchars($r["ciudad"]??"",ENT_QUOTES)?>"><i class="material-icons">edit</i></button>
<button class="btn-small red eliminar" data-id="<?=$r["id"]?>"><i class="material-icons">delete</i></button>
<button class="btn-small green darken-1 enviar" data-id="<?=$r["id"]?>"><i class="material-icons">email</i></button>
</td></tr><?php endforeach; ?></tbody></table>
<?php if(!$registros): ?><div id="estado-vacio" class="empty-state"><i class="material-icons large">inbox</i><p>Aún no hay registros. Agrega el primero desde el formulario.</p></div><?php endif; ?>
</div></div></div></section>
<footer><div class="container center">© 2026 RegistroPro · Registros almacenados en MariaDB.</div></footer>
<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script><script src="js/app.js"></script></body></html>