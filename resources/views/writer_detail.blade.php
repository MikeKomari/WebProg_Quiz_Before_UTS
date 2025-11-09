@extends('layout.layout')

@section('title', 'Writer Page')

@section('content')

    <div style="margin-top: 2rem;">
      
    <div class="" style="max-width: 300px; display: flex; flex-direction: row; gap: 10px;">
      <img src="{{$writer->photo}}" class="shadow-lg" style="border-radius: 100%; width: 100px; height: 100px;" alt="{{$writer->name}}">

      <div style="margin-left: 3rem; display: flex; flex-direction: column; justify-content: center; align-items: center; width: 500px;">
        
        <p style="font-weight: 600;">{{$writer->name}}</p>
        <p>{{$writer->bio}}</p>
      </div>
    </div>
    
    <div class="container">
      <div class="row mt-5 g-4">
        @foreach($writer->articles as $a)
            <div class="col-md-4"> 
              <div class="card h-100">
                <img src="{{ $a->image }}" class="card-img-top" alt="{{ $a->title }}">
                <div class="card-body d-flex flex-column">
                  <h5 class="card-title">{{ $a->title }}</h5>
                  <p style="color:gray; font-size:small;">by: {{ $a->writer->name }}</p>
                  <p class="card-text text-truncate" style="max-width: 100%;">{{ $a->content }}</p>
                  <a href="/article/{{$a->id}}" class="btn btn-primary mt-auto">Baca Lagi</a>
                </div>
              </div>
            </div>
        @endforeach
      
      </div>  
    </div>
      
    </div>

@endsection