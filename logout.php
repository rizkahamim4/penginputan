<?php
session_start();
session_destroy();
unset($_SESSION['skd_opt']);
unset($_SESSION['snm_opt']);

echo '<META HTTP-EQUIV="Refresh" Content="0;URL=index.php">';
exit();
?>