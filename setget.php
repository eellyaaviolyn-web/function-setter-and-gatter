<?php
    class Nilai{
        private $tugas=0,$uts=0, $uas=0;
        function settugas($nilai){
            if(($nilai<=100) && ($nilai>=0))
                $this->tugas=$nilai;
        }
        function setuts($nilai){
            if(($nilai<=100) && ($nilai>=0))
            $this->$uts=$nilai;
        }
         function setuas($nilai){
            if(($nilai<=100) && ($nilai>=0))
            $this->$uts=$nilai;
        }
        function gettugas(){
            return $this->tugas;
        }
        function getuts(){
            return $this->uts;
        }
        function getuas(){
            return $this->uas;
        }
        function getNA(){
            $nilaiakhir=0.2*$this->tugas+
                                    0.3*$this->uts+
                                    0.3*$this->uas+
            return $nilaiakhir;
        }
        function tampil(){
                echo "Nilai Tugas : ".$this->tugas.
                    " Nilai UTS : ".$this->uts.
                    " Nilai UAS : ".$this->uas.
                    " Nilai Akhir : ".$this->getNA()."<br>";
        }
    }
        // End of class Nilai

        // Contoh Penggunaan class Nilai

        $nilai=new Nilai();
        $nilai->settugas(80); //Nilai Berubah
        echo "Nilai Tugas : ".$nilai->$gettugas()."<br>";
        $nilai->setuts(60); //nilai berubah
        $nilai->setuts(90); //nilai berubah
        $nilai->tampil();
        $nilai->setuts(110); //Nilai uas tidak berubah, nilai baru tidak valid
        $nilai->tampil();
        echo "Nilai akhir adalah : ".$nilai->getNA();
?>