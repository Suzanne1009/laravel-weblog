<nav class="bg-slate-800 px-6 py-4 shadow-md">
    <ul class="flex items-center gap-6">
        <li>
            <a href="{{ route('articles.index') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition duration-200 hover:bg-blue-700 hover:shadow-lg">

                <span>📰</span>
                Article List
            </a>
            <a href="{{ route('articles.create') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition duration-200 hover:bg-blue-700 hover:shadow-lg">

                <span>📰</span>
                Create a new post
            </a>
        </li>
    </ul>
</nav>