<x-layout>
    <x-slot:heading>
        Home Page
    </x-slot:heading>

@foreach ($blogs as $blog)
        <li> {{$blog['title']}}</li>
        <li>  And so this is The Tea {{$blog['description'] }}</li>
    @endforeach
</x-layout>
