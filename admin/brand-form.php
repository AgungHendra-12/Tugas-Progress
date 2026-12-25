<?php 
    require_once 'header.php';
    require_once '../include/koneksi.php';
?>

<?php
    if(isset($_GET['id'])) {
        $sql= "SELECT * FROM brand WHERE id='".$_GET['id']."'";
        $query = mysqli_query($conn, $sql);
        $brand = mysqli_fetch_assoc($query);
    }
?>

<div class="container my-3">
    <div class="bg-white p-4 shadow rounded">
        <h3>Form Brand</h3>
        <form method="post" enctype="multipart/form-data">
            <?php
                if(isset($_GET['id'])) {
                    echo '<input type="hidden" name="id" value="'.$_GET['id'].'">';
                }
            ?>
            <div class="mb-3">
                <select name="id_kategori" class="form-select" name="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                        $sql_kat = 'SELECT * FROM kategori';
                        $query_kat = mysqli_query($conn, $sql_kat);
                        while($result_kat = mysqli_fetch_assoc($query_kat)) {
                            $selected = (isset($brand) && $brand['id_kategori'] == $result_kat['id']) ? 'selected' : '';
                            ?>
                                <option value="<?= $result_kat['id'] ?>" <?= isset($_GET['id']) ? $result_kat['id'] == $brand['id_kategori'] ? 'selected' : '' : '' ?>><?= $result_kat['kategori']?></option>
                            <?php
                        }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <input type="text" name="nama" placeholder="Nama Brand" class="form-control" value="<?= isset($_GET['id']) ? $brand['nama'] : ''; ?>" required>
            </div>
            <div class="mb-3">  
                <textarea class="form-control" name="keterangan" rows="3" placeholder="keterangan brand" required><?= isset($_GET['id']) ? $brand['keterangan'] : ''; ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar Brand</label>
                <?= isset($_GET['id']) ? '<div class="mb-3"> <img src="'.$brand['gambar'].'" width="500px"></div>' : ''; ?>
                <input type="file" name="gambar" class="form-control" required>
            </div>
            <a href="brand.php" class="btn btn-success">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>

<?php
    function uploadFile() {
                $tmp_dir = $_FILES['gambar']['tmp_name']; 
                $target_dir = '../img/'.$_FILES['gambar']['name'];
                move_uploaded_file($tmp_dir, $target_dir);
                return $target_dir;

    }
    if(sizeof($_POST) > 0) {
        if(isset($_POST['id'])) {
            $dir = uploadFile();
           $sql = "UPDATE brand SET nama='".$_POST['nama']."', keterangan='".$_POST['keterangan']."', gambar='".$dir."', id_kategori='".$_POST['id_kategori']."'  WHERE id='".$_POST['id']."'";
        } else {
                 $dir = uploadFile();
                $sql = "INSERT INTO brand VALUES ('', '".$_POST['nama']."', '".$_POST['keterangan']."', '".$dir."', '".$_POST['id_kategori']."')";
        }

        if($query = mysqli_query($conn, $sql)) {
            header('Location: brand.php');
            exit;
        } else {
            echo '<script>alert("Proses Gagal");</script>';
        }
    }
?>

<?php require_once 'footer.php'; ?>


<script type="text/javascript">
    $('.nav-link').removeClass('active');
    $('.menu-brand').addClass('active');
    
</script>