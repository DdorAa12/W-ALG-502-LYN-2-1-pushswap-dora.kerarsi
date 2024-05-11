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
function verif($tab)
{
    if (count($tab) <= 1) {
        return false;
    }
    foreach ($tab as $v) {
        if ($v >= 10) {
            return false;
        }
    }
    return true;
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
function order($tab)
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

        foreach ($mediane as $key => $value) {
            if ($value[0] == $v) {
                $bigger++;
            }
        }
        $mediane[$bigger] = $v;

    }
    return $mediane;
}

function sortin($tab, $medianne)
{

    $la = $tab;
    $lb = [];
    $order = 0;
    $count = count($la);
    while ($order != $count) {
        $first = $la[0][0];
        if ($first == $medianne[$order]) {
            $order++;
            $s = array_shift($la);
            array_push($lb, $s);
            echo 'pb ';
        } else {
            $s = array_shift($la);
            array_push($la, $s);
            echo 'rra ';
        }
    }
    return array($la, $lb);

}

array_shift($argv);
$tab = $argv;
if (verif($tab)) {
    order($tab);
    list($la, $lb) = sortin($tab, order($tab));
    print_r($la);
    print_r($lb);
}else{
    echo PHP_EOL;
};