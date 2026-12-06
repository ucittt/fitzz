<! //lat_select_modivy.php  !>
<table border="1">
<tr>
    <th>no</th><th>kode</th><th>kompetensi</th><th>nis</th><th>nama</th><th>tahun_angkatan</th><th>file_foto</th><th>modify</th>
</tr>
<?php

$host = "localhost";
$user = "root";
$pass = "";
$database = "ujian_23mupit";

$link = mysqli_connect($host, $user, $pass, $database);
$sql = "SELECT * FROM nama_kelas";
$databaca=mysqli_query($link,$sql);

while ($datarr=mysqli_fetch_array($databaca)){

            echo "<tr>
             <td> $datarr[0] </td>
             <td> $datarr[1] </td>
             <td> $datarr[2] </td>
             <td> $datarr[3] </td>
             <td> $datarr[4] </td>
             <td> $datarr[5] </td>
             <td> <img src='up/" . $datarr[6] ."' width='50' height='50'> </td>
             <td> <a href=delete.php?pilno=" . $datarr[0]. " > Delete </a> </td>
             <tr>" ;
        } 
?>
</table>