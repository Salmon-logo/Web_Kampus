<?php

class Pembayaran{

    public $conn;

    public function __construct($db){

        $this->conn = $db;

    }


    // ================= TAMPIL DATA =================

    public function tampil(){

        return mysqli_query($this->conn,

        "SELECT * FROM pembayaran"

        );

    }


    // ================= TAMBAH DATA =================

    public function tambah(
        $nama,
        $jumlah,
        $tanggal
    ){

        return mysqli_query($this->conn,

        "INSERT INTO pembayaran
        (
            nama,
            jumlah,
            tanggal
        )

        VALUES
        (
            '$nama',
            '$jumlah',
            '$tanggal'
        )"

        );

    }


    // ================= EDIT DATA =================

    public function edit($id){

        $query = mysqli_query($this->conn,

        "SELECT * FROM pembayaran
        WHERE id='$id'"

        );

        return mysqli_fetch_assoc($query);

    }


    // ================= UPDATE DATA =================

    public function update(
        $id,
        $nama,
        $jumlah,
        $tanggal
    ){

        return mysqli_query($this->conn,

        "UPDATE pembayaran SET

        nama='$nama',
        jumlah='$jumlah',
        tanggal='$tanggal'

        WHERE id='$id'"

        );

    }


    // ================= HAPUS DATA =================

    public function hapus($id){

        return mysqli_query($this->conn,

        "DELETE FROM pembayaran
        WHERE id='$id'"

        );

    }

}

?>