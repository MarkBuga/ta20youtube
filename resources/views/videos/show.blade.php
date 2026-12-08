@extends('layout')

@section('title', $video->title)

@section('content')
    <a href="{{route('public.index')}}" class="btn btn-link">All videos</a>
    @auth
        <a href="{{route('videos.index')}}" class="btn btn-link">My videos</a>
    @endauth

    <div class="card">
        <video src="{{$video->path}}" poster="{{$video->thumbnail}}" controls class="card-img-top">
            Your browser does not support video playback.
        </video>
        <div class="card-body">
            <h1 class="h5 card-title">{{$video->title}}</h1>
            <p class="card-text">{{$video->description}}</p>
            @if($video->duration)
                <p class="card-text">Duration: {{$video->duration}}</p>
            @endif
        </div>
        <div class="card-footer text-muted">
            {{$video->user->name}} · {{$video->created_at->diffForHumans()}}
        </div>
    </div>

    <h2 class="h5 mt-4">Comments</h2>
    @if(session('status'))
        <div class="alert alert-success" role="status">{{session('status')}}</div>
    @endif

    @auth
        <form action="{{route('comments.store', ['video' => $video])}}" method="POST" class="mb-3">
            @csrf
            <div class="mb-3">
                <label for="body" class="form-label">Add a comment</label>
                <textarea id="body" name="body" rows="3" maxlength="5000" required
                          class="form-control @error('body') is-invalid @enderror"
                          @error('body') aria-invalid="true" aria-describedby="body-error" @enderror>{{old('body')}}</textarea>
                @error('body')
                    <div class="invalid-feedback" id="body-error">{{$message}}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Post comment</button>
        </form>
    @else
        <p><a href="{{route('login')}}">Log in</a> to add a comment.</p>
    @endauth

    @forelse($video->comments as $comment)
        <div class="card mt-2">
            <div class="card-body">
                <p class="card-text">{{$comment->body}}</p>
            </div>
            <div class="card-footer text-muted">
                {{$comment->user->name}} · {{$comment->created_at->diffForHumans()}}
            </div>
        </div>
    @empty
        <p>No comments yet.</p>
    @endforelse
@endsection
