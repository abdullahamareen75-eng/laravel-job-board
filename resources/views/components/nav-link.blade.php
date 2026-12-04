
@php
    $current="bg-gray-900 text-white";
    $default="text-gray-300 hover:bg-gray-700 hover:text-white";
@endphp
   <a href="{{ $href }}" class="{{$active ? $current : $default}} rounded-md px-3 py-2 text-sm font-medium" aria-current="page"{{ $attributes }}>
    {{ $slot }}
   </a>
