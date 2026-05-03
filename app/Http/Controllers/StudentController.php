<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(){
        $data = json_decode(file_get_contents(public_path('data/students-data.json')),true);
        $family = $data['family'];
        $students = $data['family']['students'];

       foreach ($students as &$student) {

    if (!isset($student['fees'])) continue;

    usort($student['fees'], function ($a, $b) {

        // define type priority
        $getTypeOrder = function($label) {
            if (str_contains($label, 'EMI')) return 1;
            if (str_contains($label, 'Tuition')) return 2;
            if (str_contains($label, 'Picnic')) return 3;
            if (str_contains($label, 'Transport')) return 4;
            return 5;
        };

        $aType = $getTypeOrder($a['label']);
        $bType = $getTypeOrder($b['label']);

        // first sort by type
        if ($aType != $bType) {
            return $aType - $bType;
        }

        // then sort by number
        preg_match('/\d+/', $a['label'], $aNum);
        preg_match('/\d+/', $b['label'], $bNum);

        $aNumber = $aNum[0] ?? 0;
        $bNumber = $bNum[0] ?? 0;

        return $aNumber - $bNumber;
    });
}
        

        
        return view('student.index',compact('students','family'));
    }
}
