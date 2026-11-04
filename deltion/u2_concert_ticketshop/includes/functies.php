<?php 



function getPrijs($aantal)
{
    $prijs= 85;
    if($aantal<4){
        
        return  $aantal * $prijs;
    }
     else
    {
       $korting = "0.9" ;
        return  $aantal * $prijs * 0.9 ;
    }
}

function getKorting($aantal)
{
    if ($aantal >= 4) {
        return "10% korting";
    } else {
        return "Geen korting";
    }
}
?>