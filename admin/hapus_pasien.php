
<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM booking
WHERE id='$id'
");

header("Location: pasien.php");
exit;
?>
```
