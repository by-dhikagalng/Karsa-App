<div class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
        <a href="{{ route('events.index') }}" class="text-2xl font-bold text-karsa-700">Karsa</a>

        <div class="flex items-center gap-4">
            <span class="text-sm text-slate-600">Login sebagai: {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="cursor-pointer rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Logout
                </button>
            </form>
        </div>
    </div>
</div>