@props(['title' => null, 'showHeader' => true, 'showFooter' => true, 'mainClass' => null])

@php
    $pageTitle = $title ? $title . ' | ' . config('app.name', 'Manga') : config('app.name', 'Manga');
@endphp

<x-layouts.public :title="$pageTitle" :showHeader="$showHeader" :showFooter="$showFooter" :mainClass="$mainClass">
    {{ $slot }}
</x-layouts.public>
