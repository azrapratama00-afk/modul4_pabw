<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class StudentController extends Controller
{
    public function index()
    {
        $students = [
            [
                'name' => 'Ashura',
                'major' => 'Sistem Informasi Kota Cerdas',
                'age' => '20',
                'courses' => ['Pengembangan Aplikasi Berbasis Web', 'Database', 'Big Data'],
            ],
            [
                'name' => 'Rifuqy',
                'major' => 'Desain Komunikasi Visual',
                'age' => '20',
                'courses' => ['3D/2D Desain', 'Warna'],
            ],
        ];
        return view('students.index', compact('students'));
    }
}
