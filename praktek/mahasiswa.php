<?php

class Mahasiswa {
    protected $id, $nama, $nim, $jurusan, $foto, $email;

    public function __construct($id = null, $nama = null, $nim = null, 
        $jurusan = null, $foto = null, $email = null) {
        $this->id = $id;
        $this->nama = $nama;
        $this->nim = $nim;
        $this->jurusan = $jurusan;
        $this->foto = $foto;
        $this->email = $email;
    }

    public function setId($id) { $this->id = $id; }
    public function getId() { return $this->id; }

    public function setNama($nama) {
        if (!is_string($nama)) {
            throw new Exception("Nama harus berupa string.");
        }
        $this->nama = $nama;
    }
    public function getNama() { return $this->nama; }

    public function setNim($nim) { $this->nim = $nim; }
    public function getNim() { return $this->nim; }

    public function setJurusan($jurusan) { $this->jurusan = $jurusan; } 
    public function getJurusan() { return $this->jurusan; }

    public function setEmail($email) {
        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Format email tidak valid.");
        }
        $this->email = $email;
    }
    public function getEmail() { return $this->email; }

    public function setFoto($foto) { $this->foto = $foto; }
    public function getFoto() { return $this->foto; }

    public function tampilkanData() {
        echo "NO: " . $this->id . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "NIM: " . $this->nim . "<br>";
        echo "Jurusan: " . $this->jurusan . "<br>";
        echo "Email: " . $this->email . "<br>";
        echo "Foto: " . $this->foto . "<br>";
    }
}
?>
