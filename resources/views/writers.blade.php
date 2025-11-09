@extends('layout.layout')

@section('title', 'Writer Page')

@section('content')
  <h1 style="margin-top: 6rem; margin-bottom: 8rem;">Our Writers:</h1>
  
  <div class="row">
    @foreach($writers as $w)
      <a class="col-6"  style="text-decoration:none; color:inherit;" href="/writers/{{$w->id}}">
        <div style="display: flex; flex-direction: column; justify-content: center; align-items: center;">
            <img src="{{$w->photo}}" class="shadow-lg" style="width: 300px; object-fit: cover; height: 300px; border-radius: 100%;" alt="{{$w->name}}">

            <h2 style="text-decoration: none; color:black;">{{$w->name}}</h2>
            <p style="text-decoration: none; color:#007ACC;">{{$w->bio}}</p>
        </div>
      </a>
    @endforeach
  </div>
@endsection