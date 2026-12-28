<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Спортни събития
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('admin.events.create') }}" class="rounded bg-blue-600 px-4 py-2 text-white">
                    Добави събитие
                </a>
            </div>

            @if (session('success'))
                <p class="mb-4 rounded bg-green-100 p-3 text-green-800">
                    {{ session('success') }}
                </p>
            @endif

            <div class="space-y-3">
                @forelse ($events as $event)
                    <article class="rounded bg-white p-4 shadow-sm">
                        <div class="flex flex-col gap-4 sm:flex-row">
                            @if ($event->image_path)
                                <img
                                    src="{{ asset('storage/' . $event->image_path) }}"
                                    alt="{{ $event->title }}"
                                    class="h-32 w-full rounded object-cover sm:w-48"
                                >
                            @endif

                            <div class="flex-1">
                                <h3 class="font-semibold">{{ $event->title }}</h3>
                                <p class="text-gray-600">Спорт: {{ $event->sport->name }}</p>
                                <p class="text-gray-600">Организатор: {{ $event->organizer->name }}</p>
                                <p class="text-gray-600">
                                    Дата и час: {{ $event->starts_at->format('d.m.Y H:i') }}
                                </p>
                                <p class="text-gray-600">
                                    Продължителност: {{ $event->duration_minutes }} минути
                                </p>
                            </div>

                            <div class="flex gap-3">
                                <a href="{{ route('admin.events.edit', $event) }}" class="text-blue-700">
                                    Редактирай
                                </a>

                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-700">
                                        Изтрий
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="rounded bg-white p-4 text-gray-600">
                        Все още няма добавени събития.
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>