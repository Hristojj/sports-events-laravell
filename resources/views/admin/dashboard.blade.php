<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Административен панел
        </h2>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-bold tracking-widest text-emerald-700">
                УПРАВЛЕНИЕ НА СИСТЕМАТА
            </p>

            <h1 class="mt-2 text-3xl font-bold text-slate-900">
                Здравейте, {{ auth()->user()->name }}!
            </h1>

            <p class="mt-3 text-slate-600">
                Изберете какво искате да управлявате.
            </p>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <a href="{{ route('admin.events.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <h2 class="text-xl font-bold text-slate-900">Събития</h2>
                    <p class="mt-2 text-slate-600">Добавяне, редактиране и изтриване на спортни събития.</p>
                </a>

                <a href="{{ route('admin.sports.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <h2 class="text-xl font-bold text-slate-900">Спортове</h2>
                    <p class="mt-2 text-slate-600">Управление на видовете спорт.</p>
                </a>

                <a href="{{ route('admin.organizers.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <h2 class="text-xl font-bold text-slate-900">Организатори</h2>
                    <p class="mt-2 text-slate-600">Управление на организаторите на събития.</p>
                </a>

                <a href="{{ route('admin.users.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <h2 class="text-xl font-bold text-slate-900">Администратори</h2>
                    <p class="mt-2 text-slate-600">Добавяне на нови администраторски профили.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>