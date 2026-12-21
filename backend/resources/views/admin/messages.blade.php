@extends('layouts.app')
@section('title', 'meta.admin_messages.title')
@section('header', 'solid')
@section('noindex', '1')

@section('content')
<div class="container-xxl py-5">
    <div class="page-head"><div>{{ t('admin.messages.title', [], 'h1') }}{{ t('admin.messages.text', [], 'p') }}</div></div>
    @forelse($messages as $m)
        <article class="card-lux card-lux-body mb-3 {{ $m->read_at ? 'opacity-75' : '' }}" style="{{ $m->read_at ? '' : 'border-inline-start:3px solid var(--wine)' }}">
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <div>
                    <h2 class="h5 mb-1">{{ $m->subject }}</h2>
                    <div class="small text-muted">{{ $m->name }} · <a href="mailto:{{ $m->email }}">{{ $m->email }}</a>@if($m->phone) · <span dir="ltr">{{ $m->phone }}</span>@endif · {{ locales()[$m->locale]['label'] ?? $m->locale }}</div>
                </div>
                <div class="d-flex gap-2 align-items-start">
                    <small class="text-muted" dir="ltr">{{ $m->created_at->format('Y-m-d H:i') }}</small>
                    <form method="POST" action="{{ route('admin.messages.read', $m) }}">@csrf
                        <button class="btn btn-sm btn-quiet">{{ t($m->read_at ? 'admin.messages.mark_unread' : 'admin.messages.mark_read') }}</button>
                    </form>
                </div>
            </div>
            <p class="mb-0 mt-3" style="white-space:pre-line">{{ $m->message }}</p>
        </article>
    @empty
        <div class="empty-state"><i class="bi bi-envelope-open"></i>{{ t('admin.messages.none', [], 'p') }}</div>
    @endforelse
    <div class="mt-4">{{ $messages->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
