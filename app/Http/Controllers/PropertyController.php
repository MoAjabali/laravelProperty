<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

use function PHPSTORM_META\map;

class PropertyController extends Controller
{

  public function index () {
    $properties = !$_GET ? Property::all() : Property::all();
    return view('index', ["properties"=>$properties]);
  }
  public function show (string $id) {
    $property = Property::find($id);
    return !$property ? view('error', ['error'=> ['statusCode'=>404, 'statusMsg'=>"The property you are looking for not found"]]) : view('properties.show', ['property'=>$property]);
  }
  public function create () {
    return view('properties.create');
  }
  public function store () {
    // request()->validate([
    //   'name' => 'required|unique:posts|max:255',
    //   'location'=> ['required'],
    //   'price'=> ['required'],
    //   'details'=> ['required'],
    // ]);
    // if(!request()->all())
    //   return view('error', ['error'=> ['statusCode'=>"", 'statusMsg'=>"we could not create a new property"]]);
    $property = new Property;
    $property->name = request()->name;
    $property->location = request()->location;
    $property->price = request()->price;
    $property->details = request()->details;
    $property->save();
    return to_route("properties.index", 201);
  }
  public function edit ($id) {
    $property = Property::find($id);
    return !$property ? view('error', ['error'=> ['statusCode'=>404, 'statusMsg'=>"The property you are looking for not found"]]) : view('properties.edit', ['property'=>$property]);
  }
  public function update ($id) {
    // request()->validate([
    //   'name' => 'required|unique:posts|max:255',
    //   'location'=> ['required'],
    //   'price'=> ['required'],
    //   'details'=> ['required'],
    // ]);
    $property = Property::find($id);
    $property->update([
      'name'=> request()->name,
      'location'=> request()->location,
      'price'=> request()->price,
      'details'=> request()->details,
    ]);
    return to_route("properties.show", $id);
  }
  public function destroy ($id) {
    $property = Property::find($id);
    $property->delete();
    return to_route("properties.index");
  }
}
