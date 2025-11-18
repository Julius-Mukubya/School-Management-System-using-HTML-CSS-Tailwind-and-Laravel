@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'rounded-md shadow-sm border-gray-300 focus:border-[#d4b894] focus:ring focus:ring-[#d4b894] focus:ring-opacity-50']) !!}>
