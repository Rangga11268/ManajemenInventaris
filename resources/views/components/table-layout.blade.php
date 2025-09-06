@props(['thead', 'tbody'])

<div class="table-container">
    <table class="table">
        <thead>
            {{ $thead }}
        </thead>
        <tbody>
            {{ $tbody }}
        </tbody>
    </table>

    {{ $slot }}
</div>
