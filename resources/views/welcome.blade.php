<x-app-layout>
    <div class="relative bg-white pt-16 pb-32 overflow-hidden">
        <!-- Background decorative elements -->
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none" aria-hidden="true">
            <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] rounded-full bg-indigo-50 blur-3xl opacity-50"></div>
            <div class="absolute top-[20%] -right-[5%] w-[30%] h-[30%] rounded-full bg-blue-50 blur-3xl opacity-50"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <!-- Badge -->
                <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-50 text-indigo-700 mb-8 animate-fade-in-down">
                    <span class="flex h-2 w-2 rounded-full bg-indigo-600 mr-2"></span>
                    {{ __('Nueva comunidad de fe online') }}
                </div>

                <!-- Main Heading -->
                <h1 class="text-5xl md:text-7xl font-black tracking-tight text-slate-900 mb-8">
                    <span class="block">{{ __('Un espacio para la') }}</span>
                    <span class="relative inline-block text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-blue-500">
                        {{ __('fe y la comunidad') }}
                        <svg class="absolute -bottom-2 left-0 w-full h-2 text-indigo-200/50" viewBox="0 0 100 10" preserveAspectRatio="none">
                            <path d="M0 5 Q 25 0, 50 5 T 100 5" stroke="currentColor" stroke-width="4" fill="none" />
                        </svg>
                    </span>
                </h1>

                <!-- Subtext -->
                <p class="max-w-2xl mx-auto text-xl text-slate-600 leading-relaxed mb-12">
                    {{ __('Crónicas, estudios y reflexiones para la edificación en Cristo. Explora nuestros últimos artículos y comparte la palabra con una comunidad que crece unida.') }}
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('posts.index') }}" class="group relative inline-flex items-center justify-center px-8 py-4 font-bold text-white transition-all duration-200 bg-indigo-600 font-pj rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600 hover:bg-indigo-700 shadow-xl shadow-indigo-200/50">
                        {{ __('Explorar Artículos') }}
                        <svg class="w-5 h-5 ml-2 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                    
                    @guest
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 font-bold text-slate-700 transition-all duration-200 bg-white border-2 border-slate-100 rounded-xl hover:bg-slate-50 hover:border-slate-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-200">
                        {{ __('Unirse ahora') }}
                    </a>
                    @endguest
                </div>

                <!-- Stats/Features row -->
                <div class="mt-20 grid grid-cols-2 md:grid-cols-3 gap-8 max-w-4xl mx-auto border-t border-slate-100 pt-12">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-slate-900">+100</div>
                        <div class="text-sm text-slate-500">{{ __('Artículos') }}</div>
                    </div>
                    <div class="text-center border-l border-slate-100">
                        <div class="text-3xl font-bold text-slate-900">+500</div>
                        <div class="text-sm text-slate-500">{{ __('Hermanos') }}</div>
                    </div>
                    <div class="text-center border-l border-slate-100 col-span-2 md:col-span-1">
                        <div class="text-3xl font-bold text-slate-900">24/7</div>
                        <div class="text-sm text-slate-500">{{ __('Comunidad') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Latest Posts Section (Optional but recommended) --}}
    @if(isset($latestPosts) && $latestPosts->count() > 0)
    <div class="bg-gray-50 py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">{{ __('Últimas publicaciones') }}</h2>
                <p class="mt-2 text-lg leading-8 text-gray-600">{{ __('Mantente al día con nuestras reflexiones más recientes.') }}</p>
            </div>
            <div class="mx-auto mt-16 grid max-w-2xl grid-cols-1 gap-x-8 gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                @foreach($latestPosts as $post)
                    <article class="flex flex-col items-start justify-between">
                        <div class="relative w-full">
                            <div class="aspect-[16/9] w-full rounded-2xl bg-indigo-100 object-cover sm:aspect-[2/1] lg:aspect-[3/2] flex items-center justify-center overflow-hidden">
                                <svg class="h-12 w-12 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="absolute inset-0 rounded-2xl ring-1 ring-inset ring-gray-900/10"></div>
                        </div>
                        <div class="max-w-xl">
                            <div class="mt-8 flex items-center gap-x-4 text-xs">
                                <time datetime="{{ $post->created_at->format('Y-m-d') }}" class="text-gray-500">{{ $post->created_at->format('d M, Y') }}</time>
                                <span class="relative z-10 rounded-full bg-gray-50 px-3 py-1.5 font-medium text-gray-600 hover:bg-gray-100">{{ $post->author->name }}</span>
                            </div>
                            <div class="group relative">
                                <h3 class="mt-3 text-lg font-semibold leading-6 text-gray-900 group-hover:text-gray-600">
                                    <a href="{{ route('posts.show', $post) }}">
                                        <span class="absolute inset-0"></span>
                                        {{ $post->title }}
                                    </a>
                                </h3>
                                <p class="mt-5 line-clamp-3 text-sm leading-6 text-gray-600">{{ Str::limit(strip_tags($post->content), 150) }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-10 flex justify-center">
                <a href="{{ route('posts.index') }}" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
                    {{ __('Ver todos los artículos') }} <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </div>
    @endif
</x-app-layout>
