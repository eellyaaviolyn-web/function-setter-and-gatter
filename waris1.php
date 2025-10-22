<?php
    class Orang{
        protected $nama;
        function __construct($nama){
                $this->nama=$nama;
        }
        function UcapSalam(){
            echo "Halooo. Nama Saya adalah ".$this->nama."<br>";
        }
    }
?>