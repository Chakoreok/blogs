@extends('layouts.app')

@section('content')
    <h2>Edit Blog</h2>

    <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $blog->title }}" required>
        </div>
        <div class="form-group mb-3">
            <label>Content</label>
            <textarea name="content" class="form-control" required>{{ $blog->content }}</textarea>
        </div>
        <div class="form-group mb-3">
            <label>Image</label><br>
            @if($blog->image)
                <img src="{{ asset('uploads/' . $blog->image) }}" width="100" class="mb-2"><br>
            @endif
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
    </form>
@endsection