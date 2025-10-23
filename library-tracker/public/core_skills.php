$random_numbers = [2, 2, 18, 12, 10, 90, 22, 1, 11, 6];


function($random_numbers){
    
    $filtered = [];

    for($i = 0; $i < count($random_numbers); i++){

        if($random_numbers[i] < 10){
           $filtered[] =  $random_numbers[i];
        }

    }

    $result = [
        "original" => $random_numbers,
        "$filtered" => $filtered];


    return $result;

}