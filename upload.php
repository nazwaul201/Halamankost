<?php

if(isset($_FILES['bukti'])){

    $file = $_FILES['bukti'];
    $namaFile = $file['name'];
    $tmpName = $file['tmp_name'];
    $size = $file['size'];

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png'];

    if(in_array($ext, $allowed)){

        if($size < 2000000){

            $namaBaru = uniqid() . '.' . $ext;
            $tujuan = 'uploads/' . $namaBaru;

            move_uploaded_file($tmpName, $tujuan);

            // redirect balik + ubah status
            header("Location: index.php?status=Sudah Bayar");
            exit;

        } else {
            echo "File terlalu besar!";
        }

    } else {
        echo "Format harus JPG/PNG!";
    }

}
?>