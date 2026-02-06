@extends('layouts.main')

@section('container')

<h1>Articles</h1>

@foreach($posts as $post)
<h3>{{ $post->title }}</h3>
@endforeach

@endsection
