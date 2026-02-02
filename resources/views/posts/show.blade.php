<x-app-layout>
    @section('title', $post->title . ' | ' . config('app.name'))
    @section('description', Str::limit(strip_tags($post->content), 160))
    @section('og_type', 'article')

    @push('scripts')
        <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@@type": "BlogPosting",
            "headline": "{{ $post->title }}",
            "author": {
                "@@type": "Person",
                "name": "{{ $post->author->name }}"
            },
            "datePublished": "{{ $post->published_at?->toIso8601String() ?? $post->created_at->toIso8601String() }}",
            "dateModified": "{{ $post->updated_at->toIso8601String() }}",
            "mainEntityOfPage": {
                "@@type": "WebPage",
                "@@id": "{{ url()->current() }}"
            }
        }
        </script>
    @endpush

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
        <article class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 sm:p-10">
                <header class="mb-8">
                    <div class="flex items-center text-sm text-gray-500 mb-4">
                        <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded text-xs uppercase font-bold mr-3">
                            {{ $post->status }}
                        </span>
                        <span>{{ $post->author->name }}</span>
                        <span class="mx-2">&bull;</span>
                        <time datetime="{{ $post->created_at->toW3cString() }}">
                            {{ $post->created_at->format('d M, Y') }}
                        </time>
                    </div>
                    
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight mb-4">
                        {{ $post->title }}
                    </h1>

                    @can('update', $post)
                        <div class="flex space-x-4">
                            <a href="{{ route('posts.edit', $post) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-semibold">
                                {{ __('Editar Post') }}
                            </a>
                            <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('¿Estás seguro de eliminar este post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-semibold">
                                    {{ __('Eliminar') }}
                                </button>
                            </form>
                        </div>
                    @endcan
                </header>

                <div class="prose prose-indigo prose-lg max-w-none">
                    {!! \App\Support\Markdown::parse($post->content) !!}
                </div>

                <footer class="mt-12 pt-8 border-t border-gray-100">
                    <h4 class="text-xl font-bold text-gray-900 mb-6">{{ __('Comunidad') }}</h4>

                    @auth
                        <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-8">
                            @csrf
                            <div class="mb-4">
                                <x-input-label for="content" :value="__('Escribe un comentario respetuoso')" />
                                <textarea id="content" name="content" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required minlength="5"></textarea>
                                <x-input-error :messages="$errors->get('content')" class="mt-2" />
                            </div>
                            <div class="flex items-center justify-between">
                                <p class="text-xs text-gray-500 italic">
                                    {{ __('Los comentarios de nuevos usuarios se revisan antes de publicarse.') }}
                                </p>
                                <x-primary-button>
                                    {{ __('Comentar') }}
                                </x-primary-button>
                            </div>
                        </form>
                    @else
                        <div class="bg-gray-50 rounded-lg p-4 text-center mb-8">
                            <p class="text-gray-600 text-sm">
                                <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">{{ __('Inicia sesión') }}</a> {{ __('para participar en la comunidad.') }}
                            </p>
                        </div>
                    @endauth

                    <div class="space-y-6">
                        @php
                            $comments = $post->comments()->approved()->latest()->get();
                        @endphp

                        @foreach($comments as $comment)
                            <div class="flex space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold uppercase">
                                        {{ substr($comment->user->name, 0, 1) }}
                                    </div>
                                </div>
                                <div class="flex-grow bg-gray-50 rounded-lg p-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <h5 class="text-sm font-bold text-gray-900">{{ $comment->user->name }}</h5>
                                        <time class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</time>
                                    </div>
                                    <p class="text-gray-700 text-sm leading-relaxed">
                                        {{ $comment->content }}
                                    </p>
                                </div>
                            </div>
                        @endforeach

                        @if($comments->isEmpty())
                            <p class="text-center text-gray-500 text-sm italic py-4">
                                {{ __('Aún no hay comentarios. ¡Sé el primero en edificar con tu palabra!') }}
                            </p>
                        @endif
                    </div>
                </footer>
            </div>
        </article>
    </div>
</x-app-layout>
