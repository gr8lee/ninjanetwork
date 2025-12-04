<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Ninja;
use Illuminate\Http\Request;
use App\Models\Dojo;

class NinjaController extends Controller
{
public function index(){
//route--> /ninjas/
//fetch all records and pass them to index 
$ninjas=Ninja::with('dojo')->orderBy('created_at','desc')->paginate(10);
//this fetches the newest record and puts it first

 return view('ninjas.index', [ "ninjas"=> $ninjas]);
}

public function show($id){

$ninja=Ninja::with('dojo')->findOrFail($id); 
//route--> /ninjas/{$id}
//pass a single record & pass into to index view
 return view('ninjas.show', ["ninja"=>$ninja]);
}

public function create(){
//route--> /ninjas/create
//render a create view (with  web  form) to users
$dojos = Dojo::all();

  return view('ninjas.create', ["dojos"=>$dojos]);
}

public function store(Request $request){
//--> /ninjas/ (POST)
//fetch all records and pass them to index view
$validated = $request->validate([
  'name'=>'required|string|max:255',
  'skill'=>'required|integer|min:0|max:1000',
  'bio'=> 'required|string|min:20|max:1000',
  'dojo_id'=> 'required|exists:dojos,id',
]);
Ninja::create($validated); 
return redirect() ->route('ninja.index')->with('success', 'Ninja created successfully!');
}

public function destroy ($id){
  //route --> /ninjas/{$id} (DELETE)
  //delete a record and redirect to index view
  $ninja = Ninja::findOrFail($id);
  $ninja->delete();
  return redirect()->route('ninja.index')->with('biz', 'Ninja deleted successfully!');
}

}
