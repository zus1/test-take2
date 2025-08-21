<x-mail::message>
    Dear {{$name}}

    Thank you registering, to verify your account please click on the button

    <x-mail::button :url="$url">
        Verify
    </x-mail::button>

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>
