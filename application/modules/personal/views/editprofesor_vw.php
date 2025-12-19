<legend>Editar Profesor</legend>
<hr>
<form action="<?php echo base_url()?>personal/actualizar_profesor" method="post" class="noWait" id="form_actualizar_profesor">
<input type="hidden" name="profesor_id" id="profesor_id" value="<?php echo $profesor->id ?>" />

<div class="x_panel" style="height: 100%">
	
	<div class="row">
		<label class="control-label col-sm-2" for="nombre">Nombre</label>
		<div class="col-sm-5">
			<input type="text" required name="nombre" placeholder="" id="nombre" class="input-sm form-control" autofocus value="<?php echo $profesor->nombre ?>"/>
		</div>		
		<label class="control-label col-sm-1" for="apellido">Apellido</label>
		<div class="col-sm-4">
			<input type="text" required name="apellido" placeholder="" id="apellido" class="input-sm form-control" autofocus placeholder="Ingrese el apellido" value="<?php echo $profesor->apellido ?>"/>
		</div>		
	</div>
	<br>			
	<div class="row">
		<label class="control-label col-sm-2" for="dni">DNI</label>
		<div class="col-sm-5">
			<input type="text" required name="dni" placeholder="" id="dni" class="input-sm form-control" autofocus value="<?php echo $profesor->dni ?>"/>
		</div>
		<label class="control-label col-sm-1" for="fechanac">Fecha de Nacimiento</label>
		<div class="col-sm-4">
			<input required type="date" name="fechanac" id="fechanac" class="input-sm form-control" value="<?php echo $profesor->fechanac ?>"/>
		</div>											
	</div>	
	<br>

	<div class="row">
		<label class="control-label col-sm-2" for="email">E-mail</label>
		<div class="col-sm-5">
			<input required type="email" name="email" placeholder="" id="email" class="input-sm form-control" value="<?php echo $profesor->email ?>"/>
		</div>
		<label class="control-label col-sm-1" for="telefono">Teléfono</label>
		<div class="col-sm-4">
			<input required type="text" name="telefono" placeholder="" id="telefono" class="input-sm form-control" value="<?php echo $profesor->telefono ?>" />
		</div>														
	</div>			

	<br>			
	<div class="row">
		<label class="control-label col-sm-2" for="titulo">Título Profesional</label>
		<div class="col-sm-5">
			<input required type="text" name="titulo" id="titulo" class="input-sm form-control" value="<?php echo $profesor->titulo ?>"/>
		</div>
		<label class="control-label col-sm-1" for="genero">Género</label>
	
		<div class="col-sm-4">
			<select required id="genero" name="genero" class="form-control">
				<option value="">Seleccione...</option>
				<?php 
				if($profesor->genero == 'MASCULINO'){
					echo '<option selected value="MASCULINO">MASCULINO</option>';
					echo '<option value="FEMENINO">FEMENINO</option>';
					echo '<option value="OTRO">OTRO</option>';
				}
				elseif($profesor->genero == 'FEMENINO'){
					echo '<option value="MASCULINO">MASCULINO</option>';
					echo '<option selected value="FEMENINO">FEMENINO</option>';
					echo '<option value="OTRO">OTRO</option>';
				}
				elseif($profesor->genero == 'OTRO'){
					echo '<option value="MASCULINO">MASCULINO</option>';
					echo '<option value="FEMENINO">FEMENINO</option>';
					echo '<option selected value="OTRO">OTRO</option>';
				}
				else{
					echo '<option value="MASCULINO">MASCULINO</option>';
					echo '<option value="FEMENINO">FEMENINO</option>';
					echo '<option value="OTRO">OTRO</option>';					
				}								
				?>

			</select>
		</div>				
	</div>					
	<br>
	<div class="row">
		<label class="control-label col-sm-2" for="domicilio">Dirección</label>
		<div class="col-sm-10">
			<input required type="text" name="domicilio" placeholder="" id="domicilio" class="input-sm form-control" value="<?php echo $profesor->domicilio ?>"/>
		</div>
	</div>	
	
</div>
	
<br>
<legend></legend>
<div class="row">
		<div class="col-md-6">
			<button type="button" name="btncancelar" id="btncancelar" class="btn btn-sm btn-dark form-control" accesskey="s"><b>Cancelar</b> </button>						
		</div>
		<div class="col-md-6">
			<button type="button" name="btn_actualizar" id="btn_actualizar" class="btn btn-sm btn-success form-control" accesskey="g"><b>Guardar</b> </button>									
		</div>			
</div>
</form>	
