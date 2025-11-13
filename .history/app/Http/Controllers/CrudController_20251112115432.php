<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
 
class CrudController extends Controller 
{ 
    public function index() { 
        $data = session('data', []); 
        return view('crud.index', compact('data')); 
    } 
 
    public function create() {
        