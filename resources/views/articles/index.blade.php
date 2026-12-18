@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('title', 'Page Title')

<body class="font-sans">
    @section('content')

    <div class="w-2/3 overflow-x-auto">
        <table class="w-2/3 min-w-[800px] border-collapse text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border border-gray-300 p-3">Title</th>
                    <!-- <th class="border border-gray-300 p-3">Body</th> -->
                    <th class="border border-gray-300 p-3">Created at</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($articles as $article)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 p-3">
                        {{ $article->title }}
                    </td>

                    <!-- <td class="border border-gray-300 p-3 break-words">
                        {{ $article->body }}
                    </td> -->

                    <td class="border border-gray-300 p-3 whitespace-nowrap">
                        {{ $article->created_at }}
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('articles.show', $article->id) }}"
                            class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow-sm hover:shadow-md transition duration-200">
                            Show
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endsection
</body>