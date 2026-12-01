@extends('admin.layout')

@section('content')
<div class="content p-3 p-md-4">
    <!-- Breadcrumb & Header -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 text-muted fs-12 mb-1">
                <span>Settings</span>
                <i class="ti ti-chevron-right fs-10"></i>
                <span>Web Settings</span>
                <i class="ti ti-chevron-right fs-10"></i>
                <span class="text-dark fw-medium">Google Calendar API</span>
            </div>
            <h4 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                <i class="ti ti-brand-google text-danger fs-24"></i>
                <span>Google Calendar & Meet Settings</span>
            </h4>
            <p class="text-muted fs-13 mb-0">Configure Google API credentials and manage connected Google Workspace/Gmail accounts for automated Google Meet classrooms.</p>
        </div>
        <div>
            <a href="{{ route('admin.meetings.index') }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1.5 shadow-sm">
                <i class="ti ti-video fs-16"></i> View Meeting Classrooms
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; border-radius: 12px;">
            <i class="ti ti-circle-check fs-20 me-2.5"></i>
            <div class="fs-13 fw-medium">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-dismissible fade show d-flex align-items-center mb-4" role="alert" style="background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; border-radius: 12px;">
            <i class="ti ti-alert-triangle fs-20 me-2.5"></i>
            <div class="fs-13 fw-medium">{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-dismissible fade show mb-4" role="alert" style="background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; border-radius: 12px;">
            <div class="fw-bold mb-1 fs-13"><i class="ti ti-alert-circle me-1"></i> Please fix the following errors:</div>
            <ul class="mb-0 fs-12 ps-3">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Left Column: Connection Status & Account Details -->
        <div class="col-lg-5">
            <!-- Account Status Card -->
            <div class="card border-0 shadow-sm rounded-3 mb-4 {{ $connectedGoogleAccount ? 'border-top border-4 border-success' : 'border-top border-4 border-warning' }}">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background: {{ $connectedGoogleAccount ? '#dcfce7' : '#fef3c7' }}; color: {{ $connectedGoogleAccount ? '#16a34a' : '#d97706' }};">
                                <i class="ti {{ $connectedGoogleAccount ? 'ti-brand-google fs-26 text-success' : 'ti-alert-circle fs-26 text-warning' }}"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">
                                    {{ $connectedGoogleAccount ? 'Google Calendar API Connected' : 'Google Account Not Connected' }}
                                </h6>
                                @if($connectedGoogleAccount)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fs-11">
                                        <i class="ti ti-circle-check fs-10 me-1"></i> Active & Ready
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill fs-11">
                                        <i class="ti ti-clock-pause fs-10 me-1"></i> Setup Required
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($connectedGoogleAccount)
                        <div class="bg-light rounded-3 p-3 mb-3 border">
                            <div class="mb-2">
                                <span class="text-muted fs-11 text-uppercase fw-bold d-block">Authorized Email Account</span>
                                <span class="fw-bold text-dark fs-14">{{ $connectedGoogleAccount->email }}</span>
                            </div>
                            <div class="row g-2 pt-2 border-top">
                                <div class="col-6">
                                    <span class="text-muted fs-11 d-block">Service Status</span>
                                    <span class="text-success fw-semibold fs-12"><i class="ti ti-circle-check fs-12 me-1"></i>Online</span>
                                </div>
                                <div class="col-6">
                                    <span class="text-muted fs-11 d-block">Connected On</span>
                                    <span class="text-dark fw-medium fs-12">{{ $connectedGoogleAccount->created_at ? $connectedGoogleAccount->created_at->format('M d, Y') : 'Active' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-2.5 rounded bg-success-subtle border border-success-subtle text-success fs-12 mb-3">
                            <i class="ti ti-check me-1 fw-bold"></i>
                            Radicle Study can now automatically invite registered faculty and students with <strong>30-minute reminder notifications</strong> on Google Calendar.
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                            <form action="{{ route('admin.meetings.sync_all') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1.5 shadow-sm" onclick="this.disabled=true; this.form.submit(); this.innerHTML='<span class=\'spinner-border spinner-border-sm me-1\'></span> Syncing Calendars...';">
                                    <i class="ti ti-bell-ringing"></i> Sync All Classes & Send Reminders
                                </button>
                            </form>
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-wrap pt-2 border-top">
                            <a href="{{ route('google.connect', ['source' => 'settings']) }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1">
                                <i class="ti ti-refresh"></i> Reconnect / Switch Account
                            </a>
                            <form action="{{ route('google.disconnect') }}" method="POST" onsubmit="return confirm('Are you sure you want to disconnect this Google Account? Automatic meeting generation will be paused.');" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1">
                                    <i class="ti ti-plug-connected-x"></i> Disconnect
                                </button>
                            </form>
                        </div>
                    @else
                        <p class="text-muted fs-13 mb-3">
                            Connect your Google Account so Radicle Study can create genuine Google Meet links for batches and 1-on-1 tuition subjects with single-click automation.
                        </p>

                        @if($isGoogleConfigured)
                            <a href="{{ route('google.connect', ['source' => 'settings']) }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm w-100 justify-content-center py-2">
                                <i class="ti ti-brand-google fs-18"></i>
                                <span class="fw-semibold">Connect Google Account</span>
                            </a>
                        @else
                            <div class="alert alert-warning py-2.5 px-3 fs-12 mb-0">
                                <i class="ti ti-alert-triangle me-1"></i>
                                <strong>Step 1:</strong> Save your Google Client ID and Secret in the API Credentials form on the right, then connect your Google account.
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Quick Info Box -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3 fs-13">
                    <h6 class="fw-bold text-dark mb-2 d-flex align-items-center gap-2">
                        <i class="ti ti-info-circle text-primary"></i>
                        <span>How It Works</span>
                    </h6>
                    <ul class="text-muted ps-3 mb-0" style="line-height: 1.7;">
                        <li><strong>Single Institute Account:</strong> One admin Google account creates all batch classrooms automatically.</li>
                        <li><strong>Genuine Meet Links:</strong> Meetings use real Google Meet URLs (<code>meet.google.com/xxx-xxxx-xxx</code>).</li>
                        <li><strong>Automated Attendee Sync:</strong> Faculty and enrolled students are automatically invited onto the calendar event.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right Column: API Credentials & Setup Instructions -->
        <div class="col-lg-7">
            <!-- API Credentials Form Card -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center justify-content-between">
                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="ti ti-key text-primary fs-18"></i>
                            <span>Google Calendar API Credentials</span>
                        </h6>
                        @if($isGoogleConfigured)
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fs-11">
                                <i class="ti ti-circle-check fs-10 me-1"></i> Configured
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill fs-11">
                                <i class="ti ti-x fs-10 me-1"></i> Missing Keys
                            </span>
                        @endif
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('google.credentials') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark fs-13">
                                Google Client ID <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="google_client_id" class="form-control font-monospace fs-13" 
                                   placeholder="e.g. 123456789-xxxxxxxx.apps.googleusercontent.com" 
                                   value="{{ config('services.google.client_id') }}" required>
                            <div class="form-text fs-12 text-muted">Created under Google Cloud Console &rarr; Credentials &rarr; OAuth 2.0 Client IDs.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark fs-13">
                                Google Client Secret <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" name="google_client_secret" id="googleClientSecretInput" class="form-control font-monospace fs-13" 
                                       placeholder="GOCSPX-xxxxxxxxxxxxxxxxxxxx" 
                                       value="{{ config('services.google.client_secret') }}" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="toggleSecretVisibility()">
                                    <i class="ti ti-eye" id="secretEyeIcon"></i>
                                </button>
                            </div>
                            <div class="form-text fs-12 text-muted">The client secret generated along with your OAuth 2.0 Client ID.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark fs-13">
                                Authorized Redirect URI <span class="badge bg-secondary-subtle text-secondary fs-11 ms-1">Copy into Google Console</span>
                            </label>
                            <div class="input-group">
                                <input type="text" class="form-control font-monospace bg-light fs-13" 
                                       value="{{ url('/google/callback') }}" readonly id="googleRedirectUri">
                                <button type="button" class="btn btn-outline-primary" id="copyRedirectBtn" onclick="copyRedirectUri()">
                                    <i class="ti ti-copy me-1"></i> Copy URI
                                </button>
                            </div>
                            <div class="form-text fs-12 text-muted">Must be added under <strong>Authorized redirect URIs</strong> in Google Cloud Console.</div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                            <span class="text-muted fs-12">Credentials are stored securely in your <code>.env</code> file.</span>
                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-1.5 shadow-sm">
                                <i class="ti ti-device-floppy fs-16"></i> Save API Credentials
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Setup Instructions Guide -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="ti ti-help text-info fs-18"></i>
                        <span>Step-by-Step Google Cloud Setup Guide (2 Minutes)</span>
                    </h6>
                </div>
                <div class="card-body p-4 fs-13 text-muted">
                    <ol class="ps-3 mb-0" style="line-height: 1.8;">
                        <li class="mb-2">
                            Open <a href="https://console.cloud.google.com/" target="_blank" rel="noopener noreferrer" class="text-primary fw-semibold">Google Cloud Console <i class="ti ti-external-link fs-12"></i></a> and select or create a project.
                        </li>
                        <li class="mb-2">
                            Go to <strong>APIs &amp; Services &rarr; Library</strong>, search for <strong>Google Calendar API</strong>, and click <strong>Enable</strong>.
                        </li>
                        <li class="mb-2">
                            Go to <strong>APIs &amp; Services &rarr; OAuth consent screen</strong>:
                            <ul class="ps-3 mt-1">
                                <li>User Type: Select <strong>External</strong> and click Create.</li>
                                <li>Fill in App Name (e.g., <em>Radicle Study</em>) and your Support Email.</li>
                                <li>In <strong>Test users</strong>, add the Gmail address you will use to connect.</li>
                            </ul>
                        </li>
                        <li class="mb-2">
                            Go to <strong>APIs &amp; Services &rarr; Credentials</strong> &rarr; Click <strong>Create Credentials</strong> &rarr; Choose <strong>OAuth Client ID</strong>:
                            <ul class="ps-3 mt-1">
                                <li>Application Type: Select <strong>Web Application</strong>.</li>
                                <li>Under <strong>Authorized redirect URIs</strong>, click <em>+ ADD URI</em> and paste:
                                    <code class="d-inline-block px-1 rounded bg-light border text-dark">{{ url('/google/callback') }}</code>
                                </li>
                                <li>Click <strong>Create</strong>.</li>
                            </ul>
                        </li>
                        <li>
                            Copy the generated <strong>Client ID</strong> and <strong>Client Secret</strong>, paste them into the form above, and click <strong>Save API Credentials</strong>!
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleSecretVisibility() {
    const input = document.getElementById('googleClientSecretInput');
    const icon = document.getElementById('secretEyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('ti-eye');
        icon.classList.add('ti-eye-off');
    } else {
        input.type = 'password';
        icon.classList.remove('ti-eye-off');
        icon.classList.add('ti-eye');
    }
}

function copyRedirectUri() {
    const uriInput = document.getElementById('googleRedirectUri');
    navigator.clipboard.writeText(uriInput.value).then(function() {
        const btn = document.getElementById('copyRedirectBtn');
        const origText = btn.innerHTML;
        btn.innerHTML = '<i class="ti ti-check text-success me-1"></i> Copied!';
        btn.classList.remove('btn-outline-primary');
        btn.classList.add('btn-success', 'text-white');
        setTimeout(() => {
            btn.innerHTML = origText;
            btn.classList.remove('btn-success', 'text-white');
            btn.classList.add('btn-outline-primary');
        }, 1800);
    });
}
</script>
@endsection
