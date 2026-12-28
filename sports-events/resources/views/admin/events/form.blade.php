<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $event->exists ? 'Редактиране на събитие' : 'Добавяне на събитие' }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded bg-white p-6 shadow-sm">
                <form
                    method="POST"
                    enctype="multipart/form-data"
                    action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}"
                    novalidate
                >
                    @csrf

                    @if ($event->exists)
                        @method('PUT')
                    @endif

                    <div>
                        <label for="title" class="block font-medium text-gray-700">Име</label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            value="{{ old('title', $event->title) }}"
                            required
                            class="mt-1 block w-full rounded border-gray-300"
                        >
                        @error('title')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="starts_at" class="block font-medium text-gray-700">Дата и час</label>
                        <input
                            id="starts_at"
                            name="starts_at"
                            type="datetime-local"
                            value="{{ old('starts_at', $event->exists ? $event->starts_at->format('Y-m-d\TH:i') : '') }}"
                            required
                            class="mt-1 block w-full rounded border-gray-300"
                        >
                        @error('starts_at')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="duration_minutes" class="block font-medium text-gray-700">
                            Продължителност в минути
                        </label>
                        <input
                            id="duration_minutes"
                            name="duration_minutes"
                            type="number"
                            min="1"
                            max="1440"
                            value="{{ old('duration_minutes', $event->duration_minutes) }}"
                            required
                            class="mt-1 block w-full rounded border-gray-300"
                        >
                        @error('duration_minutes')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="sport_id" class="block font-medium text-gray-700">Спорт</label>
                        <select
                            id="sport_id"
                            name="sport_id"
                            required
                            class="mt-1 block w-full rounded border-gray-300"
                        >
                            <option value="">Избери спорт</option>
                            @foreach ($sports as $sport)
                                <option
                                    value="{{ $sport->id }}"
                                    @selected(old('sport_id', $event->sport_id) == $sport->id)
                                >
                                    {{ $sport->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('sport_id')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="organizer_id" class="block font-medium text-gray-700">
                            Организатор
                        </label>
                        <select
                            id="organizer_id"
                            name="organizer_id"
                            required
                            class="mt-1 block w-full rounded border-gray-300"
                        >
                            <option value="">Избери организатор</option>
                            @foreach ($organizers as $organizer)
                                <option
                                    value="{{ $organizer->id }}"
                                    @selected(old('organizer_id', $event->organizer_id) == $organizer->id)
                                >
                                    {{ $organizer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('organizer_id')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="description" class="block font-medium text-gray-700">Описание</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="mt-1 block w-full rounded border-gray-300"
                        >{{ old('description', $event->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="image" class="block font-medium text-gray-700">
                            Изображение
                        </label>
                        <input
                            id="image"
                            name="image"
                            type="file"
                            accept=".jpg,.jpeg,.png,.webp"
                            {{ $event->exists ? '' : 'required' }}
                            class="mt-1 block w-full"
                        >
                        <p class="mt-1 text-sm text-gray-600">
                            Разрешени са JPG, PNG и WebP файлове до 2 MB.
                        </p>
                        @error('image')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror

                        @if ($event->image_path)
                            <img
                                src="{{ asset('storage/' . $event->image_path) }}"
                                alt="{{ $event->title }}"
                                class="mt-3 h-40 rounded object-cover"
                            >
                        @endif
                    </div>

                    <div class="mt-5 flex gap-4">
                        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">
                            Запази
                        </button>
                        <a href="{{ route('admin.events.index') }}" class="py-2 text-gray-700">
                            Назад
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>