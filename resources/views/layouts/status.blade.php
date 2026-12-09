@if (session('status'))
    <div class="kotak-pesan pesan-sukses">
        <x-icon name="check-circle" />
        <p>{{ session('status') }}</p>
    </div>
@endif
