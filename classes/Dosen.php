<?php

class Dosen{

    public $conn;

    // koneksi database
    public function __construct($db){

        $this->conn = $db;

    }


    // ================= TAMPIL DATA =================

    public function tampil(){

        return mysqli_query($this->conn,

        "SELECT

        dosen.*,
        matkul.nama_matkul

        FROM dosen

        LEFT JOIN matkul
        ON dosen.id_matkul = matkul.id"

        );

    }


    // ================= TAMBAH DATA =================

    public function tambah(
        $nidn,
        $nama,
        $matkul
    ){

        return mysqli_query($this->conn,

        "INSERT INTO dosen
        (
            nidn,
            nama,
            id_matkul
        )

        VALUES
        (
            '$nidn',
            '$nama',
            '$matkul'
        )"

        );

    }


    // ================= EDIT DATA =================

    public function edit($id){

        $query = mysqli_query($this->conn,

        "SELECT * FROM dosen
        WHERE id='$id'"

        );

        return mysqli_fetch_assoc($query);

    }


    // ================= UPDATE DATA =================

    public function update(
        $id,
        $nidn,
        $nama,
        $matkul
    ){

        return mysqli_query($this->conn,

        "UPDATE dosen SET

        nidn='$nidn',
        nama='$nama',
        id_matkul='$matkul'

        WHERE id='$id'"

        );

    }


    // ================= HAPUS DATA =================

    public function hapus($id){

        return mysqli_query($this->conn,

        "DELETE FROM dosen
        WHERE id='$id'"

        );

    }


    // ================= SEARCH =================

    public function cari($search){

        return mysqli_query($this->conn,

        "SELECT

        dosen.*,
        matkul.nama_matkul

        FROM dosen

        LEFT JOIN matkul
        ON dosen.id_matkul = matkul.id

        WHERE

        dosen.nama LIKE '%$search%'

        OR dosen.nidn LIKE '%$search%'

        OR matkul.nama_matkul LIKE '%$search%'"

        );

    }

}

?>