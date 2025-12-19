<style>
.btn-xs{
    padding: 0.3rem 0.5rem !important;
    font-size: 0.675rem !important;
    line-height: 1.5 !important;		
}
</style>
<legend>Registro de Cobranzas - Matrículas y Cuotas</legend>

<?php if($this->session->flashdata('ok_message')){ ?>
<div class="alert alert-success alert-dismissible" role="alert">
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  <b>¡Operación Exitosa!</b> <span style="font-size: 15px !important;"><?php echo $this->session->flashdata('ok_message'); ?></span>
</div>          
<?php } ?> 
<?php if($this->session->flashdata('error_message')){ ?>
<div class="alert alert-warning alert-dismissible" role="alert">
  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  <b>¡Atención!</b> <span style="font-size: 15px !important;"><?php echo $this->session->flashdata('error_message'); ?></span>
</div>          
<?php } ?> 

<div class="row">
	<div class="col-md-2">
		<select name="periodo" id="periodo" class="form-control select2">
			<?php
			for ($i=2026; $i <= date('Y') or $i == 2026 ; $i++) { 
				echo '<option value="'.$i.'">AÑO '.$i.'</option>';
			}
			?>
		</select>	
	</div>
	<div class="col-md-10">
		<select name="alumno_id" id="alumno_id" class="form-control select2">
			<option value="">Seleccione el alumno/a...</option>
			<?php 
			foreach ($alumnos as $a) {
				echo '<option value="'.$a->id.'">'.$a->apellido.', '.$a->nombre.'</option>';
			}
			?>	
		</select>	
	</div>	
</div>

<hr>

<div id="div_obligaciones">
	
</div>