@extends('layouts.app')

@section('title', 'Education Portal Dashboard')

@section('content')
<div style="width: 100%; max-width: 960px;">
    @if (session('status'))
        <div class="alert alert-success">
            <span>✅</span> {{ session('status') }}
        </div>
    @endif

    <div class="auth-card" style="max-width: 100%; margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.3rem;">
                    <span style="font-size: 1.6rem;">
                        @if($user->isAdmin()) 🛡️ @elseif($user->isFaculty()) 👩‍🏫 @else 🎓 @endif
                    </span>
                    <h1 style="font-size: 1.75rem; font-weight: 800; color: var(--text-heading);">
                        Welcome back, {{ $user->name }}!
                    </h1>
                </div>
                <p style="color: var(--text-muted); font-size: 0.95rem; font-weight: 500;">
                    Email: <strong style="color: var(--text-body);">{{ $user->email }}</strong> | Account Created: {{ $user->created_at->format('M d, Y') }}
                </p>
            </div>
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <span class="badge badge-{{ $user->usertype }}" style="font-size: 0.88rem; padding: 0.5rem 1rem;">
                    Role: {{ ucfirst($user->usertype) }}
                </span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-logout" style="padding: 0.5rem 1rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Logout</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Role-Specific Action Panels -->
    @if ($user->isAdmin())
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
            <div class="auth-card" style="max-width: 100%;">
                <div style="font-size: 2.2rem; margin-bottom: 0.5rem;">⚙️</div>
                <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--role-admin); margin-bottom: 0.5rem;">Admin Management</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.5; font-weight: 500;">
                    Manage user permissions, configure global school settings, assign roles, and review audit trail logs.
                </p>
            </div>
            <div class="auth-card" style="max-width: 100%;">
                <div style="font-size: 2.2rem; margin-bottom: 0.5rem;">📊</div>
                <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--role-admin); margin-bottom: 0.5rem;">System Analytics</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.5; font-weight: 500;">
                    Monitor active student enrollments, faculty usage metrics, system performance, and server diagnostics.
                </p>
            </div>
            <div class="auth-card" style="max-width: 100%;">
                <div style="font-size: 2.2rem; margin-bottom: 0.5rem;">👥</div>
                <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--role-admin); margin-bottom: 0.5rem;">User Directory</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.5; font-weight: 500;">
                    Browse, filter, edit, or deactivate registered Faculty and Student user accounts.
                </p>
            </div>
        </div>
    @elseif ($user->isFaculty())
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
            <div class="auth-card" style="max-width: 100%;">
                <div style="font-size: 2.2rem; margin-bottom: 0.5rem;">📚</div>
                <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--role-faculty); margin-bottom: 0.5rem;">Course Management</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.5; font-weight: 500;">
                    Create course modules, upload syllabus documents, manage lecture schedules, and share resources.
                </p>
            </div>
            <div class="auth-card" style="max-width: 100%;">
                <div style="font-size: 2.2rem; margin-bottom: 0.5rem;">📝</div>
                <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--role-faculty); margin-bottom: 0.5rem;">Grading & Assignments</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.5; font-weight: 500;">
                    Review submitted homework, publish test scores, provide feedback, and compute semester grades.
                </p>
            </div>
            <div class="auth-card" style="max-width: 100%;">
                <div style="font-size: 2.2rem; margin-bottom: 0.5rem;">🎒</div>
                <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--role-faculty); margin-bottom: 0.5rem;">Class Roster</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.5; font-weight: 500;">
                    View enrolled students, take daily attendance, issue class notices, and schedule office hours.
                </p>
            </div>
        </div>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
            <div class="auth-card" style="max-width: 100%;">
                <div style="font-size: 2.2rem; margin-bottom: 0.5rem;">📖</div>
                <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--role-student); margin-bottom: 0.5rem;">My Enrolled Courses</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.5; font-weight: 500;">
                    Access lectures, study materials, class recordings, and check assignment submission deadlines.
                </p>
            </div>
            <div class="auth-card" style="max-width: 100%;">
                <div style="font-size: 2.2rem; margin-bottom: 0.5rem;">📌</div>
                <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--role-student); margin-bottom: 0.5rem;">Academic Progress</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.5; font-weight: 500;">
                    View grade reports, GPA summaries, assignment scores, and attendance record history.
                </p>
            </div>
            <div class="auth-card" style="max-width: 100%;">
                <div style="font-size: 2.2rem; margin-bottom: 0.5rem;">💬</div>
                <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--role-student); margin-bottom: 0.5rem;">Faculty Support</h3>
                <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.5; font-weight: 500;">
                    Book office hour slots with course instructors, send inquiries, and join discussion forums.
                </p>
            </div>
        </div>
    @endif
</div>
@endsection
