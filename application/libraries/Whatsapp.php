<?php

class Whatsapp {

    private $whatsapp;

    public function __construct() {
        // initialise the reference to the codeigniter instance
        require_once APPPATH.'third_party/ultramsg.php';

        $this->whatsapp = new WhatsAppApi();    
    }

}

?>