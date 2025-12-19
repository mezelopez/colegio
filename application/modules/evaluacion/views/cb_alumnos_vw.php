<select name="alumno_id" id="alumno_id" class="form-control select2" onchange="cargar_notas()">
<option value="">Seleccione el alumno/a...</option>
<?php 
foreach ($alumnos as $a) {
	echo '<option value="'.$a->id.'">'.$a->apellido.', '.$a->nombre.'</option>';
}
?>	
</select>