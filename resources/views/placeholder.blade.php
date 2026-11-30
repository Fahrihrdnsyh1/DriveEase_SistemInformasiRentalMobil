@extends('layouts.app')

@section('title', $title)
@section('page-title', $title)
@section('page-subtitle', 'Halaman Placeholder Berproteksi Middleware RBAC')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center space-y-5">
    <div class="w-14 h-14 mx-auto rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
        </svg>
    </div>

    <div class="space-y-2">
        <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold">
            Modul Segera Hadir di {{ $targetProgress }}
        </span>
        <h2 class="text-2xl font-bold text-slate-900">{{ $moduleName }}</h2>
        <p class="text-sm text-slate-600 leading-relaxed max-w-lg mx-auto">
            {{ $description }}
        </p>
    </div>

    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-left max-w-md mx-auto space-y-1.5">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-800">Status Verifikasi Middleware RBAC</p>
        <p class="text-xs text-emerald-700">
            Akses <strong>DIIZINKAN</strong> untuk role <strong>{{ auth()->user()->role?->name }}</strong>.
        </p>
        <p class="text-xs text-emerald-700">
            Middleware route: <code class="px-1.5 py-0.5 rounded bg-white border border-emerald-300 font-mono text-emerald-800">permission:{{ $requiredPermission }}</code>
        </p>
    </div>
</div>
@endsection
