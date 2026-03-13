<?php
    include "Mahasiswa.php";

    $mahasiswaTI = new Mahasiswa();
    $mahasiswaSI = new Mahasiswa();
    $mahasiswaDKV = new Mahasiswa();

    $mahasiswaTI->setData('A11.2000.00001', 'Fulan', 'Teknik Informatika');
    $mahasiswaSI->setData('A12.2001.00002', 'Junior', 'Sistem Informatika');
    $mahasiswaDKV->setData('A13.2002.00003', 'Stanislaus', 'DKV');
    
    echo "<h3>Data Mahasiswa</h3>";

        //Buat Array (kesamping)
        //print_r($mahasiswaTI->getData());
        //print_r($mahasiswaSI->getData());
        //print_r($mahasiswaDKV->getData());

    $mahasiswaTI->tampilkanData();
    $mahasiswaSI->tampilkanData();
    $mahasiswaDKV->tampilkanData();
