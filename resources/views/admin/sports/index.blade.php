<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Видове спорт
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('admin.sports.create') }}" class="rounded bg-blue-600 px-4 py-2 text-white">
                    Добави спорт
                </a>
            </div>

            @if (session('success'))
                <p class="mb-4 rounded bg-green-100 p-3 text-green-800">
                    {{ session('success') }}
                </p>
            @endif

            @if (session('error'))
                <p class="mb-4 rounded bg-red-100 p-3 text-red-800">
                    {{ session('error') }}
                </p>
            @endif

            <div class="space-y-3">
                @forelse ($sports as $sport)
                    <div class="flex items-center justify-between rounded bg-white p-4 shadow-sm">
                        <div>
                            <h3 class="font-semibold">{{ $sport->name }}</h3>
                            <p class="text-sm text-gray-600">
                                Свързани събития: {{ $sport->events_count }}
                            </p>

                            @if ($sport->description)
                                <p class="mt-2 text-gray-600">{{ $sport->description }}</p>
                            @endif
                        </div>

                        <div class="flex gap-3">
                            <a href="{{ route('admin.sports.edit', $sport) }}" class="text-blue-700">
                                Редактирай
                            </a>

                            <form method="POST" action="{{ route('admin.sports.destroy', $sport) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-700">
                                    Изтрий
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="rounded bg-white p-4 text-gray-600">
                        Все още няма добавени спортове.
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>