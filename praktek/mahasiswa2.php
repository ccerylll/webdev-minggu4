<?php

require_once 'mahasiswa.php';

class MhsBeasiswa extends mahasiswa {
    private $ipk, $jenisBeasiswa;

    public function __construct($id = null, $nama = null, $nim = null, 
        $prodi = null, $foto = null, $email = null, $ipk = null, $jenisBeasiswa = null) {
        parent::__construct($id, $nama, $nim, $prodi, $foto, $email);
        $this->ipk = $ipk;
        $this->jenisBeasiswa = $jenisBeasiswa;
    }

    public function setIpk($ipk) {
        $this->ipk = $ipk;
    }

    public function getIpk() {
        return $this->ipk;
    }

    public function setJenisBeasiswa($jenisBeasiswa) {
        $this->jenisBeasiswa = $jenisBeasiswa;
    }

    public function getJenisBeasiswa() {
        return $this->jenisBeasiswa;
    }
}