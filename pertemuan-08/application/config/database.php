<<<<<<< HEAD
<?php 
 
$db = new mysqli( 
  'localhost', 
  'root', 
  '', 
  'db_dpwl_vina', 
  3306 
); 
 
if ($db->connect_errno) { 
  http_response_code(500); 
  exit('Koneksi basis data gagal.'); 
} 
 
=======
<?php
$db = new mysqli(
'localhost',
'root',
'',
'db_dpwl_vina',
3306
);
if ($db->connect_errno) {
http_response_code(500);
exit('Koneksi basis data gagal.');
}
>>>>>>> 8da7665dda44c454d7c7b7b868fe00c83c796207
$db->set_charset('utf8mb4');