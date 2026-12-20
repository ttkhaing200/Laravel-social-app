@props(['user', 'size' => 36])

@php
    $name = $user->name ?? 'User';
    $avatar = $user->avatar ?? null;
    $initial = mb_strtoupper(mb_substr(trim($name), 0, 1, 'UTF-8'), 'UTF-8') ?: 'U';

    $avatarUrl = $avatar
        ? (\Illuminate\Support\Str::startsWith($avatar, ['http://', 'https://'])
            ? $avatar
            : asset('storage/' . ltrim($avatar, '/')))
        : null;
@endphp

@if ($avatarUrl)
    <img src="{{ $avatarUrl }}" alt="{{ $name }}" class="rounded-circle flex-shrink-0 border"
        style="width: {{ $size }}px; height: {{ $size }}px; object-fit: cover;"
        onerror="this.style.display='none'; if (this.nextElementSibling) this.nextElementSibling.style.display='inline-flex';">
    <div class="rounded-circle bg-primary text-white fw-semibold align-items-center justify-content-center flex-shrink-0 user-select-none"
        style="width: {{ $size }}px; height: {{ $size }}px; font-size: {{ max(11, (int) ($size * 0.42)) }}px; display: none;">
        {{ $initial }}
    </div>
@else
    <div class="rounded-circle bg-primary text-white fw-semibold d-inline-flex align-items-center justify-content-center flex-shrink-0 user-select-none"
        style="width: {{ $size }}px; height: {{ $size }}px; font-size: {{ max(11, (int) ($size * 0.42)) }}px;">
        {{ $initial }}
    </div>
@endif
