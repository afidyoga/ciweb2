<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
    public function index() {
        $this->load->library('template');
        $this->template->load('welcome_message', 'isi_1');
    }
    public function menu2() {
        $this->load->library('template');
        $this->template->load('welcome_message', 'isi_2');
    }
}
