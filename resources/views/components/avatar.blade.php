{{--
    User avatar: the profile photo, or the first letter of the name when there is no photo.
    Usage: <x-avatar :user="$user" class="h-10 w-10 text-sm" />
           <x-avatar :user="$user" light class="h-20 w-20 text-3xl" />   (white circle, for dark backgrounds)
--}}
@props(['user', 'light' => false])

@if ($user->avatar_url)
    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
         {{ $attributes->merge(['class' => 'shrink-0 rounded-full object-cover']) }}>
@else
    <span {{ $attributes->merge(['class' => 'flex shrink-0 items-center justify-center rounded-full font-bold '.($light ? 'bg-white text-forest' : 'bg-forest text-white')]) }}>
        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
    </span>
@endif