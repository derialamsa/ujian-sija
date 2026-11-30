<?php
echo "
<table border='1' width='100%' cellpadding='10' cellspacing='0'>
    <tr>
        <td colspan='2' align='center'><b>BANNER GAMBAR</b></td>
    </tr>
    <tr>
        <td colspan='2' align='center'>
            <a href='tambah_database.php'>Jika ingin menambah database klik disini</a>
        </td>
    </tr>
     <td colspan='2' align='center'>
            <a href='tampil_modi_database.php'>Jika ingin modify database klik disini</a>
        </td>
    </tr>
    <tr>
        <td width='180' valign='top' align='center'>";
        include "kel_kompetensi.php";
echo "  </td>
        <td valign='top'>";
        include "tampil_nama.php";
echo "  </td>
    </tr>
</table>";
?>