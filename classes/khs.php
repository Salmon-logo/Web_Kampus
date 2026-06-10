<?php

class Khs{

    private $conn;

    public function __construct($db){

        $this->conn = $db;

    }

    // ==================
    // TAMPIL DATA KHS
    // ==================

    public function tampil(){

        return mysqli_query($this->conn, "

        SELECT

        mahasiswa.nim,
        mahasiswa.nama,
        mahasiswa.jurusan,

        matkul.kode_matkul,
        matkul.nama_matkul,
        matkul.sks,

        krs.nilai,

        CASE

            WHEN krs.nilai='A' THEN 4
            WHEN krs.nilai='B+' THEN 3.5
            WHEN krs.nilai='B' THEN 3
            WHEN krs.nilai='C+' THEN 2.5
            WHEN krs.nilai='C' THEN 2
            WHEN krs.nilai='D' THEN 1
            ELSE 0

        END AS bobot

        FROM krs

        JOIN mahasiswa
        ON krs.mahasiswa_id = mahasiswa.id

        JOIN matkul
        ON krs.matkul_id = matkul.id

        ORDER BY mahasiswa.nama ASC

        ");

    }

    // ==================
    // CARI DATA KHS
    // ==================

    public function cari($search){

        return mysqli_query($this->conn, "

        SELECT

        mahasiswa.nim,
        mahasiswa.nama,
        mahasiswa.jurusan,

        matkul.kode_matkul,
        matkul.nama_matkul,
        matkul.sks,

        krs.nilai,

        CASE

            WHEN krs.nilai='A' THEN 4
            WHEN krs.nilai='B+' THEN 3.5
            WHEN krs.nilai='B' THEN 3
            WHEN krs.nilai='C+' THEN 2.5
            WHEN krs.nilai='C' THEN 2
            WHEN krs.nilai='D' THEN 1
            ELSE 0

        END AS bobot

        FROM krs

        JOIN mahasiswa
        ON krs.mahasiswa_id = mahasiswa.id

        JOIN matkul
        ON krs.matkul_id = matkul.id

        WHERE

        mahasiswa.nama LIKE '%$search%'

        OR mahasiswa.nim LIKE '%$search%'

        OR matkul.nama_matkul LIKE '%$search%'

        ORDER BY mahasiswa.nama ASC

        ");

    }

    // ==================
    // TOTAL SKS
    // ==================

    public function totalSks($mahasiswa_id){

        $query = mysqli_query($this->conn, "

        SELECT
        SUM(matkul.sks) AS total_sks

        FROM krs

        JOIN matkul
        ON krs.matkul_id = matkul.id

        WHERE krs.mahasiswa_id='$mahasiswa_id'

        ");

        return mysqli_fetch_assoc($query);

    }

    // ==================
    // HITUNG IPS
    // ==================

    public function hitungIps($mahasiswa_id){

        $query = mysqli_query($this->conn, "

        SELECT

        SUM(

            matkul.sks *

            CASE

                WHEN krs.nilai='A' THEN 4
                WHEN krs.nilai='B+' THEN 3.5
                WHEN krs.nilai='B' THEN 3
                WHEN krs.nilai='C+' THEN 2.5
                WHEN krs.nilai='C' THEN 2
                WHEN krs.nilai='D' THEN 1
                ELSE 0

            END

        ) AS total_mutu,

        SUM(matkul.sks) AS total_sks

        FROM krs

        JOIN matkul
        ON krs.matkul_id = matkul.id

        WHERE krs.mahasiswa_id='$mahasiswa_id'

        ");

        $data = mysqli_fetch_assoc($query);

        if($data['total_sks'] > 0){

            return round(
                $data['total_mutu'] /
                $data['total_sks'],
                2
            );

        }

        return 0;

    }

}

?>