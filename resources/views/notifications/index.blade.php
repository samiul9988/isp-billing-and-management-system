@extends('layouts.app')

@section('title', 'Notifications - ' . config('app.name', 'ISP Billing'))

@section('content')
<div class="space-y-6" x-data="notificationsIndex">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Notifications</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Stay updated with system alerts</p>
        </div>
        <form action="{{ route('notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="btn-outline btn-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Mark All Read
            </button>
        </form>
    </div>

    <div class="card">
        <div class="divide-y divide-slate-100 dark:divide-slate-700">
            @forelse($notifications ?? [] as $notification)
            <div class="px-6 py-4 flex items-start gap-4 transition-colors {{ $notification->read_at ? '' : 'bg-primary-50/30 dark:bg-primary-900/10' }}">
                <div class="flex-shrink-0 mt-1">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-200 {{ $notification->read_at ? '' : 'text-primary-700 dark:text-primary-300' }}">{{ $notification->title }}</h4>
                        @if(!$notification->read_at)
                            <span class="flex-shrink-0 w-2 h-2 mt-1.5 rounded-full bg-primary-500"></span>
                        @endif
                    </div>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $notification->message }}</p>
                    <p class="text-xs text-slate-400 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                </div>
                @if(!$notification->read_at)
                <form action="{{ route('notifications.read', $notification) }}" method="POST" class="flex-shrink-0">
                    @csrf
                    <button type="submit" class="btn-icon btn-sm bg-slate-100 text-slate-600 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600" title="Mark as read">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </button>
                </form>
                @endif
            </div>
            @empty
            <div class="px-6 py-12 text-center text-slate-500">
                <p>No notifications yet.</p>
            </div>
            @endforelse
        </div>
        @if(isset($notifications) && $notifications->hasPages())
        <div class="card-footer">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
