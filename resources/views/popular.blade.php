@extends('layout.layout')

@section('title', 'Popular Page')

@section('content') 
  <div style="margin-top: 6rem; ">
    <h1 style="margin-bottom: 2rem;">Popular Articles</h1>

    @foreach($articles as $a)
    <div style="display: flex; width: 100%;">
      <img src="{{$a->image}}" style="width: 175px; height: 175px;" alt="">
        <div class="card mb-3" style="width: 100%;">
          <div class="card-body">
            <h4>{{ $a->title }}</h4>
            <p>{{ $a->excerpt }}</p>
            <small>{{ $a->views }} views | By {{ $a->writer->name }}</small><br>
            <a href="/article/{{ $a->id }}" class="btn btn-sm btn-success mt-2">Baca</a>
          </div>
        </div>
    </div>
    @endforeach

    <div class="mt-3" >
      {{ $articles->links() }}
    </div>
  </div>
@endsection