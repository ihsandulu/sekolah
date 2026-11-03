<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class abseng extends CI_Controller {


	public function index()
	{
		$this->load->model('abseng_m');
		$data=$this->abseng_m->data();
		$this->parser->parse('abseng_v',$data);
		
	}
}
