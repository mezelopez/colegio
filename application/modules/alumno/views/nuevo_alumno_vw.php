<legend>Nuevo Alumno</legend>
<hr>
<form action="<?php echo base_url()?>alumno/guardar_alumno" method="post" class="noWait" id="form_guardar_alumno">


	<div class="x_panel" style="height: 100%">
		
		<div class="row">
			<label class="control-label col-sm-2" for="nombre">Nombre</label>
			<div class="col-sm-5">
				<input type="text" required name="nombre" placeholder="" id="nombre" class="input-sm form-control" autofocus />
			</div>		
			<label class="control-label col-sm-1" for="apellido">Apellido</label>
			<div class="col-sm-4">
				<input type="text" required name="apellido" placeholder="" id="apellido" class="input-sm form-control" autofocus placeholder="Ingrese el apellido"/>
			</div>		
		</div>		
		<br>			
		<div class="row">
			<label class="control-label col-sm-2" for="dni">DNI</label>
			<div class="col-sm-5">
				<input type="text" required name="dni" placeholder="" id="dni" class="input-sm form-control" autofocus/>
			</div>
			<label class="control-label col-sm-1" for="fechanac">Fecha de Nacimiento</label>
			<div class="col-sm-4">
				<input required type="date" name="fechanac" id="fechanac" class="input-sm form-control" />
			</div>											
		</div>	
		<br>
		<div class="row">
			<label class="control-label col-sm-2" for="curso">Curso/Año</label>
			<div class="col-sm-5">
				<select required id="curso" name="curso" class="form-control">
					<option value="">Seleccione el curso...</option>
					<option value="1">1° AÑO</option>
					<option value="2">2° AÑO</option>
					<option value="3">3° AÑO</option>
					<option value="4">4° AÑO</option>
					<option value="5">5° AÑO</option>
					<option value="6">6° AÑO</option>
				</select>
			</div>
			<label class="control-label col-sm-1" for="fechaing">Fecha de Ingreso</label>
			<div class="col-sm-4">
				<input required type="date" name="fechaing" id="fechaing" class="input-sm form-control" />
			</div>											
		</div>			
		<br>
		<div class="row">
			<label class="control-label col-sm-2" for="email">E-mail</label>
			<div class="col-sm-5">
				<input required type="email" name="email" placeholder="" id="email" class="input-sm form-control" />
			</div>
			<label class="control-label col-sm-1" for="telefono">Teléfono</label>
			<div class="col-sm-4">
				<input required type="text" name="telefono" placeholder="" id="telefono" class="input-sm form-control" />
			</div>														
		</div>			

		<br>			
		<div class="row">
			<label class="control-label col-sm-2" for="grupo_sanguineo">Grupo Sanguíneo</label>
			<div class="col-sm-5">
				<input type="text" name="grupo_sanguineo" id="grupo_sanguineo" class="input-sm form-control" />
			</div>			
			<label class="control-label col-sm-1" for="genero">Género</label>
		
			<div class="col-sm-4">
				<select required id="genero" name="genero" class="form-control">
					<option value="">Seleccione...</option>
					<option value="MASCULINO">MASCULINO</option>
					<option value="FEMENINO">FEMENINO</option>
					<option value="OTRO">OTRO</option>
				</select>
			</div>				
		</div>					
		<br>
		<div class="row">
			<label class="control-label col-sm-2" for="domicilio">Dirección</label>
			<div class="col-sm-10">
				<input required type="text" name="domicilio" placeholder="" id="domicilio" class="input-sm form-control" />
			</div>
		</div>	
		<br>
		<div class="row">
			<label class="control-label col-sm-2" for="observaciones_salud">Observaciones de Salud</label>
			<div class="col-sm-10">
				<textarea id="observaciones_salud" name="observaciones_salud" class="form-control">
					
				</textarea>
			</div>
		</div>		
	</div>

	<div class="x_panel" style="height: 100%">
		<legend>Datos del Tutor Pincipal</legend>	
		<div class="row">
			<label class="control-label col-sm-2" for="t1_apeynom">Apellido y Nombre</label>
			<div class="col-sm-5">
				<input type="text" required name="t1_apeynom" placeholder="" id="t1_apeynom" class="input-sm form-control" autofocus />
			</div>		
			<label class="control-label col-sm-1" for="t1_parentesco">Parentesco</label>
			<div class="col-sm-4">
				<input type="text" required name="t1_parentesco" placeholder="" id="t1_parentesco" class="input-sm form-control" autofocus placeholder="Ingrese el apellido"/>
			</div>		
		</div>		
		<br>
		<div class="row">
			<label class="control-label col-sm-2" for="t1_email">E-mail</label>
			<div class="col-sm-5">
				<input required type="email" name="t1_email" placeholder="" id="t1_email" class="input-sm form-control" />
			</div>
			<label class="control-label col-sm-1" for="t1_telefono">Teléfono</label>
			<div class="col-sm-4">
				<input required type="text" name="t1_telefono" placeholder="" id="t1_telefono" class="input-sm form-control" />
			</div>														
		</div>
		<br>
		<div class="row">
			<label class="control-label col-sm-2" for="t1_domicilio">Dirección</label>
			<div class="col-sm-10">
				<input required type="text" name="t1_domicilio" placeholder="" id="t1_domicilio" class="input-sm form-control" />
			</div>
		</div>		
	</div>		

	<div class="x_panel" style="height: 100%">
		<legend>Datos del Tutor Alternativo</legend>	
		<div class="row">
			<label class="control-label col-sm-2" for="t2_apeynom">Apellido y Nombre</label>
			<div class="col-sm-5">
				<input type="text" required name="t2_apeynom" placeholder="" id="t2_apeynom" class="input-sm form-control" autofocus />
			</div>		
			<label class="control-label col-sm-1" for="t2_parentesco">Parentesco</label>
			<div class="col-sm-4">
				<input type="text" required name="t2_parentesco" placeholder="" id="t2_parentesco" class="input-sm form-control" autofocus placeholder="Ingrese el apellido"/>
			</div>		
		</div>		
		<br>
		<div class="row">
			<label class="control-label col-sm-2" for="t2_email">E-mail</label>
			<div class="col-sm-5">
				<input required type="email" name="t2_email" placeholder="" id="t2_email" class="input-sm form-control" />
			</div>
			<label class="control-label col-sm-1" for="t2_telefono">Teléfono</label>
			<div class="col-sm-4">
				<input required type="text" name="t2_telefono" placeholder="" id="t2_telefono" class="input-sm form-control" />
			</div>														
		</div>
		<br>
		<div class="row">
			<label class="control-label col-sm-2" for="t2_domicilio">Dirección</label>
			<div class="col-sm-10">
				<input required type="text" name="t2_domicilio" placeholder="" id="t2_domicilio" class="input-sm form-control" />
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
			<button type="button" name="btn_grabar" id="btn_grabar" class="btn btn-sm btn-success form-control" accesskey="g"><b>Guardar</b> </button>									
		</div>			
</div>
</form>	
