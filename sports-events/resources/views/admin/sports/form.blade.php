<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $sport->exists ? 'Редактиране на спорт' : 'Добавяне на спорт' }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded bg-white p-6 shadow-sm">
                <form method="POST" action="{{ $sport->exists ? route('admin.sports.update', $sport) : route('admin.sports.store') }}"
                novalidate
                >
                    @csrf

                    @if ($sport->exists)
                        @method('PUT')
                    @endif

                    <div>
                        <label for="name" class="block font-medium text-gray-700">
                            Име на спорта
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $sport->name) }}"
                            required
                            class="mt-1 block w-full rounded border-gray-300"
                        >
                        @error('name')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="description" class="block font-medium text-gray-700">
                            Описание
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="mt-1 block w-full rounded border-gray-300"
                        >{{ old('description', $sport->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-5 flex gap-4">
                        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">
                            Запази
                        </button>
                        <a href="{{ route('admin.sports.index') }}" class="py-2 text-gray-700">
                            Назад
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>