<style>
.btn-xs{
    padding: 0.3rem 0.5rem !important;
    font-size: 0.675rem !important;
    line-height: 1.5 !important;		
}
</style>

<hr>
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
	</div>	
	<div class="col-md-8">	
		<legend>Carga de Resultados Evaluativos</legend>
		<hr>
	</div>
	<div class="col-md-2">
	</div>	
</div>

<form action="<?php echo base_url()?>evaluacion/guardar_nota" method="post" class="noWait" id="form_nota">

	<br>
	<div class="row">	
		
		<div class="col-md-2">
		</div>	
		<div class="col-md-8">
			<div class="form-group">		
				<select name="asignatura_id" id="asignatura_id" class="form-control select2">
				<option value="">Seleccione la materia...</option>
				<?php 
				foreach ($asignaturas as $a) {
					echo '<option value="'.$a->id.'">'.$a->curso.'° - '.$a->nombre.'</option>';
				}
				?>					
				</select>
			</div>
		</div>
		<div class="col-md-2">
		</div>		
	</div>	
	<div class="row">		
		<div class="col-md-2">
		</div>	
		<div class="col-md-8">
			<div class="form-group">
				
				<div id="div_alumnos" class="col-md_12">
					<select name="alumno_id" id="alumno_id" class="form-control select2">
					<option value="">Seleccione el alumno/a...</option>

					</select>
				</div>	
				
			</div>
		</div>
		<div class="col-md-2">
		</div>		
	</div>

	<div class="container">		
		<div class="col-md-2">
		</div>	
		<div class="col-md-8">			
			<div id="div_notas">
			</div>				
		</div>	
		<div class="col-md-2">
		</div>	
	</div>	
</form>
