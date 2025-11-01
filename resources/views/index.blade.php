@extends('layouts.app')

@section('nav')
  <form class="d-flex" method="GET"  role="search">
    <input class="form-control me-2" name="query" type="search" placeholder="Search" aria-label="Search">
    <button class="btn btn-outline-success me-2" type="submit">Search</button>
    <a href={{ route('properties.create') }}><button class="btn btn-outline-primary" type="button">Create</button></a>
  </form>
@endsection

@section('content')
  <div class="row">
    @foreach ($properties as $property)
      <div class="col-sm-4 mb-3 mb-sm-0">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">{{$property['name']}}</h5>
            <h6 class="card-subtitle mb-2 text-body-secondary">{{$property['location']}}</h6>
            <p class="card-text">{{$property['details']}}</p>
            <a href={{ route('properties.show', ['id'=>$property['id']]) }} class="btn btn-outline-primary">Know more</a>
          </div>
          <div class="card-footer text-body-secondary">
            {{$property['price']}}<span class="text-danger">$</span>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endsection
