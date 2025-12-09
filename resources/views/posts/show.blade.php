@extends('layout') 

@section('content')
    <div class="max-w-3xl mx-auto p-4 sm:p-6 lg:p-8">
        <h1 class="text-4xl font-extrabold text-gray-900 mb-4">{{ $post->title }}</h1>
        
        <p class="text-gray-700 mb-6 leading-relaxed">
            {{ $post->content }}
        </p>

        <div class="flex justify-between">
            <p class="text-sm text-gray-500 mt-4 mb-4">
                Published on {{ $post->created_at->format('M d, Y') }}
            </p>
            <div class="flex items-center gap-2">
                <a href="{{route("posts.edit", $post)}}" class="px-4 rounded hover:bg-zinc-100">Edit</a>
                <form action="{{route("posts.destroy", $post)}}" method="POST">
                    @csrf
                    @method("DELETE")
                    <button class="bg-red-500 hover:bg-red-600 text-zinc-100 px-4 rounded cursor-pointer" type="submit">Delete</button>
                </form>
            </div>
        </div>
        <br>
        
        {{-- Back Link using a named route --}}
        <a href="{{ route('posts.index') }}" class="hover:underline">
            Back to all posts
        </a>
    </div>
@endsection
