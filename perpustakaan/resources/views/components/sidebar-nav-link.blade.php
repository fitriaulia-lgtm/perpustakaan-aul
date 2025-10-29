@props(['active'])
 
 @php
 $classes = ($active ?? false)
             ? 'flex items-center w-full px-4 py-2 text-white bg-indigo-600 rounded-lg transition duration-200 ease-in-out shadow-md'
             : 'flex items-center w-full px-4 py-2 text-gray-300 rounded-lg hover:bg-gray-700 hover:text-white transition duration-200 ease-in-out';
 @endphp
 
 <a {{ $attributes->merge(['class' => $classes]) }}>
     {{ $slot }}
 </a>