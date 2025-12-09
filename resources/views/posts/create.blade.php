@extends('layout')

@section('content')
    <div class="max-w-xl mx-auto p-4 sm:p-6 lg:p-8">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Create Post</h1>
        
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        
        <form action="{{ route('posts.store') }}" method="POST" class="flex flex-col gap-y-4">
            @csrf
        
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title:</label>
                <input id="title" class="bg-zinc-100 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" type="text" name="title" value="{{ old('title') }}">
            </div>
            
            
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Content:</label>
                <textarea id="content" class="bg-zinc-100 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" name="content" rows="5">{{ old('content') }}</textarea>
            </div>

            
            <button type="submit" class="mt-4 px-4 py-2 bg-zinc-900 hover:bg-zinc-700 text-white font-semibold rounded-lg shadow-md cursor-pointer">
                Create
            </button>
        </form>

        <br>
        
        <a href="{{route("posts.index")}}">Back to posts</a>
    </div>
@endsection
