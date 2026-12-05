@props([
    'user' => null,
    'size' => 'w-12 h-12 text-sm',
    'ring' => 'border-2 border-[#C4F135]',
    'bg' => 'bg-[#192838] text-[#C4F135]',
])

<div {{ $attributes->merge(['class' => "{$size} {$ring} {$bg} rounded-full overflow-hidden font-bold flex items-center justify-center shrink-0 select-none"]) }}>
  @if ($user?->avatar_url)
    <img
      src="{{ $user->avatar_url }}"
      alt="{{ $user->name }}"
      class="w-full h-full object-cover object-center"
    />
  @else
    <span>{{ $user?->initials ?? 'U' }}</span>
  @endif
</div>