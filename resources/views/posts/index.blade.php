@extends('layout')

@section('content')
<div class="flex flex-col items-center">
    <h1 class="text-5xl mb-4 text-center font-bold">Posts</h1>
    
    <a href="{{ route('posts.create') }}" class=" text-center font-medium border-b hover:bg-zinc-700 px-4 hover:text-white">Create New Post</a>
</div>
<div class="flex flex-wrap gap-4 justify-center mt-10">

    @foreach ($posts as $post)
    <div class="bg-zinc-100 w-xl px-6 py-8 rounded-xl flex flex-col gap-2 justify-between">
        <div class="flex flex-col gap-2">
            <a href="/posts/{{$post->id}}">
                <h3 class="text-xl font-medium hover:border-b w-fit">{{ $post->title }}</h3>
            </a>
            <p class="text-sm">{{ $post->content }}</p>
        </div>
        
        <div class="flex justify-end gap-4">

            <a href="{{ route('posts.edit', $post) }}" class="bg-zinc-500 text-zinc-100 px-4 rounded cursor-pointer">Edit</a>
            
            <form action="{{ route('posts.destroy', $post) }}" method="POST">
                @csrf 
                @method('DELETE')
                <button class="bg-red-500 text-zinc-100 px-4 rounded cursor-pointer" type="submit">Delete</button>
            </form>
        </div>
    </div>
    @endforeach
</div>

@endsection
