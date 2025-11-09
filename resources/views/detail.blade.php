@extends('layout.layout')

@section('title', 'Detail Page')

@section('content')
    <!-- @if(isset($category))
    <h2>Articles in {{ $category->name }}</h2>
    @foreach($articles as $a)
      <div class="card mb-3">
        <div class="card-body">
          <h4>{{ $a->title }}</h4>
          <p>{{ $a->excerpt }}</p>
          <a href="/article/{{ $a->id }}" class="btn btn-sm btn-primary">Read More</a>
        </div>
      </div>
    @endforeach
  @else -->
    <h2 style="margin-top: 6rem; font-weight: 700;">{{ $article->title }}</h2>
    <p><em>By {{ $article->writer->name }} - {{ $article->published_at }}</em></p>
    <p>{{ $article->content }}</p>
  <!-- @endif -->
@endsection