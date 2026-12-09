<?php
session_start();
session_destroy();
echo "<script>
alert('Berhasil Logout');
window.location.href='login_laundry.php';</script> 
"
?>