<?php 
foreach ($menus as $m) {
	echo '<label class="control-label">'.$m->nombre.'</label>';
	foreach ($menus_options as $mo) {
		if($mo->menu_id == $m->id){
      if(isset($permisos_user)){
        $tiene_permiso = false;  
        foreach ($permisos_user as $permiso) {
          if($permiso->menu_option_id == $mo->id)
            $tiene_permiso = true;  
        }
        if($tiene_permiso){
          echo '<div class="form-check" style="padding-left:50px"><input checked type="checkbox" id="menu_option_'.$mo->id.'" name="menu_option_'.$mo->id.'" class="form-check-input"><label class="form-check-label text-info" for="menu_option_'.$mo->id.'">'.$mo->nombre.'</label></div>';
        }
        else{
          echo '<div class="form-check" style="padding-left:50px"><input type="checkbox" id="menu_option_'.$mo->id.'" name="menu_option_'.$mo->id.'" class="form-check-input"><label class="form-check-label text-info" for="menu_option_'.$mo->id.'">'.$mo->nombre.'</label></div>';          
        }
      }
      else{
  			echo '<div class="form-check" style="padding-left:50px"><input type="checkbox" id="menu_option_'.$mo->id.'" name="menu_option_'.$mo->id.'" class="form-check-input"><label class="form-check-label text-info" for="menu_option_'.$mo->id.'">'.$mo->nombre.'</label></div>';
      }
		}
	}
} 
?>
