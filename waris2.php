<?php
    include("waris1.php");
    // Pewaris tanpa perubahan
    class OrangSunda extends Orang{
    }
    // Pewaris dengan meng-override function UcapSalam
    // Dan Penambahan Method
    class OrangInggris extends Orang{
        protected $asal="England"; //penambahan properti baru
        function UcapSalam(){
            echo "Heloo. My Name Is ".$this->nama."<br>";
        }
        function UcapNegara(){ // Penambahan Method Baru
            echo "I'm from ".$this->asal."<br>";
        }
    }

    $kabayan=new OrangSunda("Kabayan");
    $kabayan->UcapSalam();
    $wiliam=new OrangInggris("Prince Wiliam");
    $wiliam->UcapSalam();
    $wiliam->UcapNegara();
?>