@php $user = auth()->user(); @endphp
<div class="px-8 py-6 border-b side-divider">
    <a href="{{ route('welcome') }}" class="wordmark-theme inline-flex text-2xl font-black tracking-tighter">
        BIG-<span class="wordmark-accent">DAD</span>
    </a>
</div>
@if ($user)
    <div class="px-4 pt-4">
        <a href="{{ route('profile.show') }}" class="side-link !normal-case !tracking-normal">
            @if ($user->primaryPhoto)
                <img src="{{ $user->primaryPhoto->url }}" alt="" class="w-11 h-11 rounded-xl object-cover">
            @else
                <span class="w-11 h-11 rounded-xl flex items-center justify-center text-white font-black text-lg"
                    style="background: var(--theme-gradient);">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            @endif
            <span class="min-w-0 truncate text-sm font-black">{{ $user->name }}</span>
        </a>
    </div>
@endif
