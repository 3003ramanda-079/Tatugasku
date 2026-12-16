@extends('layouts.tugasku')
@section('title', 'Kalender Deadline')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="page-title mb-0"><i class="bi bi-calendar-week text-primary me-1"></i> Kalender Deadline</h3>
    <a href="{{ route('tugas.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Tugas</a>
</div>
<div class="card"><div class="card-body"><div id="kalender"></div></div></div>
<div class="small text-muted mt-2">Warna mengikuti mata kuliah. Tugas selesai ditampilkan abu-abu. Klik tugas untuk melihat detail.</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.15/locales/id.global.min.js"></script>
<script>
    new FullCalendar.Calendar(document.getElementById('kalender'), {
        locale: 'id', initialView: 'dayGridMonth', height: 'auto', firstDay: 1,
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,listMonth' },
        buttonText: { today: 'Hari ini', month: 'Bulan', list: 'Daftar' },
        events: '{{ route('kalender.events') }}',
    }).render();
</script>
@endpush
