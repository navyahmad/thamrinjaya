@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="admin-heading">
    <div>
        <span class="eyebrow">RINGKASAN</span>
        <h1>Selamat datang kembali.</h1>
        <p>Enam unit usaha dalam satu ruang kerja.</p>
    </div>
    <div class="admin-heading-actions">
        <a class="button" href="{{ route('admin.companies.create') }}">+ Tambah perusahaan</a>
        <a class="button button-outline" href="{{ route('admin.sites.index') }}">Situs & branding</a>
        <a class="button button-outline" href="{{ route('home') }}" target="_blank" rel="noopener">
            <span>Lihat website</span>
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
        </a>
    </div>
</div>

<div class="stat-grid">
    <div>
        <span>Unit bisnis</span>
        <strong>{{ $companies->count() }}</strong>
        <small>{{ $companies->where('is_active', true)->count() }} aktif di portal</small>
    </div>
    <div>
        <span>Produk & layanan</span>
        <strong>{{ $productCount }}</strong>
        <small>Dalam seluruh katalog</small>
    </div>
    <div>
        <span>Total inquiry</span>
        <strong>{{ $inquiryCount }}</strong>
        <small>Pesan dari pengunjung</small>
    </div>
    <div>
        <span>Belum dibaca</span>
        <strong>{{ $unreadCount }}</strong>
        <a class="stat-link" href="{{ route('admin.inbox.index') }}">Buka inbox</a>
    </div>
</div>

<div class="panel-heading">
    <div>
        <h2>Unit bisnis</h2>
        <p>Kelola profil dan konten. Ubah nomor urutan pada editor untuk mengatur kartu gateway.</p>
    </div>
    <span class="badge">{{ $companies->count() }} UNIT</span>
</div>

<div class="admin-company-grid">
    @foreach($companies as $company)
        <article class="admin-company-card">
            <img src="{{ $company->banner_path ? \App\Actions\Cms\MediaManager::url($company->banner_path) : asset('images/'.$company->illustration.'.svg') }}" alt="" loading="lazy">
            <div class="admin-company-body">
                <div class="admin-card-meta">
                    <span>#{{ $company->sort_order }} · {{ $company->sector }}</span>
                    <span @class(['badge', 'badge-active' => $company->is_active])>{{ $company->is_active ? 'Aktif' : 'Draft' }}</span>
                </div>
                <h3>{{ $company->short_name }}</h3>
                <p>{{ $company->name }}</p>
                <small>{{ $company->products_count }} produk · {{ $company->inquiries_count }} inquiry @if($company->is_demo) · Konten contoh @endif</small>
                <div class="admin-card-actions">
                    <a href="{{ route('admin.companies.edit', $company) }}" class="text-link">
                        <span>Kelola perusahaan</span>
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    @if(!$company->is_active)
                        <form method="POST" action="{{ route('admin.companies.destroy', $company) }}" data-confirm="Hapus permanen unit bisnis {{ $company->short_name }} beserta seluruh situs dan kontennya? Tindakan ini tidak dapat dibatalkan.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="danger-link">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        </article>
    @endforeach
</div>

<div class="panel-heading">
    <h2>Pesan terbaru</h2>
    <a class="text-link" href="{{ route('admin.inbox.index') }}">Semua pesan</a>
</div>

<div class="panel">
    @forelse($recentInquiries as $inquiry)
        <a class="inbox-row" href="{{ route('admin.inbox.show', $inquiry) }}">
            <span>
                <strong>{{ $inquiry->subject }}</strong>
                <small>{{ $inquiry->name }} · {{ $inquiry->company->short_name }}</small>
            </span>
            <span class="inbox-date">{{ $inquiry->created_at->format('d M Y') }}</span>
        </a>
    @empty
        <div class="empty-state">
            <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            <h3>Belum ada pesan masuk.</h3>
            <p>Pesan dari formulir kontak akan muncul di sini.</p>
        </div>
    @endforelse
</div>
@endsection