@extends('layouts.backend')

@section('content')
<div class="page-content">
    <div class="container-xxl">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="d-flex card-header justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title mb-0">Unit List</h4>
                        </div>
                        <a href="{{ route('ingredient-units.create') }}" class="btn btn-primary">+ Create Unit</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0 table-hover table-centered">
                                <thead class="bg-light-subtle">
                                    <tr>
                                        <th>NO.</th>
                                        <th>Unit Name</th>
                                        <th>Description</th>
                                        <th>Action</th>
                                        <th>Created By / Date & Time</th>
                                        <th>Updated By / Date & Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($units as $index => $unit)
                                    <tr>
                                        <td>{{ ($units->currentPage()-1) * $units->perPage() + $index + 1 }}</td>
                                        <td>{{ $unit->name }}</td>
                                        <td>{{ $unit->description ?? '-' }}</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('ingredient-units.edit', $unit) }}" class="btn btn-soft-primary btn-sm"><iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon></a>
                                                <form action="{{ route('ingredient-units.destroy', $unit) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this unit?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-soft-danger btn-sm"><iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="align-middle fs-18"></iconify-icon></button>
                                                </form>
                                            </div>
                                        </td>
                                        <td>{{ optional($unit->created_at)->format('j F y - g:i A') }}</td>
                                        <td>{{ optional($unit->updated_at)->format('j F y - g:i A') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">No units found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer border-top">
                        <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-end mb-0">
                                {{ $units->links() }}
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


