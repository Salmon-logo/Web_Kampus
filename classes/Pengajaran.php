<?php

class Pengajaran{

    public $conn;

    public function __construct($db){

        $this->conn = $db;

    }


    // ================= TAMPIL DATA =================

    public function tampil(){

        return mysqli_query($this->conn,

        "SELECT

        pengajaran.*,
        dosen.nama,
        matkul.nama_matkul

        FROM pengajaran

        LEFT JOIN dosen
        ON pengajaran.dosen_id = dosen.id

        LEFT JOIN matkul
        ON pengajaran.matkul_id = matkul.id"

        );

    }


    // ================= TAMBAH DATA =================

    public function tambah(
        $dosen,
        $matkul,
        $hari,
        $jam
    ){

        return mysqli_query($this->conn,

        "INSERT INTO pengajaran
        (
            dosen_id,
            matkul_id,
            hari,
            jam
        )

        VALUES
        (
            '$dosen',
            '$matkul',
            '$hari',
            '$jam'
        )"

        );

    }


    // ================= EDIT DATA =================

    public function edit($id){

        $query = mysqli_query($this->conn,

        "SELECT * FROM pengajaran
        WHERE id='$id'"

        );

        return mysqli_fetch_assoc($query);

    }


    // ================= UPDATE DATA =================

    public function update(
        $id,
        $dosen,
        $matkul,
        $hari,
        $jam
    ){

        return mysqli_query($this->conn,

        "UPDATE pengajaran SET

        dosen_id='$dosen',
        matkul_id='$matkul',
        hari='$hari',
        jam='$jam'

        WHERE id='$id'"

        );

    }


    // ================= HAPUS DATA =================

    public function hapus($id){

        return mysqli_query($this->conn,

        "DELETE FROM pengajaran
        WHERE id='$id'"

        );

    }

}

?>