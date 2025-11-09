@extends('layout.layout')

@section('title', 'Category Page')

@section('content')
<h2 class="mb-4" style="margin-top: 6rem;">Articles in {{ $category->name }}</h2>
<div class="container">
  <div class="row mt-5 g-4">
    @forelse($articles as $a)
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
    @empty
      <p>No articles found in this category.</p>
    @endforelse
  </div>

</div>
@endsection