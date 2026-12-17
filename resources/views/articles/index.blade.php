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
                    <td>
                        <a href=" {{ route('article.show', $article->id) }}">Show</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endsection
</body>