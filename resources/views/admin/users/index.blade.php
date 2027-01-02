<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Администратори
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('admin.users.create') }}" class="rounded bg-blue-600 px-4 py-2 text-white">
                    Добави администратор
                </a>
            </div>

            @if (session('success'))
                <p class="mb-4 rounded bg-green-100 p-3 text-green-800">
                    {{ session('success') }}
                </p>
            @endif

            <div class="space-y-3">
                @forelse ($users as $user)
                    <div class="rounded bg-white p-4 shadow-sm">
                        <h3 class="font-semibold">{{ $user->name }}</h3>
                        <p class="text-gray-600">{{ $user->email }}</p>
                    </div>
                @empty
                    <p class="rounded bg-white p-4 text-gray-600">
                        Няма добавени администратори.
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>