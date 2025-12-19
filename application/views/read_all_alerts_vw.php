<legend>Bandeja de Mensajes Recibidos</legend>
<hr>

<?php foreach ($alerts as $alert) { ?>	
<div class="x_panel">
	<div class="panel panel-success">
	  <div class="panel-heading">
	    <h2 class="panel-title"><span class="glyphicon glyphicon-envelope"> 
	    	</span> <?php echo $alert->EMISOR ?> </span> 
	    	<span class="pull-right" style="font-size:12px !important;"><b><?php echo '# '.$alert->ID ?></b></span> 
	    </h2>	    
	  </div>
	  <div class="panel-body" style="font-size:15px !important;">
	    <?php echo $alert->ALERTA ?>
	  </div>
	  <div class="panel-footer">
		<span class="pull-right" ><b>Enviado: <?php echo $alert->FECHA ?></b></span>	  	
	  </div>
	</div>
</div>	
<?php } ?>		
