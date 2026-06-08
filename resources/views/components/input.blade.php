@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-engis-500 focus:ring-engis-500 rounded-xl shadow-sm']) !!}>
