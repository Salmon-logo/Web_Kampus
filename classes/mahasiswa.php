<?php

class Mahasiswa{

    public $conn;

    // koneksi database
    public function __construct($db){

        $this->conn = $db;

    }


    // ================= TAMPIL DATA =================

    public function tampil(){

        return mysqli_query($this->conn,

        "SELECT * FROM mahasiswa"

        );

    }


    // ================= TAMBAH DATA =================

    public function tambah(
        $nim,
        $nama,
        $jurusan,
        $foto
    ){

        return mysqli_query($this->conn,

        "INSERT INTO mahasiswa
        (
            nim,
            nama,
            jurusan,
            foto
        )

        VALUES
        (
            '$nim',
            '$nama',
            '$jurusan',
            '$foto'
        )"

        );

    }


    // ================= EDIT DATA =================

    public function edit($id){

        $query = mysqli_query($this->conn,

        "SELECT * FROM mahasiswa
        WHERE id='$id'"

        );

        return mysqli_fetch_assoc($query);

    }


    // ================= UPDATE DATA =================

    public function update(
        $id,
        $nim,
        $nama,
        $jurusan,
        $foto
    ){

        return mysqli_query($this->conn,

        "UPDATE mahasiswa SET

        nim='$nim',
        nama='$nama',
        jurusan='$jurusan',
        foto='$foto'

        WHERE id='$id'"

        );

    }


    // ================= HAPUS DATA =================

    public function hapus($id){

        return mysqli_query($this->conn,

        "DELETE FROM mahasiswa
        WHERE id='$id'"

        );

    }


    // ================= SEARCH =================

    public function cari($search){

        return mysqli_query($this->conn,

        "SELECT * FROM mahasiswa

        WHERE nama LIKE '%$search%'

        OR nim LIKE '%$search%'

        OR jurusan LIKE '%$search%'"

        );

    }

}

?>