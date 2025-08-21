<x-mail::message>
    Dear {{$name}}

    To login please click the button below

    <x-mail::button :url="$url">
        Log in
    </x-mail::button>

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>
