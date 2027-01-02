<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Добавяне на администратор
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('admin.users.store') }}"
                novalidate
                >
                    @csrf

                    <div>
                        <label for="name" class="block font-medium text-gray-700">Име</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            class="mt-1 block w-full rounded border-gray-300"
                        >
                        @error('name')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="email" class="block font-medium text-gray-700">Имейл</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            class="mt-1 block w-full rounded border-gray-300"
                        >
                        @error('email')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="password" class="block font-medium text-gray-700">Парола</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            class="mt-1 block w-full rounded border-gray-300"
                        >
                        @error('password')
                            <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="password_confirmation" class="block font-medium text-gray-700">
                            Повтори паролата
                        </label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            class="mt-1 block w-full rounded border-gray-300"
                        >
                    </div>

                    <div class="mt-5 flex gap-4">
                        <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">
                            Създай администратор
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="py-2 text-gray-700">
                            Назад
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>