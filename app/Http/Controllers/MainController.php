<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{  public $array = [
            ['id' => 1, 'title' => 'обезьяна 1', 'price' => 500,
            'path' => 'monk1.jpeg'],
            ['id' => 2, 'title' => 'обезьяна 2', 'price' => 1500,
            'path' => 'monk2.jpeg'],
            ['id' => 3, 'title' => 'обезьяна 3', 'price' => 17600,
            'path' => 'monk3.jpeg'],
            ['id' => 4, 'title' => 'обезьяна 4', 'price' => 1000,
            'path' => 'monk4.jpeg'],
            ['id' => 5, 'title' => 'обезьяна 5', 'price' => 3400,
            'path' => 'monk2.jpeg'],
            ['id' => 6, 'title' => 'обезьяна 6', 'price' => 32400,
            'path' => 'monk1.jpeg'],
            ['id' => 7, 'title' => 'обезьяна 7', 'price' => 2420,
            'path' => 'monk3.jpeg'],
            ['id' => 8, 'title' => 'обезьяна 8', 'price' => 143240,
            'path' => 'monk4.jpeg'],
    ];
    public function showIndex(){
        return view('home');
    }
    public function showArray(){
        $array = $this->array;  
        return view('array', compact('array'));
    }
    public function shuffleArray(){
        $array = $this->array;

        shuffle($array);

        return view('array', compact('array'));
    }
    public function sortArray(){
        $array = $this->array;

        usort($array, function ($a, $b) {
            return $a['price'] <=> $b['price'];
        });

        return view('array', compact('array'));
    }
    public function filterArray(){
        $array = $this->array;

        $array = array_filter($array, function ($item) {
            return $item['price'] > 1000;
        });

        $array = array_values($array);

        return view('array', compact('array'));
    }
}
