<?php

// function quicksort($argv)
// {
//     $la = str_split($argv[1]);
//     $lb = [];
//     $j = 0;
//     $pivot = end($la);
//     echo $pivot;
//     // echo $pivot;
//     // print_r($tab);
//     foreach ($la as $k => $v) {
//         if ($v < $pivot) {
//             $lb[$j] = $v;
//             $j++;
//             unset($la[$k]);
//         }
//         print_r($lb);
//         print_r($la);
//     }

// }

// quicksort($argv);

// function bublesort($tab)
// {
//     $bool = 1;
//     $la = $tab;
//     $lb = [];
//     while ($bool) {
//         $bool = 0;
//         foreach ($la as $key => $v) {
//             if (array_key_exists(1, $la)) {
//                 echo 'yes';

//                 if ($la[0] > $la[1]) {
//                     $b = $la[0];
//                     $la[0] = $la[1];
//                     $la[1] = $b;
//                     $bool = 1;
//                 }
//                 $s = array_shift($la);
//                 array_push($lb, $s);
//             }
//         }

//         echo 'FIN DE BOUCLE';

//     }
//     $s = array_shift($la);
//     array_push($lb, $s);
//     print_r($lb);
//     print_r($la);
// }
// bublesort(str_split($argv[1]));

function mediane($tab)
{
    $mediane = [];
    foreach ($tab as $v) {
        $bigger = 0;
        $smaller = 0;
        foreach ($tab as $comp) {
            if ($v != $comp && $v > $comp) {
                $bigger++;
            } elseif ($v != $comp && $v < $comp) {
                $smaller++;

            }
        }
        $mediane[$v] = [$bigger, $smaller];

    }
    return $mediane;
}


function position($arr, $v)
{
    $c = count($arr) / 2;
    if ($v < $c) {
        return 'bgn';
    } else {
        return 'end';
    }
}

function findpivot($tab, $medianne)
{

    $la = $tab;
    $lb = [];
    $order = 0;
    $count = count($la);
    while ($order != $count) {
        if ($medianne[$la[0]][0] == $order) {
            $order++;
            $s = array_shift($la);
            array_push($lb, $s);

        } else {
            $s = array_shift($la);
            array_push($la, $s);
        }
        // print_r($la);
        print_r($lb);
        echo 'yes' . $order . $count;
    }
    return array($la, $lb);

}



$med = mediane([7, 8, 9, 6, 0, 1, 2]);
print_r($med);
list($la, $lb) = findpivot([7, 8, 9, 6, 0, 1, 2], $med);
// print_r($la);
// print_r($lb);
