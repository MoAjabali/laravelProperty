@extends('layouts.app')

@section('content')
  <form action={{ route('properties.store') }} method="POST">
    @csrf
    <div class="mb-3">
      <label for="title" class="form-label">Title</label>
      <input type="text" name="name" class="form-control" value="{{old('name')}}" id="title" aria-describedby="titleHelp" required>
      <div id="titleHelp" class="form-text">Make the title clare for what you sell.</div>
    </div>
    <div class="mb-3">
      <label for="location" class="form-label">location</label>
      <input type="text" class="form-control" id="location" value="{{old('location')}}" name="location" required>
    </div>
    <div class="mb-3">
      <label for="price" class="form-label">Price</label>
      <input type="number" name="price" class="form-control" id="price" value="{{old('price')}}" aria-describedby="priceHelp" required>
      <div id="titleHelp" class="form-text">We will take 5%.</div>
    </div>
    <div class="mb-3">
      <label for="details" class="form-label">Details</label>
      <textarea class="form-control" name="details" placeholder="Describe the property" id="details" style="height: 100px" required>{{old('details')}}</textarea>
    </div>
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    <div class="flex w-100 gap-2">
      <button type="submit" class="btn btn-outline-success w-50">Create</button>
      <button type="reset" class="btn btn-outline-danger w-50">Cancel</button>
    </div>
  </form>
@endsection
