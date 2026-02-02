<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Blog Cristiano') }}
            </h2>
            @can('create posts')
                <a href="{{ route('posts.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Nuevo Post') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
                <article class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col hover:shadow-md transition-shadow duration-200">
                    <div class="p-6 flex-grow">
                        <div class="flex items-center text-sm text-gray-500 mb-2">
                            <span>{{ $post->author->name }}</span>
                            <span class="mx-2">&bull;</span>
                            <span>{{ $post->created_at->format('d M, Y') }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="{{ route('posts.show', $post) }}" class="hover:text-indigo-600 transition-colors">
                                {{ $post->title }}
                            </a>
                        </h3>
                        <p class="text-gray-600 line-clamp-3">
                            {{ Str::limit(strip_tags($post->content), 150) }}
                        </p>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                        <a href="{{ route('posts.show', $post) }}" class="text-indigo-600 font-semibold text-sm hover:underline">
                            {{ __('Leer más') }} &rarr;
                        </a>
                        @can('update', $post)
                            <a href="{{ route('posts.edit', $post) }}" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                        @endcan
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </div>
</x-app-layout>
