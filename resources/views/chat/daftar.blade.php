{{-- daftar chat proyek milik user yang login --}}
<aside class="daftar-chat">
    <div class="daftar-chat-judul">
        <h2 style="font-size: 18px;">Chat Proyek</h2>
    </div>
    @forelse ($daftarChat as $peserta)
        @php
            $proyekChat = $peserta->chat->project;
            $belumDibaca = $peserta->jumlahBelumDibaca();
            $dipilih = isset($chat) && $chat->id == $peserta->chat->id;
        @endphp
        <a href="{{ route('chat.show', $peserta->chat) }}" class="item-chat {{ $dipilih ? 'aktif' : '' }}">
            <div class="baris" style="gap: 8px;">
                <span class="kode">{{ $proyekChat->order->order_code }}</span>
                @if ($proyekChat->status->code == 'selesai')
                    <span class="lencana lencana-hijau">Selesai</span>
                @endif
                @if ($belumDibaca > 0)
                    <span class="jumlah-belum-dibaca">{{ $belumDibaca }}</span>
                @endif
            </div>
            <div class="tebal">{{ $proyekChat->order->title }}</div>
            <div class="teks-kecil teks-redup">{{ $proyekChat->order->service->name }}</div>
        </a>
    @empty
        <p class="teks-kecil teks-redup" style="padding: 24px 16px;">Belum ada chat. Chat dibuka otomatis setelah proyek ditugaskan ke desainer.</p>
    @endforelse
</aside>
