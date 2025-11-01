@extends('layouts.app')
@section('content')
<main class="flex justify-content-center align-content-center flex-column gap-2 container mt-3 flex-grow-1">
  <div class="">
    <h1>{{$error['statusCode']}}, Opps</h1>
    <h3>Something went wrong</h3>
    <p>{{$error['statusMsg']}}</p>
  </div>
</main>
@endsection