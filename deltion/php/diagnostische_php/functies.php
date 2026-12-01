<?php

function bestaatsport($sport, $sporten)
{
    $result ="";
    foreach ($sporten as $value) {
        
        if ($value == $sport) {
            return true;
        } else {
            $result =false;
        }
    }
    return $result;
}