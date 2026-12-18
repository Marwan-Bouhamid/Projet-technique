<?php

namespace App\Http\Controllers;

use App\Services\SommeService;
use App\Services\SommeServices;
use Illuminate\Http\Request;


class SommeController extends Controller


{
    public function __construct(
        private SommeServices $sommeServices
        ) {}
    public function calculate($x,$y){
        $x = (int) $x;
        $y = (int) $y;

        $result = $this->sommeServices->calculate($x,$y);

        return view('somme',compact('x','y','result'));
    }
}
