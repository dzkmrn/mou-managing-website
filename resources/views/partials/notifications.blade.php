@push('styles')
<style>
    .dropdown-item {
        white-space: normal !important;
        padding: 0.75rem 1.5rem;
        border-bottom: 1px solid #f0f0f0;
        transition: background-color 0.2s;
    }
    
    .dropdown-item:hover {
        background-color: #f8f9fa;
    }
    
    .dropdown-item .text-muted {
        font-size: 0.75rem;
    }
    
    #notif-list {
        max-height: 70vh;
        overflow-y: auto;
    }
    
    .badge.bg-danger {
        font-size: 0.6rem;
        padding: 0.15em 0.4em;
        vertical-align: top;
    }
</style>
@endpush

@push('scripts')
<script>
    function loadNotifikasi() {
        fetch("{{ route('notifikasi.data') }}")
            .then(response => response.json())
            .then(data => {
                const notifContent = document.getElementById('notif-content');
                const notifCount = document.getElementById('notif-count');
                let unreadCount = 0;

                notifContent.innerHTML = '';
                
                if (data.length === 0) {
                    notifContent.innerHTML = `
                        <li>
                            <a class="dropdown-item text-center py-2">
                                Tidak ada notifikasi baru
                            </a>
                        </li>
                    `;
                    notifCount.style.display = "none";
                } else {
                    data.forEach(notif => {
                        const isUnread = !notif.dibaca;
                        if(isUnread) unreadCount++;
                        
                        notifContent.innerHTML += `
                            <li>
                                <a class="dropdown-item d-flex ${isUnread ? 'fw-bold' : ''}" 
                                   href="${notif.link}" 
                                   onclick="markAsRead('${notif.id}', this)">
                                    <div class="flex-grow-1">
                                        <div class="small text-muted">${notif.waktu}</div>
                                        <div class="text-primary">${notif.judul}</div>
                                        ${notif.pesan}
                                    </div>
                                    ${isUnread ? '<span class="badge bg-danger ms-2">!</span>' : ''}
                                </a>
                            </li>
                        `;
                    });

                    notifCount.textContent = unreadCount;
                    notifCount.style.display = unreadCount > 0 ? "inline-block" : "none";
                }
            })
            .catch(error => {
                console.error("Gagal memuat notifikasi:", error);
                notifContent.innerHTML = `
                    <li>
                        <a class="dropdown-item text-center text-danger py-2">
                            Gagal memuat notifikasi
                        </a>
                    </li>
                `;
            });
    }

    function markAsRead(notifId, element) {
        fetch("{{ route('notifikasi.baca') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ id: notifId })
        }).then(() => {
            element.classList.remove('fw-bold');
            const badge = element.querySelector('.badge');
            if (badge) {
                badge.remove();
            }
            updateNotificationCount();
        });
    }

    function updateNotificationCount() {
        const countBadge = document.getElementById('notif-count');
        const currentCount = parseInt(countBadge.textContent) || 0;
        const newCount = currentCount - 1;
        
        countBadge.textContent = newCount > 0 ? newCount : '';
        countBadge.style.display = newCount > 0 ? "inline-block" : "none";
    }

    // Auto-refresh every 60 seconds
    document.addEventListener("DOMContentLoaded", () => {
        loadNotifikasi();
        setInterval(loadNotifikasi, 60000);
    });
</script>
@endpush