<?php include '../layouts/header.php'; ?>
<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="card-modern">

        <h2 class="mb-4">
            Tambah Mahasiswa
        </h2>

        <form action="simpan.php"
        method="POST"
        enctype="multipart/form-data">

            <!-- NIM -->
            <div class="mb-3">

                <label>NIM</label>

                <input type="text"
                name="nim"
                class="form-control"
                required>

            </div>

            <!-- NAMA -->
            <div class="mb-3">

                <label>Nama</label>

                <input type="text"
                name="nama"
                class="form-control"
                required>

            </div>

            <!-- JURUSAN -->
            <div class="mb-3">

                <label>Jurusan</label>

                <input type="text"
                name="jurusan"
                class="form-control"
                required>

            </div>

            <!-- FOTO -->
            <div class="mb-3">

                <label>Foto</label>

                <input type="file"
                name="foto"
                class="form-control"
                accept=".jpg,.jpeg,.png"
                onchange="previewFoto(event)">

                <small class="text-muted">
                    Format: JPG, JPEG, PNG
                </small>

            </div>

            <!-- PREVIEW FOTO -->
            <div class="mb-4">

                <img id="preview"
                src=""
                width="120"
                height="120"
                style="
                display:none;
                object-fit:cover;
                border-radius:10px;
                border:2px solid #ccc;
                ">

            </div>

            <!-- BUTTON -->
            <button class="btn btn-primary">

                Simpan

            </button>

            <a href="index.php"
            class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

<script>

// preview foto
function previewFoto(event){

    var image = document.getElementById('preview');

    image.src = URL.createObjectURL(event.target.files[0]);

    image.style.display = 'block';

}

</script>

</body>
</html>