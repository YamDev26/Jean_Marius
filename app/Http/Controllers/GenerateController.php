<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;

class GenerateController extends Controller
{
    public function index() {
        try{
            return view('welcome');
        }
        catch (\Exception $e) {
            return back()->with([
                'str' => 'danger',
                'msg' => 'Une erreur est survenue !'
            ]);
        }
    }


    public function index_2() {
        try{
            return view('index_2');
        }
        catch (\Exception $e) {
            return back()->with([
                'str' => 'danger',
                'msg' => 'Une erreur est survenue !'
            ]);
        }
    }


    public function generete() {
        try{
            $pdf = Pdf::loadView('pdf');
            $pdf->setPaper('A4', 'portrait');
            // ->setOptions([
            //     'isRemoteEnabled' => true,
            //     'isHtml5ParserEnabled' => true,
            // ]);
            return $pdf->stream('CV_Jean-Marius_YAO.pdf');
        }
        catch (\Exception $e) {
            return back()->with([
                'str' => 'danger',
                'msg' => 'Une erreur est survenue !'
            ]);
        }
    }
}
