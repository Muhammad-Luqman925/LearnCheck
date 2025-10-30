@props(['user', 'size' => 112])

<img 
    src="{{ $user->avatar 
        ? asset('storage/avatars/' . $user->avatar) 
        : 'https://api.dicebear.com/7.x/fun-emoji/svg?seed=' . urlencode($user->name) }}"
    alt="Avatar {{ $user->name }}"
    class="rounded-full border-4 border-white object-cover shadow-md"
    style="width: {{ $size }}px; height: {{ $size }}px;">
