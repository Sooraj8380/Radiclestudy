@extends('students.layout')

@section('content')
<div class="content p-3 p-md-4">

    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap mb-3 gap-2">
        <div class="page-title">
            <h4 class="fw-bold mb-1">
                <i class="ti ti-books me-2 text-primary"></i>
                @if($selectedTuition)
                    Study Notes for {{ $selectedTuition->subjects }}
                @else
                    My Study Materials & Notes
                @endif
            </h4>
            <p class="text-muted fs-13 mb-0">
                @if($selectedTuition)
                    Showing materials for <strong>{{ $selectedTuition->curriculum }}</strong> &bull; <strong>{{ $selectedTuition->grade }}</strong> &bull; <strong>{{ $selectedTuition->subjects }}</strong>
                @else
                    All study materials across your enrolled subjects, curated by your faculty.
                @endif
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($selectedTuition)
                <a href="{{ route('student.notes.index', ['target_type' => $targetType]) }}" class="btn btn-outline-secondary btn-sm fw-semibold shadow-sm">
                    <i class="ti ti-list me-1"></i> All Notes
                </a>
            @endif
            <a href="{{ route('student.subjects') }}" class="btn btn-outline-primary btn-sm fw-semibold shadow-sm">
                <i class="ti ti-arrow-left me-1"></i> My Subjects
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
            <i class="ti ti-alert-triangle fs-20 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
            <i class="ti ti-check fs-20 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3">

@php
if (!function_exists('getNoteSubjectVisualProps')) {
    function getNoteSubjectVisualProps($name) {
        $n = strtolower($name ?? '');
        if (str_contains($n, 'math')) {
            return [
                'icon'   => 'ti ti-calculator',
                'bg'     => '#f3e8ff',
                'color'  => '#7c3aed',
                'border' => '#e9d5ff',
            ];
        } elseif (str_contains($n, 'physic') || str_contains($n, 'atom')) {
            return [
                'icon'   => 'ti ti-atom',
                'bg'     => '#e0f2fe',
                'color'  => '#0284c7',
                'border' => '#bae6fd',
            ];
        } elseif (str_contains($n, 'chem') || str_contains($n, 'sci') || str_contains($n, 'lab')) {
            return [
                'icon'   => 'ti ti-flask',
                'bg'     => '#dcfce7',
                'color'  => '#16a34a',
                'border' => '#bbf7d0',
            ];
        } elseif (str_contains($n, 'bio') || str_contains($n, 'botany') || str_contains($n, 'zoo')) {
            return [
                'icon'   => 'ti ti-dna',
                'bg'     => '#ccfbf1',
                'color'  => '#0d9488',
                'border' => '#99f6e4',
            ];
        } elseif (str_contains($n, 'eng') || str_contains($n, 'lang') || str_contains($n, 'hindi') || str_contains($n, 'malayalam') || str_contains($n, 'arabic')) {
            return [
                'icon'   => 'ti ti-language',
                'bg'     => '#fef3c7',
                'color'  => '#d97706',
                'border' => '#fde68a',
            ];
        } elseif (str_contains($n, 'comp') || str_contains($n, 'it') || str_contains($n, 'code') || str_contains($n, 'program')) {
            return [
                'icon'   => 'ti ti-device-laptop',
                'bg'     => '#fee2e2',
                'color'  => '#dc2626',
                'border' => '#fecaca',
            ];
        } elseif (str_contains($n, 'hist') || str_contains($n, 'social') || str_contains($n, 'geo') || str_contains($n, 'civic')) {
            return [
                'icon'   => 'ti ti-world',
                'bg'     => '#fae8ff',
                'color'  => '#c026d3',
                'border' => '#f5d0fe',
            ];
        }
        return [
            'icon'   => 'ti ti-book-2',
            'bg'     => '#f1f5f9',
            'color'  => '#475569',
            'border' => '#e2e8f0',
        ];
    }
}
@endphp

<style>
/* Modern Standard Subject Sidebar Styling */
.subject-sidebar-card {
    border: 1px solid #e2e8f0 !important;
    border-radius: 14px !important;
    background: #ffffff;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
    overflow: hidden;
}
@media (min-width: 992px) {
    .subject-sidebar-sticky {
        position: sticky;
        top: 85px;
        z-index: 5;
    }
}
.subject-sidebar-header {
    background: #ffffff;
    border-bottom: 1px solid #f1f5f9;
}
.subject-header-icon-box {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #eff6ff;
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.subject-nav-pill {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    margin-bottom: 4px;
    border-radius: 10px;
    background: #ffffff;
    border: 1px solid transparent;
    text-decoration: none !important;
    transition: all 0.16s ease-in-out;
    position: relative;
    cursor: pointer;
}
.subject-nav-pill:hover {
    background: #f8fafc;
    border-color: #e2e8f0;
    transform: translateX(2px);
}
.subject-nav-pill.is-active {
    background: #eff6ff !important;
    border-color: #bfdbfe !important;
    box-shadow: 0 1px 3px rgba(37, 99, 235, 0.08);
}
.subject-nav-pill.is-active::before {
    content: "";
    position: absolute;
    left: 0;
    top: 7px;
    bottom: 7px;
    width: 3.5px;
    border-radius: 0 4px 4px 0;
    background: #2563eb;
}
.subject-nav-icon {
    width: 34px;
    height: 34px;
    min-width: 34px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: transform 0.15s ease;
}
.subject-nav-pill:hover .subject-nav-icon {
    transform: scale(1.05);
}
.subject-nav-info {
    flex: 1;
    min-width: 0;
}
.subject-nav-name {
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
    line-height: 1.3;
    margin-bottom: 2px;
}
.subject-nav-pill.is-active .subject-nav-name {
    color: #1d4ed8;
    font-weight: 700;
}
.subject-nav-sub {
    font-size: 11px;
    color: #64748b;
    line-height: 1.2;
}
.subject-nav-pill.is-active .subject-nav-sub {
    color: #3b82f6;
}
.subject-nav-meta {
    display: flex;
    align-items: center;
    flex-shrink: 0;
}
.subject-count-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 22px;
    height: 20px;
    padding: 0 6px;
    font-size: 11px;
    font-weight: 600;
    border-radius: 10px;
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid #e2e8f0;
    line-height: 1;
    transition: all 0.15s ease;
}
.subject-count-pill.pill-active {
    background: #dbeafe;
    color: #1d4ed8;
    border-color: #bfdbfe;
    font-weight: 700;
}
</style>

        <!-- LEFT: Course / Subject Sidebar Navigation -->
        <div class="col-lg-3 col-md-4">
            <div class="subject-sidebar-sticky">
                <div class="card border-0 shadow-sm subject-sidebar-card">

                    <!-- Header -->
                    <div class="subject-sidebar-header p-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="subject-header-icon-box">
                                <i class="ti ti-books fs-16"></i>
                            </div>
                            <div>
                                <h6 class="fs-13 fw-bold text-dark mb-0 text-uppercase tracking-wider">My Subjects</h6>
                                <small class="text-muted fs-11">Filter by course</small>
                            </div>
                        </div>
                        <span class="badge rounded-pill bg-light text-secondary border px-2 py-1 fs-11 fw-semibold">
                            {{ count($activeTargetTuitions) }}
                        </span>
                    </div>

                    <!-- Body -->
                    <div class="card-body p-2">

                        <!-- "All Subjects" Navigation Card -->
                        <a href="{{ route('student.notes.index', array_merge(request()->only(['type', 'search']), ['target_type' => $targetType])) }}"
                           class="subject-nav-pill {{ !$selectedTuitionId ? 'is-active' : '' }}">
                            <div class="subject-nav-icon bg-primary-subtle text-primary">
                                <i class="ti ti-layout-grid fs-16"></i>
                            </div>
                            <div class="subject-nav-info overflow-hidden">
                                <div class="subject-nav-name text-truncate">All Subjects</div>
                                <div class="subject-nav-sub text-truncate">All study materials</div>
                            </div>
                            <div class="subject-nav-meta">
                                <span class="subject-count-pill {{ !$selectedTuitionId ? 'pill-active' : '' }}" title="Total notes across subjects">
                                    {{ $totalAllNotesCount }}
                                </span>
                                @if(!$selectedTuitionId)
                                    <i class="ti ti-chevron-right fs-13 text-primary ms-1"></i>
                                @endif
                            </div>
                        </a>

                        <!-- Section Label -->
                        <div class="px-2 pt-2.5 pb-1 d-flex align-items-center justify-content-between">
                            <span class="fs-10 fw-bold text-muted text-uppercase tracking-wider" style="letter-spacing: 0.5px;">Enrolled Courses</span>
                            <span class="fs-10 text-muted">{{ count($activeTargetTuitions) }}</span>
                        </div>

                        <!-- Enrolled Subjects List -->
                        <div class="subject-nav-list">
                            @forelse($activeTargetTuitions as $tuition)
                                @php
                                    $isSelected = ($selectedTuitionId == $tuition->id);
                                    $props = getNoteSubjectVisualProps($tuition->subjects);
                                    $notesCount = $subjectNoteCounts[$tuition->id] ?? 0;
                                @endphp
                                <a href="{{ route('student.notes.index', array_merge(request()->only(['type', 'search']), ['target_type' => $targetType, 'tuition_id' => $tuition->id])) }}"
                                   class="subject-nav-pill {{ $isSelected ? 'is-active' : '' }}"
                                   title="{{ $tuition->curriculum }} &bull; {{ $tuition->grade }} &bull; {{ $tuition->subjects }}">
                                    
                                    <!-- Subject Visual Icon -->
                                    <div class="subject-nav-icon" style="background-color: {{ $props['bg'] }}; color: {{ $props['color'] }}; border: 1px solid {{ $props['border'] }};">
                                        <i class="{{ $props['icon'] }} fs-16"></i>
                                    </div>

                                    <!-- Subject Content -->
                                    <div class="subject-nav-info overflow-hidden">
                                        <div class="subject-nav-name text-truncate">
                                            {{ $tuition->subjects }}
                                        </div>
                                        <div class="subject-nav-sub text-truncate">
                                            {{ $tuition->curriculum }} &bull; {{ $tuition->grade }}
                                        </div>
                                    </div>

                                    <!-- Note Count & Active State Indicator -->
                                    <div class="subject-nav-meta">
                                        <span class="subject-count-pill {{ $isSelected ? 'pill-active' : '' }}" title="{{ $notesCount }} notes">
                                            {{ $notesCount }}
                                        </span>
                                        @if($isSelected)
                                            <i class="ti ti-chevron-right fs-13 text-primary ms-1"></i>
                                        @endif
                                    </div>
                                </a>
                            @empty
                                <div class="px-3 py-4 text-center text-muted">
                                    <i class="ti ti-book-off fs-24 d-block mb-1 text-muted"></i>
                                    <span class="fs-12">No {{ $targetType === 'tuition' ? 'One to One' : 'Batch' }} courses found.</span>
                                </div>
                            @endforelse
                        </div>

                    </div><!-- /card-body -->

                    <!-- Card Footer: Quick Reset/Hint -->
                    @if($selectedTuitionId)
                        <div class="card-footer bg-light py-2 px-3 border-top d-flex align-items-center justify-content-between text-muted fs-11">
                            <span><i class="ti ti-filter me-1 text-primary"></i>Filtered by subject</span>
                            <a href="{{ route('student.notes.index', array_merge(request()->only(['type', 'search']), ['target_type' => $targetType])) }}" class="text-primary text-decoration-none fw-semibold">
                                Clear Filter
                            </a>
                        </div>
                    @endif

                </div><!-- /card -->
            </div><!-- /sticky -->
        </div><!-- /col -->

        <!-- RIGHT: Notes Panel -->
        <div class="col-lg-9 col-md-8">

            <!-- Audience Tabs: ONE TO ONE & BATCH (Matching Faculty & Class Notes) -->
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 border-bottom pb-2">
                <ul class="nav custom-underline-tabs mb-0" id="studyNotesAudienceTabs">
                    <li class="nav-item">
                        <a href="{{ route('student.notes.index', array_merge(request()->except(['page', 'tuition_id']), ['target_type' => 'tuition'])) }}"
                           class="nav-link tab-green {{ $targetType === 'tuition' ? 'active' : '' }}">
                            <i class="ti ti-user fs-16 me-1"></i> One to One
                            <span class="tab-pill-badge badge-green">{{ $targetCounts['tuition'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('student.notes.index', array_merge(request()->except(['page', 'tuition_id']), ['target_type' => 'batch'])) }}"
                           class="nav-link tab-blue {{ $targetType === 'batch' ? 'active' : '' }}">
                            <i class="ti ti-users fs-16 me-1"></i> Batch
                            <span class="tab-pill-badge badge-blue">{{ $targetCounts['batch'] }}</span>
                        </a>
                    </li>
                </ul>

                <!-- Fast Search Box -->
                <form action="{{ route('student.notes.index') }}" method="GET" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="target_type" value="{{ $targetType }}">
                    @if(request('type'))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif
                    @if($selectedTuitionId)
                        <input type="hidden" name="tuition_id" value="{{ $selectedTuitionId }}">
                    @endif
                    <div class="input-group input-group-sm" style="max-width: 240px;">
                        <span class="input-group-text bg-light border-end-0"><i class="ti ti-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search notes..." value="{{ request('search') }}">
                        @if(request('search'))
                            <a href="{{ route('student.notes.index', array_merge(request()->except('search'), ['target_type' => $targetType])) }}" class="btn btn-outline-secondary border-start-0 px-2">
                                <i class="ti ti-x fs-12"></i>
                            </a>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary px-3 shadow-sm" style="background-color: #f97316; border-color: #f97316;">Search</button>
                </form>
            </div>

            <!-- Material Type Filter Sub-Bar -->
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <ul class="nav custom-underline-tabs mb-0" id="notesTypeTabs">
                    <li class="nav-item">
                        <a href="{{ route('student.notes.index', array_merge(request()->except(['type', 'page']), ['target_type' => $targetType])) }}"
                           class="nav-link tab-green {{ !request('type') ? 'active' : '' }}">
                            <i class="ti ti-layout-grid fs-16"></i> All
                            <span class="tab-pill-badge badge-green">{{ $typeCounts['all'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('student.notes.index', array_merge(request()->except(['type', 'page']), ['target_type' => $targetType, 'type' => 'document'])) }}"
                           class="nav-link tab-blue {{ request('type') === 'document' ? 'active' : '' }}">
                            <i class="ti ti-file-text fs-16"></i> Docs
                            <span class="tab-pill-badge badge-blue">{{ $typeCounts['document'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('student.notes.index', array_merge(request()->except(['type', 'page']), ['target_type' => $targetType, 'type' => 'video'])) }}"
                           class="nav-link tab-red {{ request('type') === 'video' ? 'active' : '' }}">
                            <i class="ti ti-video fs-16"></i> Videos
                            <span class="tab-pill-badge badge-red">{{ $typeCounts['video'] }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('student.notes.index', array_merge(request()->except(['type', 'page']), ['target_type' => $targetType, 'type' => 'link'])) }}"
                           class="nav-link tab-orange {{ request('type') === 'link' ? 'active' : '' }}">
                            <i class="ti ti-link fs-16"></i> Links
                            <span class="tab-pill-badge badge-orange">{{ $typeCounts['link'] }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Notes List Wise Table (Showing Only: Title, Subject, Faculty, Action) -->
            @if($notes->count() > 0)
                <div class="card border-0 shadow-sm subject-sidebar-card mb-3">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 fs-13">
                                <thead class="table-light">
                                    <tr class="text-secondary fs-12 text-uppercase">
                                        <th class="ps-3 py-3" style="width: 40%;">Title</th>
                                        <th style="width: 25%;">Subject</th>
                                        <th style="width: 25%;">Faculty</th>
                                        <th class="text-end pe-3" style="width: 10%;">View</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($notes as $note)
                                        @php
                                            $facultyName = $note->assigned_faculty?->user?->name ?? 'Faculty';
                                            $initial = strtoupper(substr($facultyName, 0, 1));
                                        @endphp
                                        <tr>
                                            <!-- Title -->
                                            <td class="ps-3 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm rounded-2 me-2.5 d-flex align-items-center justify-content-center flex-shrink-0 {{ $note->type === 'video' ? 'bg-danger-subtle text-danger' : ($note->type === 'image' ? 'bg-info-subtle text-info' : ($note->type === 'link' ? 'bg-warning-subtle text-warning' : 'bg-primary-subtle text-primary')) }}">
                                                        <i class="{{ $note->type_icon }} fs-18"></i>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <div class="fw-bold text-dark fs-14 text-truncate ms-2" title="{{ $note->title }}">
                                                            {{ $note->title }}
                                                        </div>
                                                        @if($note->chapter)
                                                            <small class="text-muted d-block text-truncate fs-11 mt-0.5">
                                                                <i class="ti ti-bookmark me-1 text-warning"></i>{{ $note->chapter }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <!-- Subject -->
                                            <td>
                                                <span class="fw-bold text-dark fs-13">
                                                    {{ $note->subject?->subject_name ?? 'General' }}
                                                </span>
                                                @if($note->curriculum || $note->grade)
                                                    <small class="text-muted d-block fs-11 mt-0.5">
                                                        {{ $note->curriculum?->name }} &bull; {{ $note->grade?->name }}
                                                    </small>
                                                @endif
                                            </td>

                                            <!-- Faculty -->
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-xs rounded-circle bg-primary-subtle text-primary me-2 d-flex align-items-center justify-content-center fw-bold fs-10 flex-shrink-0" style="width: 26px; height: 26px;">
                                                        {{ $initial }}
                                                    </div>
                                                    <span class="fw-semibold text-dark fs-13 text-truncate" style="max-width: 160px;" title="{{ $facultyName }}">
                                                        {{ $facultyName }}
                                                    </span>
                                                </div>
                                            </td>

                                            <!-- View Action Button -->
                                            <td class="text-end pe-3">
                                                <button type="button" 
                                                        class="btn btn-sm btn-light border py-1 px-2.5 fs-13 shadow-none" 
                                                        style="background-color: #fff7ed; border-color: #fed7aa; color: #ea580c !important;"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#noteDetailsModal{{ $note->id }}" 
                                                        title="View Note Details">
                                                    <i class="ti ti-eye fs-16"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- DETAILS POPUP MODAL FOR THIS NOTE -->
                                        <div class="modal fade" id="noteDetailsModal{{ $note->id }}" tabindex="-1" aria-labelledby="noteDetailsTitle{{ $note->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                                <div class="modal-content border-0 shadow-lg">
                                                    <div class="modal-header bg-light py-2.5 px-3 border-bottom d-flex align-items-center justify-content-between">
                                                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                                                            <span class="badge {{ $note->type_badge_class }} border fs-11 text-uppercase">
                                                                <i class="{{ $note->type_icon }} me-1"></i>{{ $note->type }}
                                                            </span>
                                                            <h6 class="modal-title fw-bold text-dark fs-15 text-truncate mb-0" id="noteDetailsTitle{{ $note->id }}">
                                                                {{ $note->title }}
                                                            </h6>
                                                        </div>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    
                                                    <div class="modal-body p-4 text-start">
                                                        <!-- Key Info Summary Card -->
                                                        <div class="p-3 bg-light rounded-3 mb-3 border">
                                                            <div class="row g-3">
                                                                <div class="col-sm-6">
                                                                    <small class="text-muted fs-11 d-block text-uppercase fw-semibold mb-1">Subject & Grade</small>
                                                                    <span class="fw-bold text-dark fs-14">{{ $note->subject?->subject_name ?? 'General' }}</span>
                                                                    @if($note->curriculum || $note->grade)
                                                                        <small class="text-muted d-block fs-12 mt-0.5">{{ $note->curriculum?->name }} &bull; {{ $note->grade?->name }}</small>
                                                                    @endif
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <small class="text-muted fs-11 d-block text-uppercase fw-semibold mb-1">Uploaded By Faculty</small>
                                                                    <div class="d-flex align-items-center mt-0.5">
                                                                        <div class="avatar avatar-xs rounded-circle bg-primary-subtle text-primary me-2 d-flex align-items-center justify-content-center fw-bold fs-11">
                                                                            {{ $initial }}
                                                                        </div>
                                                                        <span class="fw-semibold text-dark fs-13">{{ $facultyName }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <small class="text-muted fs-11 d-block text-uppercase fw-semibold mb-1">Class / Target</small>
                                                                    @if($targetType === 'batch')
                                                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-12">
                                                                            <i class="ti ti-users me-1"></i>Batch: {{ $note->matched_tuition?->assigned_batch?->batch_code ?? 'Batch Classroom' }}
                                                                        </span>
                                                                    @else
                                                                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-12">
                                                                            <i class="ti ti-user me-1"></i>One to One Tuition
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <small class="text-muted fs-11 d-block text-uppercase fw-semibold mb-1">Uploaded Date</small>
                                                                    <span class="text-dark fs-13">
                                                                        <i class="ti ti-calendar me-1 text-muted"></i>{{ $note->created_at->format('d M Y, h:i A') }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Chapter / Topic -->
                                                        @if($note->chapter)
                                                            <div class="mb-3">
                                                                <small class="text-muted fs-11 d-block text-uppercase fw-semibold mb-1">Chapter / Unit</small>
                                                                <div class="p-2.5 border rounded-2 bg-white d-flex align-items-center text-dark fw-semibold fs-13">
                                                                    <i class="ti ti-bookmark me-2 text-warning fs-16"></i>{{ $note->chapter }}
                                                                </div>
                                                            </div>
                                                        @endif

                                                        <!-- Description / Instructions -->
                                                        @if($note->description)
                                                            <div class="mb-3">
                                                                <small class="text-muted fs-11 d-block text-uppercase fw-semibold mb-1">Description / Instructions</small>
                                                                <div class="p-3 border rounded-2 bg-white fs-13 text-secondary lh-base" style="white-space: pre-wrap;">{{ $note->description }}</div>
                                                            </div>
                                                        @endif

                                                        <!-- Attachment / Resource Box -->
                                                        <div class="mt-4 pt-3 border-top">
                                                            <small class="text-muted fs-11 d-block text-uppercase fw-semibold mb-2">Attached Material / Resource</small>
                                                            @if($note->file_path && file_exists(public_path($note->file_path)))
                                                                @php
                                                                    $ext = strtolower($note->file_extension ?? pathinfo($note->file_path, PATHINFO_EXTENSION));
                                                                @endphp
                                                                <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                                    <div class="d-flex align-items-center min-w-0">
                                                                        <div class="avatar avatar-md rounded-3 bg-white border me-2.5 d-flex align-items-center justify-content-center flex-shrink-0">
                                                                            <i class="{{ $note->type_icon }} fs-22"></i>
                                                                        </div>
                                                                        <div class="min-w-0">
                                                                            <div class="fw-bold text-dark fs-13 text-truncate" title="{{ $note->file_name }}">
                                                                                {{ $note->file_name ?: basename($note->file_path) }}
                                                                            </div>
                                                                            <small class="text-muted fs-11">
                                                                                {{ strtoupper($ext) }} &bull; {{ $note->file_size ?? 'File' }}
                                                                            </small>
                                                                        </div>
                                                                    </div>
                                                                    <div class="d-flex align-items-center gap-2">
                                                                        <button type="button"
                                                                                class="btn btn-sm btn-outline-primary preview-note-btn px-3 shadow-none"
                                                                                data-url="{{ asset($note->file_path) }}"
                                                                                data-title="{{ $note->title }}"
                                                                                data-type="{{ $note->type }}"
                                                                                data-ext="{{ $ext }}"
                                                                                data-download="{{ route('student.notes.download', $note->id) }}">
                                                                            <i class="ti ti-eye me-1"></i> Preview
                                                                        </button>
                                                                        <a href="{{ route('student.notes.download', $note->id) }}"
                                                                           class="btn btn-sm btn-primary px-3 text-white shadow-sm"
                                                                           style="background-color: #f97316; border-color: #f97316;">
                                                                            <i class="ti ti-download me-1"></i> Download File
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            @elseif($note->link_url)
                                                                <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                                    <div class="d-flex align-items-center min-w-0">
                                                                        <div class="avatar avatar-md rounded-3 bg-white border me-2.5 d-flex align-items-center justify-content-center flex-shrink-0 text-warning">
                                                                            <i class="ti ti-link fs-22"></i>
                                                                        </div>
                                                                        <div class="min-w-0">
                                                                            <span class="fw-semibold text-dark fs-13 d-block text-truncate" style="max-width: 380px;">
                                                                                {{ $note->link_url }}
                                                                            </span>
                                                                            <small class="text-muted fs-11">External Web Resource</small>
                                                                        </div>
                                                                    </div>
                                                                    <a href="{{ $note->link_url }}" target="_blank" rel="noopener noreferrer"
                                                                       class="btn btn-sm btn-outline-warning px-3 shadow-none">
                                                                        <i class="ti ti-external-link me-1"></i> Open Resource
                                                                    </a>
                                                                </div>
                                                            @else
                                                                <div class="p-3 border rounded-3 bg-light text-muted fs-12">
                                                                    <i class="ti ti-info-circle me-1"></i>No downloadable file attached for this study material.
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer bg-light py-2 px-3 border-top">
                                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                @if($notes->hasPages())
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-3 pt-2">
                        <span class="text-muted fs-13">
                            Showing {{ $notes->firstItem() }} to {{ $notes->lastItem() }} of {{ $notes->total() }} {{ $targetType === 'batch' ? 'batch' : 'one-to-one' }} notes
                        </span>
                        <div>{{ $notes->links('pagination::bootstrap-5') }}</div>
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="card border-0 shadow-sm subject-sidebar-card">
                    <div class="card-body text-center py-5">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center bg-light rounded-circle" style="width:72px;height:72px;">
                            <i class="ti ti-file-search fs-36 text-muted"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">
                            No {{ $targetType === 'tuition' ? 'One to One' : 'Batch' }} Study Materials Found
                        </h5>
                        <p class="text-muted fs-13 mb-0">
                            @if($selectedTuition)
                                No notes have been published for <strong>{{ $selectedTuition->subjects }}</strong> under {{ $targetType === 'tuition' ? 'One to One' : 'Batch' }}.
                            @else
                                No study materials have been published for your enrolled subjects under {{ $targetType === 'tuition' ? 'One to One' : 'Batch' }} yet.
                            @endif
                        </p>
                    </div>
                </div>
            @endif

        </div><!-- /col right -->
    </div><!-- /row -->
</div>

<!-- In-App Preview Modal -->
<div class="modal fade" id="studentNotePreviewModal" tabindex="-1" aria-labelledby="studentNotePreviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-light py-2 px-3 border-bottom">
                <div class="d-flex align-items-center gap-2 overflow-hidden">
                    <span class="avatar avatar-xs rounded bg-primary text-white d-flex align-items-center justify-content-center" style="width:26px;height:26px;">
                        <i class="ti ti-file-text fs-13"></i>
                    </span>
                    <h6 class="modal-title fw-bold text-dark fs-14 text-truncate" id="studentNotePreviewTitle">Preview</h6>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="#" id="previewOpenFullBtn" target="_blank" class="btn btn-sm btn-outline-secondary py-1 px-2 fs-12">
                        <i class="ti ti-external-link me-1"></i>Full Page
                    </a>
                    <a href="#" id="previewDownloadBtn" class="btn btn-sm btn-primary py-1 px-2 fs-12" style="background-color: #f97316; border-color: #f97316;">
                        <i class="ti ti-download me-1"></i>Download
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body p-0 bg-dark d-flex align-items-center justify-content-center" style="min-height:580px;">
                <div id="previewSpinner" class="text-center py-5 text-white">
                    <div class="spinner-border text-primary mb-2" role="status"></div>
                    <div class="fs-13 text-light">Loading preview...</div>
                </div>
                <div id="previewContainer" class="w-100" style="display:none;min-height:580px;"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('studentNotePreviewModal');
    if (!modalEl) return;
    const modal = new bootstrap.Modal(modalEl);
    const titleEl = document.getElementById('studentNotePreviewTitle');
    const openBtn = document.getElementById('previewOpenFullBtn');
    const dlBtn   = document.getElementById('previewDownloadBtn');
    const spinner = document.getElementById('previewSpinner');
    const container = document.getElementById('previewContainer');

    document.querySelectorAll('.preview-note-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            // If inside details modal, close it first to prevent backdrop overlap
            const parentModal = this.closest('.modal');
            if (parentModal && parentModal.id !== 'studentNotePreviewModal') {
                const parentInstance = bootstrap.Modal.getInstance(parentModal);
                if (parentInstance) {
                    parentInstance.hide();
                }
            }

            const url  = this.dataset.url;
            const title = this.dataset.title;
            const type = this.dataset.type;
            const ext  = (this.dataset.ext || '').toLowerCase();
            const dl   = this.dataset.download;

            titleEl.textContent = title;
            openBtn.href = url;
            dlBtn.href   = dl;

            spinner.style.display = 'block';
            container.style.display = 'none';
            container.innerHTML = '';
            
            setTimeout(() => {
                modal.show();
            }, 150);

            setTimeout(() => {
                spinner.style.display = 'none';
                container.style.display = 'block';

                if (['jpg','jpeg','png','webp','gif'].includes(ext) || type === 'image') {
                    container.innerHTML = `
                        <div class="d-flex align-items-center justify-content-center p-3" style="min-height:580px;">
                            <img src="${url}" alt="${title}" class="img-fluid rounded shadow-sm" style="max-height:540px;object-fit:contain;">
                        </div>`;
                } else if (['mp4','webm','ogg'].includes(ext) || type === 'video') {
                    container.innerHTML = `
                        <div class="d-flex align-items-center justify-content-center p-2" style="min-height:580px;">
                            <video controls autoplay class="w-100 rounded" style="max-height:560px;background:#000;">
                                <source src="${url}" type="video/${ext}">
                                Your browser doesn't support video playback.
                            </video>
                        </div>`;
                } else {
                    container.innerHTML = `<iframe src="${url}#toolbar=1" class="w-100 border-0" style="height:640px;display:block;" allowfullscreen></iframe>`;
                }
            }, 250);
        });
    });

    modalEl.addEventListener('hidden.bs.modal', function () {
        container.innerHTML = '';
        spinner.style.display = 'block';
    });
});
</script>
@endsection
