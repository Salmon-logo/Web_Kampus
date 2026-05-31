<?php

class Matkul{

    public $conn;

    public function __construct($db){

        $this->conn = $db;

    }


    // ================= TAMPIL DATA =================

    public function tampil(){

        return mysqli_query($this->conn,

        "SELECT * FROM matkul"

        );

    }


    // ================= TAMBAH DATA =================

    public function tambah(
        $kode,
        $nama,
        $sks
    ){

        return mysqli_query($this->conn,

        "INSERT INTO matkul
        (
            kode_matkul,
            nama_matkul,
            sks
        )

        VALUES
        (
            '$kode',
            '$nama',
            '$sks'
        )"

        );

    }


    // ================= EDIT DATA =================

    public function edit($id){

        $query = mysqli_query($this->conn,

        "SELECT * FROM matkul
        WHERE id='$id'"

        );

        return mysqli_fetch_assoc($query);

    }


    // ================= UPDATE DATA =================

    public function update(
        $id,
        $kode,
        $nama,
        $sks
    ){

        return mysqli_query($this->conn,

        "UPDATE matkul SET

        kode_matkul='$kode',
        nama_matkul='$nama',
        sks='$sks'

        WHERE id='$id'"

        );

    }


    // ================= HAPUS DATA =================

    public function hapus($id){

        return mysqli_query($this->conn,

        "DELETE FROM matkul
        WHERE id='$id'"

        );

    }


    // ================= SEARCH =================

    public function cari($search){

        return mysqli_query($this->conn,

        "SELECT * FROM matkul

        WHERE

        kode_matkul LIKE '%$search%'

        OR nama_matkul LIKE '%$search%'"

        );

    }

}

?>