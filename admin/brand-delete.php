<?php
require_once '../include/koneksi.php';

$sql = "DELETE FROM brand WHERE id='" . $_GET['id'] . "'";
$query = mysqli_query($conn, $sql);

if ($query) {
    header('Location: brand.php');
    exit;
} else {
    echo "Gagal menghapus data!";
}
?>

<script type="text/javascript">
    $('.nav-link').removeClass('active');
    $('.menu-brand').addClass('active');
    
</script>