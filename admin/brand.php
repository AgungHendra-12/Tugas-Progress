<?php require_once 'header.php'?>

<div class="container my-3">
    <div class="bg-white p-4 shadow rounded">
        <h3>Brand</h3>
        <?php
            require_once '../include/koneksi.php';
            $sql = 'SELECT a.*, b.kategori FROM brand a JOIN kategori b ON a.id_kategori=b.id' ; 
            $query = mysqli_query($conn, $sql);
        ?>
        <a href="brand-form.php" class="btn btn-primary mb-3">Tambah</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th class="text-center">Kategori</th>
                    <th class="text-center">Nama Brand</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-center">Gambar</th>
                    <th class="text-center">Option</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    while($result = mysqli_fetch_assoc($query)) {
                        echo '<tr>';
                            echo '<td class="text-center">'.$result['id'].'</td>';
                            echo '<td >'.$result['kategori'].'</td>';
                            echo '<td >'.$result['nama'].'</td>';
                            echo '<td >'.$result['keterangan'].'</td>';
                            echo '<td class="text-center"><img src="'.$result['gambar'].'" width="300px"></td>';
                            echo '<td class="text-center">
                                <a href="brand-form.php?id='.$result['id'].'" class="btn btn-warning btn-sm">Edit</a>
                                <a href="brand-delete.php?id='.$result['id'].'" class="btn btn-danger btn-sm" onclick="return confirm(\'Apakah Anda Yakin Ingin Menghapus Data Ini?\');">Delete</a>
                            </td>';
                        echo '</tr>';
                    }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'?>

<script type="text/javascript">
    $('.nav-link').removeClass('active');
    $('.menu-brand').addClass('active');
    
</script>

