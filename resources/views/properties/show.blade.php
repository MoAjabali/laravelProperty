@extends('layouts.app')

@section('content')
    <div>
      <div class="mb-3">
        <h1>{{$property['name']}}</h1>
        <h2>{{$property['price']}}<span class="text-danger">$</span></h2>
        <p class="text-body-secondary mb-1"> {{$property['location']}}</p>
        <p class="lh-base fw-light text-body-secondary">{{$property['details']}}</p>
      </div>
      <div class="flex w-100 gap-2">
        <a class="w-50 flex-grow-0" href={{ route('properties.edit', ["id"=>$property['id']]) }}><button type="button" class="btn w-100 btn-outline-success">Edit</button></a>
        {{-- <form action="delete" method="POST" class="w-50">
          <button type="button" class="w-100 btn btn-outline-danger">Delete</button>
        </form> --}}
        <!-- Button trigger modal -->
          <button type="button" class=" w-50 btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
            Delete
          </button>

          <!-- Modal -->
          <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h1 class="modal-title fs-5" id="staticBackdropLabel">Are you sure?</h1>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  Are you sure you want to delete this property?
                </div>
                <div class="modal-footer flex gap-2 flex-row flex-nowrap">
                  <button type="button" class="w-50 btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                  <form action={{ route("properties.destroy", ['id'=>$property['id']]) }} method="POST" class="w-50">
                    @csrf
                    @method("DELETE")
                    <button type="submit" class="w-100 btn btn-outline-danger">Yes</button>
                  </form>
                </div>
              </div>
            </div>
          </div>

      </div>
    </div>
@endsection

