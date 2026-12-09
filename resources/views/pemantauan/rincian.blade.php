{{-- isi detail proyek, dipakai halaman pemantauan dan proyek saya --}}
<div class="grid-detail" style="grid-template-columns: 1fr 340px;">
    <section class="kartu kartu-angka">
        <div class="baris-antara">
            <h2 style="font-size: 18px;">Timeline progres</h2>
            <span class="teks-kecil teks-redup">Terbaru di atas</span>
        </div>
        <div class="baris-antara teks-kecil tebal jarak-atas">
            <span>Progres keseluruhan</span><span>{{ $project->progress_percentage }}%</span>
        </div>
        <div class="bar-progres">
            <div style="width: {{ $project->progress_percentage }}%"></div>
        </div>

        <ol class="garis-waktu jarak-atas-besar">
            @forelse ($project->progressUpdates as $pembaruan)
                <li style="margin-bottom: 16px;">
                    <div class="tebal">{{ $pembaruan->percentage }}% · {{ $pembaruan->stage }}</div>
                    <div class="teks-kecil teks-redup">{{ $pembaruan->created_at->translatedFormat('d M Y, H:i') }}</div>
                    @if ($pembaruan->note)
                        <p style="margin-top: 4px; white-space: pre-line;">{{ $pembaruan->note }}</p>
                    @endif
                    <div class="baris" style="gap: 8px; flex-wrap: wrap; margin-top: 8px;">
                        @foreach ($pembaruan->attachments as $lampiran)
                            @if ($lampiran->attachment_type == 'file')
                                <a href="{{ route('lampiran.unduh', $lampiran) }}" class="tombol tombol-kecil">{{ $lampiran->original_name }}</a>
                            @else
                                <a href="{{ $lampiran->url_or_path }}" target="_blank" rel="noopener" class="tombol tombol-kecil">Tautan hasil</a>
                            @endif
                        @endforeach
                    </div>
                </li>
            @empty
                <li class="teks-redup">Belum ada pembaruan progres.</li>
            @endforelse
        </ol>
    </section>

    <div class="tumpuk">
        <section class="kartu kartu-angka latar-kuning-muda" style="color: var(--tinta);">
            <h2 style="font-size: 18px;">Ketentuan revisi yang disepakati</h2>
            <p class="teks-kecil tebal" style="margin-top: 8px; white-space: pre-line;">{{ $project->order->consultation?->revision_terms ?? 'Belum ada ketentuan revisi.' }}</p>
            <p class="teks-kecil teks-redup" style="margin-top: 8px;">Dicatat Owner saat konsultasi. Hanya-baca.</p>
        </section>

        <section class="kartu kartu-angka">
            <h2 style="font-size: 18px;">Ringkasan</h2>
            <dl class="daftar-detail daftar-detail-rapat" style="grid-template-columns: 100px 1fr;">
                <dt>Layanan</dt><dd>{{ $project->order->service->name }}</dd>
                <dt>Customer</dt><dd>{{ $project->order->contact_name }}</dd>
                <dt>Desainer</dt><dd>{{ $project->designer?->name ?? 'Belum ditugaskan' }}</dd>
                <dt>Tenggat</dt>
                <dd>
                    {{ $project->deadline->translatedFormat('d M Y') }}
                    @if ($project->sisaHari() < 0 && $project->status->code != 'selesai')
                        · <span class="tebal teks-merah">terlambat {{ abs($project->sisaHari()) }} hari</span>
                    @endif
                </dd>
            </dl>
        </section>

        <section class="kartu kartu-angka">
            <h2 style="font-size: 18px;">Brief dan referensi</h2>
            <p class="teks-kecil" style="margin-top: 8px; white-space: pre-line;">{{ $project->order->description }}</p>
            @if ($project->order->consultation?->notes)
                <p class="teks-kecil tebal jarak-atas">Lingkup yang disepakati</p>
                <p class="teks-kecil" style="white-space: pre-line;">{{ $project->order->consultation->notes }}</p>
            @endif
            @php $order = $project->order; @endphp
            @include('pesanan.referensi')
        </section>

        <section class="kartu kartu-angka">
            <h2 style="font-size: 18px;">Riwayat penugasan</h2>
            <ol class="garis-waktu">
                @forelse ($project->assignments->sortByDesc('assigned_at') as $penugasan)
                    {{-- penugasan awal bulatan hijau, pemindahan bulatan kuning --}}
                    <li class="{{ $penugasan->assignment_type == 'initial' ? '' : 'kuning' }}">
                        <div class="tebal">{{ $penugasan->assignment_type == 'initial' ? 'Penugasan awal' : 'Dipindahkan' }}: {{ $penugasan->designer->name }}</div>
                        <div class="teks-kecil teks-redup">{{ $penugasan->assigned_at->translatedFormat('d M Y') }}</div>
                        @if ($penugasan->note)
                            <p style="margin-top: 4px;">{{ $penugasan->note }}</p>
                        @endif
                    </li>
                @empty
                    <li class="teks-redup">Belum ditugaskan.</li>
                @endforelse
            </ol>
        </section>
    </div>
</div>
