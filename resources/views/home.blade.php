@extends('layout.layout')

@section('title', 'Home Page')

@section('content')

  <div class="container">
    <img src="{{ asset('images/learn3.jpg') }}" style="width: 100%; height: 400px; object-fit: cover;"  alt="">

    <h1>All Articles</h1>
    <div class="row mt-5 g-4"> 
      @foreach($articles as $a)
        <div class="col-md-4"> 
          <div class="card h-100">
            <img src="{{ $a->image }}" class="card-img-top" alt="{{ $a->title }}">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">{{ $a->title }}</h5>
              <p style="color:gray; font-size:small;"><em>By {{ $a->writer->name }} - {{ $a->published_at }}</em></p>
              <p class="card-text text-truncate" style="max-width: 100%;">{{ $a->content }}</p>
              <a href="/article/{{$a->id}}" class="btn btn-primary mt-auto">Baca</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endsection