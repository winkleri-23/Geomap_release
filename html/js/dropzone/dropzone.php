<?php

include "../../autoload.php";

function substr_startswith($haystack, $needle) {
    return substr($haystack, 0, strlen($needle)) === $needle;
}


//$Auth = new Auth;
//if(intval($Auth->idUzivatel) > 0) {
if (!empty($_FILES)) {
    $data = array();
    foreach ($_POST as $k => $v)
        $data[$k] = Sql::get()->escape_string($v);
    foreach ($_GET as $k => $v)
        $data[$k] = Sql::get()->escape_string($v);
    $folder = '';
    if (Nastaveni::DEBUG) {
        Func::Log("folder:" . $data['folder']);
    }
    $a = '';
    if (isset($data['folder'])) {
        if (substr_startswith($data['folder'], '/upload/soubor/original')) {
            $folder = '/upload/soubor/original';
            $a = substr($data['folder'], strlen($folder), 1000);
            if (Nastaveni::DEBUG) {
                Func::Log("a:" . $a);
            }
        } else if (substr_startswith($data['folder'], '/upload/obrazek/original')) {
            $folder = '/upload/obrazek/original';
            $a = substr($data['folder'], strlen($folder), 1000);
            if (Nastaveni::DEBUG) {
                Func::Log("a:" . $a);
            }
        } else {
            $folder = '/upload/soubor/original';
        }
    }
    if (Nastaveni::DEBUG) {
        Func::Log("final folder:" . $folder);
        Func::Log("final a:" . $a);
    }

    if ($a != '') {
        //check
        $q = "SELECT 
                count(SUZ.id_uzivatel) 
             FROM 
                sys_tab__uzivatel SUZ 
             WHERE SUZ.auth_upload = '" . $a . "' AND SUZ.datum_ukonceni_prihlaseni_uzivatel > NOW()";
        $check = Sql::get()->hodnota($q);
        if (Nastaveni::DEBUG) {
            Func::Log("query:" . $q . ", result:" . $check);
        }
        if (intval($check) == 1) {
            //folder: typ_soubor == 'obrazek' ? '/upload/obrazek/original' : '/upload/soubor/original',
            $tempFile = $_FILES['file']['tmp_name'];
            $targetPath = str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'] . $folder . '/');
            $targetFile = $targetPath . strtolower($_FILES['file']['name']);

            // $fileTypes  = str_replace('*.','',$_REQUEST['fileext']);
            // $fileTypes  = str_replace(';','|',$fileTypes);
            // $typesArray = split('\|',$fileTypes);
            $fileParts = pathinfo($_FILES['file']['name']);

            //Func::Log("fileParts-filename:".$fileParts["filename"]);
            //Func::Log("fileParts-extension:".$fileParts["extension"]);
            //Func::Log("targetPath.fileParts-basename:".$targetPath.$fileParts["basename"]);
            //if(file_exists($targetPath.$fileParts["basename"])) {
            if (file_exists($targetPath . Func::vratTextProUri($fileParts["filename"], 150) . '.' . strtolower($fileParts["extension"]))) {
                $i = 1;
                $newName = $targetPath . Func::vratTextProUri($fileParts["filename"], 150) . '-' . $i . '.' . strtolower($fileParts["extension"]);
                while (file_exists($newName)) {
                    $i++;
                    $newName = $targetPath . Func::vratTextProUri($fileParts["filename"], 150) . '-' . $i . '.' . strtolower($fileParts["extension"]);
                }
            } else {
                //$newName = strtolower($_FILES['Filedata']['name']);
                $newName = $targetPath . Func::vratTextProUri($fileParts["filename"], 150) . '.' . strtolower($fileParts["extension"]);
            }
            $targetFile = $newName;

            // if (in_array($fileParts['extension'],$typesArray)) {
            // Uncomment the following line if you want to make the directory if it doesn't exist
            // mkdir(str_replace('//','/',$targetPath), 0755, true);

            move_uploaded_file($tempFile, $targetFile);
            $fileInfo = pathinfo($targetFile);
            $fileInfo['filesize'] = filesize($targetFile);
            $fileInfo['docrootFolder'] = $folder;
        }
    }
    echo json_encode($fileInfo);
    //echo "1";
    // } else {
    // 	echo 'Invalid file type.';
    // }
}

