@extends('layouts.app')
@section('title', 'home')
@section('content')

    @if ($feedItems->isEmpty())
        <p class="mt-3">Post မရှိသေးပါ</p>
    @else
        @foreach ($feedItems as $item)
            @if ($item->feed_type === 'share')
                @php
                    $originalPost = $item->post;
                    $collapseId = 'comments-share-' . $item->id;
                @endphp

                <div class="card mt-3">
                    <div class="card-body position-relative">
                        {{-- Share လုပ်သူ Header --}}
                        <div class="d-flex gap-2 align-items-center">
                            <div class="avatar">{{ strtoupper(substr($item->user->name ?? 'U', 0, 1)) }}</div>
                            <div class="d-flex flex-column">
                                <span>
                                    <strong>{{ $item->user->name ?? 'User' }}</strong>
                                    <small class="text-muted ms-1">shared a post</small>
                                </span>
                                <small class="text-muted">{{ optional($item->created_at)->diffForHumans() }}</small>
                            </div>
                        </div>

                        {{-- Share caption --}}
                        @if ($item->body)
                            <p class="mt-2 mb-2">{{ $item->body }}</p>
                        @endif

                        {{-- မူလ Post Box --}}
                        @if ($originalPost)
                            <div class="border rounded-3 p-3 mt-2 mb-2 bg-light">
                                <div class="d-flex gap-2 align-items-center mb-2">
                                    <div class="avatar">{{ strtoupper(substr($originalPost->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div class="d-flex flex-column">
                                        <strong class="small">{{ $originalPost->user->name ?? 'User' }}</strong>
                                        <small class="text-muted" style="font-size: 11px;">
                                            {{ optional($originalPost->created_at)->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>

                                @if ($originalPost->body)
                                    <p class="mb-2 small">{{ $originalPost->body }}</p>
                                @endif

                                @if ($originalPost->image)
                                    <div class="mt-2 rounded-3 d-flex justify-content-center"
                                        style="background: #f1f3f5; padding: 8px;">
                                        <img src="{{ asset('upload/' . $originalPost->image) }}" class="rounded-2"
                                            style="width: 100%; max-width: 460px; max-height: 460px; object-fit: contain; display: block;"
                                            alt="Shared post image">
                                    </div>
                                @endif
                            </div>

                            {{-- Like & Comment Count --}}
                            <div class="d-flex justify-content-between text-muted small mt-2">
                                <div class="d-flex gap-2 align-items-center">
                                    <i class="bi bi-hand-thumbs-up"></i>
                                    <span>{{ $originalPost->like->count() }}</span>
                                </div>
                                <div class="d-flex gap-2 align-items-center">
                                    <i class="bi bi-chat"></i>
                                    <span>{{ $originalPost->comments->count() }}</span>
                                </div>
                            </div>

                            <hr class="my-2">

                            {{-- Like / Comment / Share Buttons --}}
                            <div class="d-flex justify-content-between">
                                <form action="{{ route('posts.like', $originalPost) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-sm {{ $originalPost->isLikeBy(auth()->user()) ? 'text-primary fw-semibold' : 'text-dark' }}">
                                        <i
                                            class="bi bi-hand-thumbs-up{{ $originalPost->isLikeBy(auth()->user()) ? '-fill' : '' }}"></i>
                                        Like
                                    </button>
                                </form>

                                <button type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                                    class="btn btn-sm text-dark">
                                    <i class="bi bi-chat"></i> Comment
                                </button>

                                <a href="{{ route('posts.share.form', $originalPost->id) }}" class="btn btn-sm text-dark">
                                    <i class="bi bi-share"></i> Share
                                </a>
                            </div>

                            {{-- Comments Section --}}
                            <div id="{{ $collapseId }}"
                                class="collapse {{ optional($originalPost->comments)->count() ? 'show' : '' }}">
                                <form action="{{ route('comments.store', $originalPost->id) }}" method="POST"
                                    class="d-flex gap-2 mt-3">
                                    @csrf
                                    <input type="text" name="comment" class="form-control form-control-sm rounded-pill"
                                        placeholder="Write a Comment ...">
                                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Send</button>
                                </form>

                                @foreach ($originalPost->comments ?? [] as $c)
                                    @php
                                        $commentUserName = $c->user->name ?? 'User';
                                        $commentAvatar = $c->user->avatar ?? null;
                                    @endphp

                                    <div class="d-flex justify-content-between align-items-start mt-2">
                                        <div class="d-flex align-items-start gap-2 flex-grow-1">
                                            @if (!empty($commentAvatar))
                                                <img src="{{ asset('/upload/' . $commentAvatar) }}"
                                                    alt="{{ $commentUserName }}" class="rounded-circle flex-shrink-0"
                                                    style="width: 28px; height: 28px; object-fit: cover;">
                                            @else
                                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0 fw-semibold"
                                                    style="width: 28px; height: 28px; font-size: 12px;">
                                                    {{ strtoupper(mb_substr($commentUserName, 0, 1)) }}
                                                </div>
                                            @endif

                                            <div class="p-2 bg-light rounded small flex-grow-1">
                                                <div class="d-flex align-items-center">
                                                    <span class="fw-bold">{{ $commentUserName }}</span>
                                                    <span class="text-muted ms-2" style="font-size: 11px;">
                                                        {{ optional($c->created_at)->diffForHumans() }}
                                                    </span>
                                                </div>
                                                <div class="mt-1">{{ $c->body }}</div>
                                            </div>
                                        </div>

                                        @if (auth()->id() === $originalPost->user_id || auth()->id() === $c->user_id)
                                            <form action="{{ route('comments.delete', $c) }}" method="POST"
                                                class="ms-1">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm text-danger">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="border rounded-3 p-3 mt-2 bg-light text-muted small">
                                မူလ Post ကို ဖျက်လိုက်ပါပြီ။
                            </div>
                        @endif
                    </div>
                </div>
            @else
                @php
                    $p = $item;
                    $collapseId = 'comments-post-' . $p->id;
                @endphp

                <div class="card mt-3">
                    <div class="card-body position-relative">
                        @if (auth()->id() === $p->user_id)
                            <div class="dropdown position-absolute top-0 end-0 mt-2 me-2">
                                <button class="btn btn-sm text-muted" type="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('posts.edit', $p->id) }}">
                                            <i class="bi bi-pencil me-2"></i>Edit
                                        </a>
                                    </li>
                                    <li>
                                        <form action="{{ route('posts.destroy', $p) }}" method="POST"
                                            onsubmit="return confirm('ဒီ Post ကို ဖျက်မှာ သေချာပါသလား?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-trash me-2"></i>Delete
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endif

                        <div class="d-flex gap-2 align-items-center">
                            <div class="avatar">{{ strtoupper(substr($p->user->name ?? 'U', 0, 1)) }}</div>
                            <div class="d-flex flex-column">
                                <strong>{{ $p->user->name ?? 'User' }}</strong>
                                <small class="text-muted">{{ optional($p->created_at)->diffForHumans() }}</small>
                            </div>
                        </div>

                        @if ($p->body)
                            <p class="mt-2 mb-2">{{ $p->body }}</p>
                        @endif

                        @if ($p->image)
                            <div class="mt-2 mb-2 rounded-3 d-flex justify-content-center"
                                style="background: #f1f3f5; padding: 8px;">
                                <img src="{{ asset('upload/' . $p->image) }}" class="rounded-2"
                                    style="width: 100%; max-width: 480px; max-height: 480px; object-fit: contain; display: block;"
                                    alt="Post image">
                            </div>
                        @endif

                        <div class="d-flex justify-content-between text-muted small mt-2">
                            <div class="d-flex gap-2 align-items-center">
                                <i class="bi bi-hand-thumbs-up"></i>
                                <span>{{ $p->like->count() }}</span>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                <i class="bi bi-chat"></i>
                                <span>{{ $p->comments->count() }}</span>
                            </div>
                        </div>

                        <hr class="my-2">

                        <div class="d-flex justify-content-between">
                            <form action="{{ route('posts.like', $p) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="btn btn-sm {{ $p->isLikeBy(auth()->user()) ? 'text-primary fw-semibold' : 'text-dark' }}">
                                    <i class="bi bi-hand-thumbs-up{{ $p->isLikeBy(auth()->user()) ? '-fill' : '' }}"></i>
                                    Like
                                </button>
                            </form>

                            <button type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                                class="btn btn-sm text-dark">
                                <i class="bi bi-chat"></i> Comment
                            </button>

                            <a href="{{ route('posts.share.form', $p->id) }}" class="btn btn-sm text-dark">
                                <i class="bi bi-share"></i> Share
                            </a>
                        </div>

                        <div id="{{ $collapseId }}"
                            class="collapse {{ optional($p->comments)->count() ? 'show' : '' }}">
                            <form action="{{ route('comments.store', $p->id) }}" method="POST"
                                class="d-flex gap-2 mt-3">
                                @csrf
                                <input type="text" name="comment" class="form-control form-control-sm rounded-pill"
                                    placeholder="Write a Comment ...">
                                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Send</button>
                            </form>

                            @foreach ($p->comments ?? [] as $c)
                                @php
                                    $commentUserName = $c->user->name ?? 'User';
                                    $commentAvatar = $c->user->avatar ?? null;
                                @endphp

                                <div class="d-flex justify-content-between align-items-start mt-2">
                                    <div class="d-flex align-items-start gap-2 flex-grow-1">
                                        @if (!empty($commentAvatar))
                                            <img src="{{ asset('/upload/' . $commentAvatar) }}"
                                                alt="{{ $commentUserName }}" class="rounded-circle flex-shrink-0"
                                                style="width: 28px; height: 28px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0 fw-semibold"
                                                style="width: 28px; height: 28px; font-size: 12px;">
                                                {{ strtoupper(mb_substr($commentUserName, 0, 1)) }}
                                            </div>
                                        @endif

                                        <div class="p-2 bg-light rounded small flex-grow-1">
                                            <div class="d-flex align-items-center">
                                                <span class="fw-bold">{{ $commentUserName }}</span>
                                                <span class="text-muted ms-2" style="font-size: 11px;">
                                                    {{ optional($c->created_at)->diffForHumans() }}
                                                </span>
                                            </div>
                                            <div class="mt-1">{{ $c->body }}</div>
                                        </div>
                                    </div>

                                    @if (auth()->id() === $p->user_id || auth()->id() === $c->user_id)
                                        <form action="{{ route('comments.delete', $c) }}" method="POST" class="ms-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm text-danger">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endif

@endsection
