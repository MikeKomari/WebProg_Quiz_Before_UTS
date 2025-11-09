<?php

namespace App\Http\Controllers;

use App\Models\Writer;
use Illuminate\Http\Request;

class WriterController extends Controller
{
    public function index(){
      $writers = Writer::all();
      return view('writers', compact('writers'));
    }

    public function specific($id){
      $writer = Writer::with('articles')->findOrFail($id);
      // dd($writer);
      return view('writer_detail', compact('writer'));
    }
}
