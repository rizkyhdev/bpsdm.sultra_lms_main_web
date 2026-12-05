@extends('layouts.admin')

@section('title', 'Artikel')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Artikel</li>
@endsection

@section('header-actions')
    <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1" aria-hidden="true"></i> Tulis Artikel
    </a>
@endsection

@section('admin_content')
    {{-- Ringkasan --}}
    <div class="row g-3 mb-3">
        @foreach ([
            ['label' => 'Total Artikel', 'value' => $stats['total'], 'icon' => 'fa-newspaper', 'color' => 'primary'],
            ['label' => 'Terbit', 'value' => $stats['terbit'], 'icon' => 'fa-globe', 'color' => 'success'],
            ['label' => 'Draf', 'value' => $stats['draf'], 'icon' => 'fa-file-pen', 'color' => 'secondary'],
        ] as $card)
            <div class="col-sm-4">
                <div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-{{ $card['color'] }} bg-opacity-10 text-{{ $card['color'] }} d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fas {{ $card['icon'] }}" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div class="h4 fw-bold mb-0">{{ $card['value'] }}</div>
                            <div class="small text-muted">{{ $card['label'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pencarian & filter --}}
    <div class="card shadow-sm border-0 mb-3" style="border-radius: 12px;">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.artikel.index') }}" class="row g-2 align-items-center">
                <div class="col-md">
                    <label for="search" class="visually-hidden">Cari artikel</label>
                    <input type="search" id="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari judul atau ringkasan…">
                </div>
                <div class="col-md-3">
                    <label for="status" class="visually-hidden">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua status</option>
                        <option value="terbit" @selected($status === 'terbit')>Terbit</option>
                        <option value="draf" @selected($status === 'draf')>Draf</option>
                    </select>
                </div>
                <div class="col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary"><i class="fas fa-search me-1" aria-hidden="true"></i>Cari</button>
                    @if ($search !== '' || $status !== '')
                        <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Daftar artikel --}}
    <div class="card shadow-sm border-0" style="border-radius: 12px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 7rem;">Sampul</th>
                        <th scope="col">Judul</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-nowrap">Tanggal Terbit</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $article)
                        @php($statusLabel = $article->statusLabel())
                        <tr>
                            <td>
                                @if ($article->imageUrl())
                                    <img src="{{ $article->imageUrl() }}" alt="" class="rounded" style="width: 96px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width: 96px; height: 60px;">
                                        <i class="fas fa-image" aria-hidden="true"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $article->judul }}</div>
                                <div class="small text-muted">{{ $article->excerpt(110) }}</div>
                                @if ($article->tautan_eksternal)
                                    <div class="small"><i class="fas fa-up-right-from-square me-1" aria-hidden="true"></i>Tautan eksternal</div>
                                @endif
                            </td>
                            <td>
                                <span @class([
                                    'badge',
                                    'bg-success' => $statusLabel === 'Terbit',
                                    'bg-info text-dark' => $statusLabel === 'Terjadwal',
                                    'bg-secondary' => $statusLabel === 'Draf',
                                ])>{{ $statusLabel }}</span>
                            </td>
                            <td class="text-nowrap small">
                                {{ $article->published_at?->translatedFormat('d M Y H:i') ?? '-' }}
                                <div class="text-muted">{{ $article->author?->name }}</div>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    @if ($article->isPublished())
                                        <a href="{{ route('artikel.show', $article) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" title="Lihat di situs">
                                            <i class="fas fa-eye" aria-hidden="true"></i><span class="visually-hidden">Lihat</span>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.artikel.edit', $article) }}" class="btn btn-sm btn-outline-primary" title="Edit artikel">
                                        <i class="fas fa-edit" aria-hidden="true"></i><span class="visually-hidden">Edit</span>
                                    </a>
                                    <form action="{{ route('admin.artikel.destroy', $article) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus artikel ini? Gambar sampulnya juga akan dihapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus artikel">
                                            <i class="fas fa-trash" aria-hidden="true"></i><span class="visually-hidden">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                @if ($search !== '' || $status !== '')
                                    Tidak ada artikel yang cocok dengan pencarian.
                                @else
                                    Belum ada artikel. Klik <strong>Tulis Artikel</strong> untuk menambahkan artikel pertama.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($articles->hasPages())
            <div class="card-body">{{ $articles->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
