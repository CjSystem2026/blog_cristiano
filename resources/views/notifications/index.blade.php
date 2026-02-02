<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tus Notificaciones') }}
        </h2>
    </x-slot>

    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="divide-y divide-gray-100">
                @forelse($notifications as $notification)
                    <a href="{{ route('notifications.show', $notification) }}" 
                       class="block p-4 hover:bg-gray-50 transition duration-150 ease-in-out {{ $notification->read_at ? 'opacity-60' : 'bg-indigo-50/30' }}">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                @if($notification->data['type'] === 'post')
                                    <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l4 4v10a2 2 0 01-2 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2v6h6"></path></svg>
                                    </div>
                                @else
                                    <div class="h-10 w-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $notification->data['message'] }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                            @if(!$notification->read_at)
                                <div class="flex-shrink-0">
                                    <span class="h-2 w-2 rounded-full bg-indigo-600 block"></span>
                                </div>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center text-gray-500 italic">
                        {{ __('No tienes notificaciones por el momento.') }}
                    </div>
                @endforelse
            </div>
            @if($notifications->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
