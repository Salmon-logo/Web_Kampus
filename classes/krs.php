<?php

class Krs{

    public $conn;

    public function __construct($db){

        $this->conn = $db;

    }

    // ================= TAMPIL DATA =================

    public function tampil(){

        return mysqli_query($this->conn,

        "SELECT

        krs.id,
        krs.nilai,

        mahasiswa.nim,
        mahasiswa.nama,

        matkul.nama_matkul,
        matkul.sks,

        dosen.nama AS nama_dosen

        FROM krs

        LEFT JOIN mahasiswa
        ON krs.mahasiswa_id = mahasiswa.id

        LEFT JOIN matkul
        ON krs.matkul_id = matkul.id

        LEFT JOIN dosen
        ON dosen.id_matkul = matkul.id

        ORDER BY krs.id DESC"

        );

    }

    // ================= TAMBAH DATA =================

    public function tambah(
        $mahasiswa,
        $matkul,
        $nilai
    ){

        return mysqli_query($this->conn,

        "INSERT INTO krs
        (
            mahasiswa_id,
            matkul_id,
            nilai
        )

        VALUES
        (
            '$mahasiswa',
            '$matkul',
            '$nilai'
        )"

        );

    }

    // ================= EDIT DATA =================

    public function edit($id){

        $query = mysqli_query($this->conn,

        "SELECT

        krs.*,
        mahasiswa.nama,
        mahasiswa.nim,
        matkul.nama_matkul

        FROM krs

        LEFT JOIN mahasiswa
        ON krs.mahasiswa_id = mahasiswa.id

        LEFT JOIN matkul
        ON krs.matkul_id = matkul.id

        WHERE krs.id='$id'"

        );

        return mysqli_fetch_assoc($query);

    }

    // ================= UPDATE NILAI =================

    public function update(
        $id,
        $nilai
    ){

        return mysqli_query($this->conn,

        "UPDATE krs SET

        nilai='$nilai'

        WHERE id='$id'"

        );

    }

    // ================= SEARCH =================

    public function cari($search){

        return mysqli_query($this->conn,

        "SELECT

        krs.id,
        krs.nilai,

        mahasiswa.nim,
        mahasiswa.nama,

        matkul.nama_matkul,
        matkul.sks,

        dosen.nama AS nama_dosen

        FROM krs

        LEFT JOIN mahasiswa
        ON krs.mahasiswa_id = mahasiswa.id

        LEFT JOIN matkul
        ON krs.matkul_id = matkul.id

        LEFT JOIN dosen
        ON dosen.id_matkul = matkul.id

        WHERE

        mahasiswa.nama LIKE '%$search%'

        OR mahasiswa.nim LIKE '%$search%'

        OR matkul.nama_matkul LIKE '%$search%'

        OR dosen.nama LIKE '%$search%'"

        );

    }

}
?>