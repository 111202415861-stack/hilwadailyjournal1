<?php
include 'koneksi.php'; 


//query untuk mengambil data article
$sql1 = "SELECT * FROM article ORDER BY tanggal DESC";
$sql2 = "SELECT id FROM gallery";
$hasil1 = $conn->query($sql1);
$hasil2 = $conn->query($sql2);

//menghitung jumlah baris data article
$jumlah_article = $hasil1->num_rows; 
$jumlah_gallery = $hasil2->num_rows;

?>
<div class="text-center">
    <div class="mt-4 text-muted">Selamat Datang,</div>
    <div class="fw-bold text-danger fs-3"><?= htmlspecialchars($userLogin['username'] ?? $_SESSION['username']) ?></div>

    <div class="my-3">
        <img src="<?= $fotoPath ?>" class="rounded-circle border shadow"
             style="width:180px;height:180px;object-fit:cover;">
    </div>
</div>

<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center pt-4">
    <div class="col">
        <div class="card border border-danger mb-3 shadow" style="max-width: 18rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="p-3">
                        <h5 class="card-title"><i class="bi bi-newspaper"></i> Article</h5> 
                    </div>
                    <div class="p-3">
                        <span class="badge rounded-pill text-bg-danger fs-2"><?php echo $jumlah_article; ?></span>
                    </div> 
                </div>
            </div>
        </div>
    </div> 
    <div class="col">
        <div class="card border border-danger mb-3 shadow" style="max-width: 18rem;">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="p-3">
                        <h5 class="card-title"><i class="bi bi-camera"></i> Gallery</h5> 
                    </div>
                    <div class="p-3">
                        <span class="badge rounded-pill text-bg-danger fs-2"><?php echo $jumlah_gallery; ?></span>
                    </div> 
                </div>
            </div>
        </div>
    </div> 
</div>