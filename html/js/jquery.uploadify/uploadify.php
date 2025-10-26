<?php

include "../../autoload.php";

function substr_startswith($haystack, $needle) {
    return substr($haystack, 0, strlen($needle)) === $needle;
}

/*
  Uploadify v2.1.0
  Release Date: August 24, 2009

  Copyright (c) 2009 Ronnie Garcia, Travis Nickels

  Permission is hereby granted, free of charge, to any person obtaining a copy
  of this software and associated documentation files (the "Software"), to deal
  in the Software without restriction, including without limitation the rights
  to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
  copies of the Software, and to permit persons to whom the Software is
  furnished to do so, subject to the following conditions:

  The above copyright notice and this permission notice shall be included in
  all copies or substantial portions of the Software.

  THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
  IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
  FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
  AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
  LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
  OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
  THE SOFTWARE.
 */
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
            $tempFile = $_FILES['Filedata']['tmp_name'];
            $targetPath = str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'] . $folder . '/');
            $targetFile = $targetPath . strtolower($_FILES['Filedata']['name']);

            // $fileTypes  = str_replace('*.','',$_REQUEST['fileext']);
            // $fileTypes  = str_replace(';','|',$fileTypes);
            // $typesArray = split('\|',$fileTypes);
            $fileParts = pathinfo($_FILES['Filedata']['name']);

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

