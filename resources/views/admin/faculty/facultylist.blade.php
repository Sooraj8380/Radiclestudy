@extends('admin.layout')

@section('content')
<div class="content">
    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-4 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1"><i class="ti ti-user-check me-2 text-primary"></i>Faculty Management</h4>
            <p class="text-muted fs-13 mb-0">Create, manage, and assign faculty members with login credentials.</p>
        </div>
        <div>
            <!-- Add Faculty Button (Navigates to Create Blade Page) -->
            <a href="{{ route('admin.faculty.create') }}" class="btn btn-primary btn-md d-inline-flex align-items-center fw-semibold">
                <i class="ti ti-user-plus me-1 fs-18"></i> Add New Faculty
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ti ti-circle-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center mb-1">
                <i class="ti ti-alert-circle fs-20 me-2"></i>
                <strong>Please correct the following validation errors:</strong>
            </div>
            <ul class="mb-0 ps-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Faculty List Card -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex align-items-center justify-content-between py-3 border-bottom flex-wrap gap-2">
            <h5 class="card-title mb-0 fw-bold text-dark d-flex align-items-center">
                <i class="ti ti-list me-2 text-primary"></i> Faculty Directory
            </h5>
            <!-- Live Search Input -->
            <div class="d-flex align-items-center gap-2">
                <div class="input-group input-group-sm" style="max-width: 320px;">
                    <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                    <input type="text" 
                           id="live-search-input" 
                           class="form-control border-start-0 ps-0" 
                           placeholder="Search code, name, email, phone..." 
                           value="{{ request('search') }}" 
                           autocomplete="off">
                    <button class="btn btn-outline-secondary border-start-0" type="button" id="clear-search-btn" title="Clear Search" style="display: none;">
                        <i class="ti ti-x fs-12"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0" id="faculty-table-container">
            @include('admin.faculty.partials.table_content')
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- DELETE CONFIRMATION MODALS                 -->
<!-- ========================================== -->
@foreach ($faculties as $faculty)
    <div class="modal fade text-start" id="deleteFacultyModal{{ $faculty->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title text-white fs-16">
                        <i class="ti ti-alert-triangle me-1"></i> Confirm Delete Faculty
                    </h5>
                    <button type="button" class="btn-close-grey" data-bs-dismiss="modal" aria-label="Close"><i class="ti ti-x"></i></button>
                </div>
                <form action="{{ route('admin.faculty.destroy', $faculty->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body p-4 text-center">
                        <i class="ti ti-user-x text-danger fs-48 mb-3 d-block"></i>
                        <h6 class="fw-bold text-dark mb-2">Are you sure you want to delete this Faculty?</h6>
                        <p class="text-muted fs-13 mb-0">
                            You are about to delete <strong>{{ $faculty->user->name ?? $faculty->faculty_code }}</strong> ({{ $faculty->faculty_code }}). This will also permanently remove their login account ({{ $faculty->user->email ?? 'N/A' }}).
                        </p>
                    </div>
                    <div class="modal-footer d-flex align-items-center justify-content-center gap-2 bg-light">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger fw-semibold px-4">
                            <i class="ti ti-trash me-1"></i> Yes, Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<!-- Script for Live Search & AJAX Table Reloading -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('live-search-input');
        const clearBtn = document.getElementById('clear-search-btn');
        const tableContainer = document.getElementById('faculty-table-container');
        let searchTimer = null;

        function fetchResults(query = '') {
            const url = `{{ route('admin.faculty.index') }}?search=${encodeURIComponent(query)}`;
            
            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                tableContainer.innerHTML = html;
            })
            .catch(error => {
                console.error('Error fetching search results:', error);
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.trim();
                
                if (query.length > 0) {
                    clearBtn.style.display = 'block';
                } else {
                    clearBtn.style.display = 'none';
                }

                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => {
                    fetchResults(query);
                }, 300);
            });

            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                clearBtn.style.display = 'none';
                fetchResults('');
            });
        }
    });
</script>
@endsection
