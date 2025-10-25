@extends('layouts.app')

@section('content')
<div class="container">
  <h1>PP-PT-01: Permohonan Lesen Peralatan Tambahan</h1>

  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

  <a class="btn btn-primary mb-3" href="{{ route('pp-pt-01.create') }}">Permohonan Baharu</a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Rujukan</th>
        <th>Status</th>
        <th>Dicipta</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
    @forelse($apps as $a)
      <tr>
        <td>{{ $a->reference_no ?? '—' }}</td>
        <td>{{ $a->status }}</td>
        <td>{{ $a->created_at?->format('d/m/Y H:i') }}</td>
        <td><a class="btn btn-sm btn-outline-primary" href="{{ route('pp-pt-01.edit',$a->id) }}">Buka</a></td>
      </tr>
    @empty
      <tr><td colspan="4" class="text-center">Tiada rekod.</td></tr>
    @endforelse
    </tbody>
  </table>

  {{ $apps->links() }}
</div>
@endsection
