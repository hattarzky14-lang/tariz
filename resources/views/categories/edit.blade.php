<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Kategori
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-950/95 shadow-xl shadow-slate-950/40">
                <div class="p-6 text-slate-100">
                    @if ($errors->any())
                        <div class="mb-4 rounded-3xl border border-rose-500/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="name" class="block text-slate-200 text-sm font-semibold mb-2">Nama Kategori:</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="shadow-sm border border-slate-800 rounded-3xl w-full bg-slate-900/90 py-2 px-3 text-slate-100 leading-tight focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/20" required>
                        </div>
                        <button type="submit" class="mr-2 rounded-3xl bg-cyan-500 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-400">Update</button>
                        <a href="{{ route('categories.index') }}" class="rounded-3xl bg-slate-700 px-4 py-2 text-sm font-semibold text-slate-100 hover:bg-slate-600">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>