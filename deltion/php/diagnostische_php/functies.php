<?php

function bestaatsport($sport, $sporten)
{
    foreach ($sporten as $value) {
        if ($value == $sport) {
            return true;

        } else {
            return false;
        }
    }
}