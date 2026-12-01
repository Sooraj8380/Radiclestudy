@if (session('success'))
<!-- Simple & Elegant User Success Popup Modal -->
<div id="userSuccessModal" class="user-success-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="userSuccessTitle">
    <div class="user-success-modal-card">
        <button type="button" class="user-success-modal-close" id="userSuccessModalCloseBtn" aria-label="Close modal">&times;</button>
        
        <div class="user-success-modal-icon-wrapper">
            <svg class="user-success-modal-icon" viewBox="0 0 52 52" aria-hidden="true">
                <circle class="user-success-modal-circle" cx="26" cy="26" r="24" fill="none" />
                <path class="user-success-modal-check" fill="none" d="M14.5 27.2l7.5 7.5 15.5-16.5" />
            </svg>
        </div>

        <h3 id="userSuccessTitle" class="user-success-modal-title">Success!</h3>
        <p class="user-success-modal-message">{{ session('success') }}</p>

        <button type="button" class="user-success-modal-btn" id="userSuccessModalOkBtn">
            OK
        </button>
    </div>
</div>

<style>
.user-success-modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 999999;
    padding: 20px;
    box-sizing: border-box;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.25s ease, visibility 0.25s ease;
}

.user-success-modal-backdrop.show {
    opacity: 1;
    visibility: visible;
}

.user-success-modal-card {
    position: relative;
    background: #ffffff;
    border-radius: 20px;
    padding: 36px 32px 30px;
    max-width: 440px;
    width: 100%;
    text-align: center;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    transform: scale(0.88) translateY(15px);
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
}

.user-success-modal-backdrop.show .user-success-modal-card {
    transform: scale(1) translateY(0);
}

.user-success-modal-close {
    position: absolute;
    top: 14px;
    right: 16px;
    background: transparent;
    border: none;
    font-size: 26px;
    line-height: 1;
    color: #94a3b8;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 8px;
    transition: color 0.15s ease, background-color 0.15s ease;
}

.user-success-modal-close:hover {
    color: #0f172a;
    background-color: #f1f5f9;
}

.user-success-modal-icon-wrapper {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    background: #ecfdf5;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px auto;
}

.user-success-modal-icon {
    width: 52px;
    height: 52px;
}

.user-success-modal-circle {
    stroke-dasharray: 160;
    stroke-dashoffset: 160;
    stroke-width: 3.5;
    stroke-miterlimit: 10;
    stroke: #10b981;
    animation: success-circle-anim 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
}

.user-success-modal-check {
    transform-origin: 50% 50%;
    stroke-dasharray: 50;
    stroke-dashoffset: 50;
    stroke-width: 3.5;
    stroke: #10b981;
    stroke-linecap: round;
    stroke-linejoin: round;
    animation: success-check-anim 0.35s cubic-bezier(0.65, 0, 0.45, 1) 0.45s forwards;
}

@keyframes success-circle-anim {
    100% {
        stroke-dashoffset: 0;
    }
}

@keyframes success-check-anim {
    100% {
        stroke-dashoffset: 0;
    }
}

.user-success-modal-title {
    font-size: 22px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 10px 0;
    font-family: inherit;
}

.user-success-modal-message {
    font-size: 15px;
    color: #475569;
    line-height: 1.6;
    margin: 0 0 24px 0;
    word-break: break-word;
    font-family: inherit;
}

.user-success-modal-btn {
    display: inline-block;
    width: 100%;
    padding: 13px 24px;
    background: #0B5D36;
    color: #ffffff;
    font-size: 15px;
    font-weight: 600;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: background-color 0.2s ease, transform 0.1s ease;
    font-family: inherit;
    text-decoration: none;
}

.user-success-modal-btn:hover {
    background-color: #08482a;
}

.user-success-modal-btn:active {
    transform: scale(0.98);
}
</style>

<script>
(function() {
    const modal = document.getElementById('userSuccessModal');
    if (!modal) return;

    // Reveal modal smoothly
    setTimeout(() => {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }, 150);

    function closeModal() {
        modal.classList.remove('show');
        document.body.style.overflow = '';
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    }

    const closeBtn = document.getElementById('userSuccessModalCloseBtn');
    const okBtn = document.getElementById('userSuccessModalOkBtn');

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (okBtn) okBtn.addEventListener('click', closeModal);

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('show')) {
            closeModal();
        }
    });
})();
</script>
@endif
