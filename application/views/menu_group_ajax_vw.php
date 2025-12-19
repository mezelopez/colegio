<div class="row">	
	<div class="col-md-5">	
		<div class="x_panel" style="height: 100%">
			<div class="x_title">
				<h2>Menús <small>disponibles</small></h2>
				<div class="clearfix"></div>				
			</div>
			<div class="x_content">
			<select id="menu" name="menu[]" class="form-control" multiple style="height:200px">
			<?php foreach ($menus as $m) {
					$esta_disponible = true;
					foreach ($menus_asignados as $ma) {
						if($ma->menu_id == $m->id )
							$esta_disponible = false;
					}
					if($esta_disponible)
						echo '<option value="'.$m->id.'">'.$m->nombre.'</option>';
				} 
			?>		
			</select>	
			</div>
		</div>
	</div>
	<div class="col-md-2">	
		<br><br><br><br>
		<button type="button" class="form-control" id="btn_asignar">
			Asignar <span class="glyphicon glyphicon-arrow-right"></span>
		</button>
		<br><br>
		<button type="button" class="form-control" id="btn_quitar">
			<span class="glyphicon glyphicon-arrow-left"></span> Quitar
		</button>
	</div>
	<div class="col-md-5">	
		<div class="x_panel" style="height: 100%">
			<div class="x_title">
				<h2>Menús <small>asignados</small></h2>
				<div class="clearfix"></div>				
			</div>
			<div class="x_content">
			<select id="menu_group" name="menu_group[]" class="form-control" multiple style="height:200px">
			<?php foreach ($menus_asignados as $masig) {
				echo '<option value="'.$masig->menu_id.'">'.$masig->nombre_grupo.'</option>';
			} 
			?>		
			</select>	
			</div>
		</div>
	</div>
</div>
<br>
<div class="row">
	<div class="col-md-6">
		<button type="button" name="btncancelar" id="btncancelar" class="btn btn-sm btn-dark form-control" accesskey="s">(alt + S) <b>Salir</b> </button>						
	</div>
	<div class="col-md-6">
		<button type="button" name="btn_guardar" id="btn_guardar" class="btn btn-sm btn-success form-control" accesskey="g">(alt + G) <b>Guardar</b> </button>									
	</div>			
</div>