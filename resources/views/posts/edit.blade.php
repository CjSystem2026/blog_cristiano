<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Artículo') }}
        </h2>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <form method="POST" action="{{ route('posts.update', $post) }}" 
              x-data="{ 
                content: {{ json_encode($post->content) }}, 
                tab: 'edit',
                get preview() { 
                    return marked.parse(this.content); 
                }
              }" 
              class="space-y-6">
            @csrf
            @method('PATCH')

            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">
                <!-- Título -->
                <div>
                    <x-input-label for="title" :value="__('Título del Artículo')" />
                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $post->title)" required autofocus />
                    <x-input-error class="mt-2" :messages="$errors->get('title')" />
                </div>

                <!-- Estado -->
                <div>
                    <x-input-label for="status" :value="__('Estado')" />
                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>{{ __('Borrador') }}</option>
                        <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>{{ __('Publicado') }}</option>
                        <option value="archived" {{ old('status', $post->status) == 'archived' ? 'selected' : '' }}>{{ __('Archivado') }}</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('status')" />
                </div>

                <!-- Editor / Preview Tabs (Mobile First) -->
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8">
                        <button type="button" 
                                @click="tab = 'edit'"
                                :class="tab === 'edit' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            {{ __('Editor') }}
                        </button>
                        <button type="button" 
                                @click="tab = 'preview'"
                                :class="tab === 'preview' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            {{ __('Vista Previa') }}
                        </button>
                    </nav>
                </div>

                <!-- Contenido -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Textarea Editor -->
                    <div :class="tab === 'edit' ? 'block' : 'hidden lg:block'">
                        <x-input-label for="content" :value="__('Contenido (Markdown)')" />
                        <textarea id="content" name="content" x-model="content"
                                  class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm h-96 font-mono text-sm"
                                  placeholder="Escribe tu mensaje cristiano aquí... Usa Markdown para dar formato."
                                  required></textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('content')" />
                    </div>

                    <!-- Preview Area -->
                    <div :class="tab === 'preview' ? 'block' : 'hidden lg:block'" class="bg-gray-50 rounded-md p-4 h-96 overflow-y-auto border border-gray-200">
                        <div class="prose prose-sm sm:prose-indigo max-w-none" x-html="preview"></div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <x-primary-button>{{ __('Actualizar Artículo') }}</x-primary-button>
                <a href="{{ route('posts.show', $post) }}" class="text-sm text-gray-600 hover:underline">{{ __('Cancelar') }}</a>
            </div>
        </form>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    @endpush
</x-app-layout>
