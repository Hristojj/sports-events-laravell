<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Табло
        </h2>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="rounded-2xl bg-slate-900 p-8 text-white shadow-sm">
                <p class="text-sm font-bold tracking-widest text-emerald-300">
                    СПОРТЕН КАЛЕНДАР
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    Здравейте, {{ auth()->user()->name }}!
                </h1>

                <p class="mt-3 max-w-2xl text-slate-200">
                    Разгледайте спортните събития и намерете следващото, в което искате да участвате.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('home') }}" class="rounded-lg bg-emerald-600 px-5 py-3 font-semibold text-white">
                        Разгледай събитията
                    </a>

                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-white px-5 py-3 font-semibold text-white">
                            Администрация
                        </a>
                    @endif
                </div>
            </section>

            <section class="grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Спортни събития</h2>
                    <p class="mt-2 text-slate-600">
                        Търсете по дата, спорт и организатор.
                    </p>
                    <a href="{{ route('home') }}" class="mt-4 inline-block font-semibold text-emerald-700">
                        Отвори календара
                    </a>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">Моят профил</h2>
                    <p class="mt-2 text-slate-600">
                        Прегледайте и редактирайте данните на профила си.
                    </p>
                    <a href="{{ url('/profile') }}" class="mt-4 inline-block font-semibold text-emerald-700">
                        Отвори профила
                    </a>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>