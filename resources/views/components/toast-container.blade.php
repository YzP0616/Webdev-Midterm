@php
    $flashMap = [
        'success' => ['label' => 'Success', 'icon' => 'bi-check-circle-fill', 'textClass' => 'text-success'],
        'error' => ['label' => 'Error', 'icon' => 'bi-exclamation-octagon-fill', 'textClass' => 'text-danger'],
        'warning' => ['label' => 'Warning', 'icon' => 'bi-exclamation-triangle-fill', 'textClass' => 'text-warning'],
        'info' => ['label' => 'Info', 'icon' => 'bi-info-circle-fill', 'textClass' => 'text-info'],
    ];

    $hasInlineSuccess = app('view')->hasSection('inline_success_alert');
    $toasts = [];
    foreach ($flashMap as $key => $meta) {
        if ($key === 'success' && $hasInlineSuccess) {
            continue;
        }
        if (session($key)) {
            $toasts[] = [
                'type' => $key,
                'message' => session($key),
                'label' => $meta['label'],
                'icon' => $meta['icon'],
                'textClass' => $meta['textClass'],
            ];
        }
    }
@endphp

<div class="toast-container position-fixed bottom-0 end-0 p-3" id="appToastContainer" style="z-index: 1090;">
    @foreach ($toasts as $toast)
        <div class="toast align-items-center border shadow-sm" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4500">
            <div class="toast-header">
                <i class="bi {{ $toast['icon'] }} {{ $toast['textClass'] }} me-2"></i>
                <strong class="me-auto">{{ $toast['label'] }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                {{ $toast['message'] }}
            </div>
        </div>
    @endforeach
</div>

@once
<script>
window.showMyBlogToast = function (message, type = 'success') {
    const container = document.getElementById('appToastContainer');
    if (!container) return;

    const metaMap = {
        success: { label: 'Success', icon: 'bi-check-circle-fill', textClass: 'text-success' },
        error: { label: 'Error', icon: 'bi-exclamation-octagon-fill', textClass: 'text-danger' },
        warning: { label: 'Warning', icon: 'bi-exclamation-triangle-fill', textClass: 'text-warning' },
        info: { label: 'Info', icon: 'bi-info-circle-fill', textClass: 'text-info' },
    };
    const meta = metaMap[type] || metaMap.info;

    const toastEl = document.createElement('div');
    toastEl.className = 'toast align-items-center border shadow-sm';
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');
    toastEl.setAttribute('data-bs-delay', '4500');

    const header = document.createElement('div');
    header.className = 'toast-header';

    const icon = document.createElement('i');
    icon.className = `bi ${meta.icon} ${meta.textClass} me-2`;

    const title = document.createElement('strong');
    title.className = 'me-auto';
    title.textContent = meta.label;

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'btn-close';
    closeBtn.setAttribute('data-bs-dismiss', 'toast');
    closeBtn.setAttribute('aria-label', 'Close');

    header.appendChild(icon);
    header.appendChild(title);
    header.appendChild(closeBtn);

    const body = document.createElement('div');
    body.className = 'toast-body';
    body.textContent = message;

    toastEl.appendChild(header);
    toastEl.appendChild(body);
    container.appendChild(toastEl);

    if (window.bootstrap?.Toast) {
        const instance = window.bootstrap.Toast.getOrCreateInstance(toastEl);
        toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
        instance.show();
    }
};

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('#appToastContainer .toast').forEach((toastEl) => {
        if (window.bootstrap?.Toast) {
            window.bootstrap.Toast.getOrCreateInstance(toastEl).show();
        }
    });
});
</script>
@endonce
