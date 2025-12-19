<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class permisos_lib
{
	
	public function __construct()
	{
		$this->load->model('codegen_model');
		$this->load->model('menus_md');
	}

/**
	 * __call
	 *
	 * Acts as a simple way to call model methods without loads of stupid alias'
	 *
	 **/
public function __call($method, $arguments)
{
	if (!method_exists( $this->ion_auth_model, $method) )
	{
		throw new Exception('Undefined method Ion_auth::' . $method . '() called');
	}

	return call_user_func_array( array($this->ion_auth_model, $method), $arguments);
}

	/**
	 * __get
	 *
	 * Enables the use of CI super-global without having to define an extra variable.
	 *
	 * I can't remember where I first saw this, so thank you if you are the original author. -Militis
	 *
	 * @access	public
	 * @param	$var
	 * @return	mixed
	 */
	public function __get($var)
	{
		return get_instance()->$var;
	}

	public function control()
	{
		$menu = $this->menus_md->getByLink($this->uri->segment(1));
		if(empty($menu))
			return false;
		$user = $this->session->userdata('user_id');
		return $permisos = $this->codegen_model->permisos_efectivos($menu->id,$user);
	}

	public function read()
	{
		$read = $this->control()->read;
		if(!$read or !isset($read)) redirect(site_url("auth/login"));
	}

	public function insert()
	{
		$insert = $this->control()->insert;
		if(!$insert or empty($insert)) redirect(site_url("auth/login"));
	}

	public function update()
	{
		$update = $this->control()->update;
		if(!$update or empty($update)) redirect(site_url("auth/login"));
	}

	public function delete()
	{
		$delete = $this->control()->delete;
		if(!$delete or empty($delete)) redirect(site_url("auth/login"));
	}

	public function allowEdit($isAdmin,$tabla,$rowID){
		/*Seguir aquì*/
	}
}