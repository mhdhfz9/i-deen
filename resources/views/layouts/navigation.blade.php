<nav class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-3xl flex-wrap items-center justify-between gap-3 px-4 py-3">
        <a href="{{ route('events.index') }}" class="text-lg font-semibold text-slate-900">{{ config('app.name', 'i-Deen') }}</a>
        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">
            <a href="{{ route('events.index') }}" class="text-slate-600 hover:text-slate-900 @if(request()->routeIs('events.index')) font-medium text-slate-900 @endif">{{ __('Events') }}</a>
            <a href="{{ route('events.create') }}" class="text-slate-600 hover:text-slate-900 @if(request()->routeIs('events.create')) font-medium text-slate-900 @endif">{{ __('Add event') }}</a>
            <a href="{{ route('profile.edit') }}" class="text-slate-600 hover:text-slate-900 @if(request()->routeIs('profile.*')) font-medium text-slate-900 @endif">{{ __('Profile') }}</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-slate-600 hover:text-slate-900">{{ __('Log out') }}</button>
            </form>
        </div>
    </div>
</nav>
