@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('Articles', 'Create')

@section('content')
<div class="min-h-screen bg-gray-100 py-12 px-4">

    <div class="max-w-2xl mx-auto">

        {{-- Page heading --}}
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-extrabold text-gray-800 mb-3">
                Create a new post
            </h1>
        </div>

        {{-- Form card --}}
        <div class="bg-white rounded-2xl shadow-lg p-8">

            <form action="{{ route('article.store') }}" method="POST" class="space-y-6">
                @csrf

                {{-- Title --}}
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                        Article title
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        placeholder="Enter your article title..."
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>

                {{-- Body --}}
                <div>
                    <label for="body" class="block text-sm font-semibold text-gray-700 mb-2">
                        Article content
                    </label>

                    <textarea
                        id="body"
                        name="body"
                        rows="8"
                        placeholder="Start writing your story..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg resize-y focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>
                </div>

                {{-- Buttons --}}
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">

                    <a href="{{ route('articles.index') }}"
                        class="text-gray-500 hover:text-gray-800 font-medium transition">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md hover:shadow-lg transition duration-200">
                        Publish article
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>
@endsection