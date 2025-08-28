<?php 
$globalVar = 10;

function tesScope ()

{
        $localvar = 5;
        // global tidak bisa langsung di askses
        global $globalVar;
        echo "Nilai $localVar <br>";
        echo "global (di akses via global) <br>";

        
}