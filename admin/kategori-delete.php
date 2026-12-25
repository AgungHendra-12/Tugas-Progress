<?php
require_once '../include/koneksi.php';

$sql = "DELETE FROM kategori WHERE id='" . $_GET['id'] . "'";
$query = mysqli_query($conn, $sql);

if ($query) {
    header('Location: kategori.php');
    exit;
} else {
    echo "Gagal menghapus data!";
}
?>

<script type="text/javascript">
    $('.nav-link').removeClass('active');
    $('.menu-kategori').addClass('active');
    
</script>