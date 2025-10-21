<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
class TarsController extends Controller
{
    public function index()
    {
        return view('Tars.index');
    }
}
