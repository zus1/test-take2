<x-mail::message>
    Dear {{$name}}

    To reset your password please click on button below

    <x-mail::button :url="$url">
        Reset password
    </x-mail::button>

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>
