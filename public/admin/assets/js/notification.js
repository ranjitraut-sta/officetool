/**
 * NotificationCache
 * Store paginated API notifications (always 5 per page)
 */
class NotificationCache {
    constructor() {
        this.notifications = [];
        this.unreadCount = 0;
    }

    add(notification) {
        if (!this.notifications.find((n) => n.id === notification.id)) {
            this.notifications.push(notification);
            if (!notification.read_at) this.unreadCount++;
        }
    }

    remove(id) {
        const idx = this.notifications.findIndex((n) => n.id === id);
        if (idx > -1) {
            if (!this.notifications[idx].read_at) this.unreadCount--;
            this.notifications.splice(idx, 1);
        }
    }

    markRead(id) {
        const notif = this.notifications.find((n) => n.id === id);
        if (notif && !notif.read_at) {
            notif.read_at = new Date().toISOString();
            this.unreadCount--;
        }
    }

    markAllRead() {
        this.notifications.forEach((n) => {
            if (!n.read_at) n.read_at = new Date().toISOString();
        });
        this.unreadCount = 0;
    }

    setCount(count) {
        this.unreadCount = count;
    }

    clear() {
        this.notifications = [];
        this.unreadCount = 0;
    }
}

/**
 * NotificationHandler
 * manages API notifications via AJAX polling (no WebSocket needed)
 */
class NotificationHandler {
    constructor(userId) {
        this.userId = userId;
        this.cache = new NotificationCache();

        this.currentPage = 1;
        this.lastPage = 1;
        this.perPage = 5;

        this.baseUrl = "/admin/notifications";

        this.bellIcon = document.getElementById("notifBell");
        this.notifyCount = document.getElementById("notifyCount");
        this.notificationPanel = document.getElementById("notificationPanel");
        this.notificationList = document.getElementById("notificationList");
        this.markAllReadBtn = document.getElementById("markAllReadBtn");

        this.init();
        this.startPolling();
    }

    /**
     * Start AJAX polling for unread count and notifications (no WebSocket needed)
     */
    startPolling() {
        this.loadUnreadCount();
        setInterval(() => {
            this.loadUnreadCount();
        }, 30000);
    }

    init() {
        this.bellIcon.addEventListener("click", (e) => {
            e.stopPropagation();
            this.togglePanel();
        });

        document.addEventListener("click", (e) => {
            if (
                !this.notificationPanel.contains(e.target) &&
                e.target !== this.bellIcon
            ) {
                this.closePanel();
            }
        });

        this.markAllReadBtn.addEventListener("click", () =>
            this.markAllAsRead()
        );
        this.notificationList.addEventListener("scroll", () =>
            this.handleInfiniteScroll()
        );

        this.loadUnreadCount();
    }

    togglePanel() {
        this.notificationPanel.style.display === "none"
            ? this.openPanel()
            : this.closePanel();
    }

    openPanel() {
        this.notificationPanel.style.display = "block";
        this.currentPage = 1;
        this.isFetching = false;
        this.renderNotifications();
    }

    closePanel() {
        this.notificationPanel.style.display = "none";
    }

    renderNotifications() {
        const shouldClearList = this.currentPage === 1;

        if (shouldClearList) {
            this.notificationList.innerHTML = "";
        }

        const existingWcIds = Array.from(
            this.notificationList.querySelectorAll("[data-notification-id]")
        ).map((el) => parseInt(el.dataset.notificationId));

        const start = (this.currentPage - 1) * this.perPage;
        const end = start + this.perPage;
        const paginatedFromApi = this.cache.notifications.slice(start, end);

        let hasApiNotifications = false;

        paginatedFromApi.forEach((n) => {
            if (!existingWcIds.includes(n.id)) {
                hasApiNotifications = true;
                const card = this.createCard(n, false);
                this.notificationList.appendChild(card);
            }
        });

        if (
            !hasApiNotifications &&
            shouldClearList
        ) {
            this.notificationList.innerHTML =
                '<div class="empty-state">No notifications</div>';
            return;
        }

        this.updatePagination();
    }

    updatePagination() {
    }

    handleInfiniteScroll() {
        const threshold = 200;
        const scrollTop = this.notificationList.scrollTop;
        const scrollHeight = this.notificationList.scrollHeight;
        const clientHeight = this.notificationList.clientHeight;

        if (
            scrollHeight - (scrollTop + clientHeight) < threshold &&
            this.currentPage < this.lastPage &&
            !this.isFetching
        ) {
            this.fetchNotifications(this.currentPage + 1);
        }
    }

    loadMore() {
        if (this.currentPage < this.lastPage && !this.isFetching) {
            this.fetchNotifications(this.currentPage + 1);
        }
    }

    fetchNotifications(page = 1) {
        if (this.isFetching) {
            return;
        }

        this.isFetching = true;
        const url = `${this.baseUrl}/list?page=${page}&per_page=${this.perPage}`;

        fetch(url)
            .then((res) => res.json())
            .then((data) => {
                let skippedCount = 0;
                let addedCount = 0;

                data.notifications.forEach((n) => {
                    if (this.cache.notifications.find((c) => c.id === n.id)) {
                        skippedCount++;
                        return;
                    }

                    this.cache.add(n);
                    addedCount++;
                });

                this.currentPage = page;
                this.lastPage = data.last_page;

                if (
                    skippedCount === data.notifications.length &&
                    page < data.last_page
                ) {
                    this.isFetching = false;
                    this.fetchNotifications(page + 1);
                    return;
                }

                this.updateBadge();
                this.renderNotifications();

                this.isFetching = false;
            })
            .catch((err) => {
                console.error("Failed to load notifications:", err);
                this.isFetching = false;
            });
    }

    createCard(notification, fromWebSocket = false) {
        const card = document.createElement("div");
        card.className = "chat-card" + (!notification.read_at ? " unread" : "");
        card.dataset.notificationId = notification.id;

        const titleIcon = notification.read_at
            ? '<i class="fa-solid fa-bell me-2 text-muted"></i>'
            : '<i class="fa-solid fa-bell me-2 text-danger"></i>';

        card.innerHTML = `
                    <div class="chat-info">
                        <div class="chat-name-role">
                            <span class="name">
                                ${titleIcon}
                                ${notification.title}
                            </span>
                        </div>
                        ${
                            notification.description
                                ? `<p class="chat-msg">${notification.description}</p>`
                                : ""
                        }

                        <div class="chat-meta">
                            <div class="chat-date">
                                <i class="fas fa-clock"></i> ${this.formatDate(
                                    notification.created_at
                                )}
                            </div>

                            <div class="notification-btn-group-action">
                                <button class=" chat-markread-btn${
                                    notification.read_at ? " read-done" : ""
                                }" title="Mark as Read" ${
            notification.read_at ? "disabled" : ""
        }>
                                  ${
                                      !notification.read_at
                                          ? '<i class="fa-solid fa-check"></i>'
                                          : ""
                                  }
                                </button>
                                <button class="chat-delete-btn delete" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;

        const markReadBtn = card.querySelector(".chat-markread-btn");
        const deleteBtn = card.querySelector(".chat-delete-btn");

        markReadBtn.addEventListener("click", (e) => {
            e.stopPropagation();

            if (!notification.read_at) {
                notification.read_at = true;
                this.markAsRead(notification.id, card);

                card.classList.remove("unread");
                card.querySelector(".new-badge")?.remove();

                const icon = card.querySelector(".chat-name-role .name i");
                icon.className = "fa-solid fa-bell me-2 text-muted";

                markReadBtn.classList.add("read-done");
                markReadBtn.disabled = true;
            }
        });

        deleteBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            this.deleteNotification(notification.id, card);
        });

        card.addEventListener("click", (e) => {
            if (
                e.target.closest(".chat-markread-btn") ||
                e.target.closest(".chat-delete-btn")
            )
                return;

            if (!notification.read_at) {
                notification.read_at = true;
                this.markAsRead(notification.id, card);

                card.classList.remove("unread");
                card.querySelector(".new-badge")?.remove();

                const icon = card.querySelector(".chat-name-role .name i");
                icon.className = "fa-solid fa-bell me-2 text-muted";

                markReadBtn.classList.add("read-done");
                markReadBtn.disabled = true;
            }

            if (notification?.url) {
                window.open(notification.url, "_blank");
            }
        });

        return card;
    }

    markAsRead(id, card) {
        fetch(`${this.baseUrl}/${id}/read`, {
            method: "GET",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                "X-Requested-With": "XMLHttpRequest",
            },
        })
            .then((res) => res.json())
            .then((data) => {
                if (!data.status) {
                    console.warn("Mark as read failed on server.");
                    return;
                }
                console.log("mark as read done");
                this.cache.markRead(id);

                card.classList.remove("unread");

                const markReadBtn = card.querySelector(".chat-markread-btn");
                if (markReadBtn) {
                    markReadBtn.classList.add("read-done");
                    markReadBtn.disabled = true;
                }

                card.querySelector(".new-badge")?.remove();

                const icon = card.querySelector(".chat-name-role .name i");
                if (icon) {
                    icon.className = "fa-solid fa-bell me-2 text-muted";
                }

                this.updateBadge();
            })
            .catch((err) => console.error("Mark as read failed:", err));
    }

    deleteNotification(id, card) {
        fetch(`${this.baseUrl}/${id}`, {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                "X-Requested-With": "XMLHttpRequest",
            },
        })
            .then((res) => res.json())
            .then((data) => {
                if (!data.status) {
                    console.warn("delete failed on server.");
                    return;
                }

                console.log("delete vayo data");
                this.cache.remove(id);
                card.remove();
                this.updateBadge();
                this.renderNotifications();
            })
            .catch((err) => console.error("Delete failed:", err));
    }

    markAllAsRead() {
        fetch(`${this.baseUrl}/mark-all-read`, {
            method: "GET",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                "X-Requested-With": "XMLHttpRequest",
            },
        })
            .then((res) => res.json())
            .then((data) => {
                if (!data.status) {
                    console.warn("mark all as read failed on server.");
                    return;
                }

                console.log("mark all read success");
                this.cache.markAllRead();

                document.querySelectorAll(".chat-card").forEach((card) => {
                    card.classList.remove("unread");

                    const markBtn = card.querySelector(".chat-markread-btn");
                    if (markBtn) {
                        markBtn.classList.add("read-done");
                        markBtn.disabled = true;
                    }

                    card.querySelector(".new-badge")?.remove();

                    const icon = card.querySelector(".chat-name-role .name i");
                    if (icon) {
                        icon.className = "fa-solid fa-bell me-2 text-muted";
                    }
                });

                this.updateBadge();
            })
            .catch((err) => console.error("Mark all as read failed:", err));
    }

    loadUnreadCount() {
        fetch(`${this.baseUrl}/unread-count`)
            .then((res) => res.json())
            .then((data) => {
                this.cache.setCount(data.unread_count);
                this.markAllReadBtn.style.display =
                    data.unread_count > 0 ? "inline-block" : "none";
                this.updateBadge();
                this.fetchNotifications(1);
            })
            .catch((err) => console.error("Failed to load count:", err));
    }

    updateBadge() {
        const total = this.cache.unreadCount || 0;

        this.notifyCount.textContent = total;
        this.notifyCount.style.display = total > 0 ? "flex" : "none";
        this.markAllReadBtn.style.display = total > 0 ? "inline-block" : "none";
    }

    formatDate(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffMs = now - date;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);
        const diffDays = Math.floor(diffMs / 86400000);

        if (diffMins < 1) return "Just now";
        if (diffMins < 60) return `${diffMins}m ago`;
        if (diffHours < 24) return `${diffHours}h ago`;
        if (diffDays < 7) return `${diffDays}d ago`;

        return date.toLocaleDateString("en-US", {
            month: "short",
            day: "numeric",
        });
    }
}

// Initialize
document.addEventListener("DOMContentLoaded", () => {
    if (!window.APP_USER) return;

    const userId = window.APP_USER.id;
    new NotificationHandler(userId);
});

function openPanel() {
    const panel = document.querySelector(".notification-panel");
    panel.style.display = "block";
    panel.style.animation = "slideDropDown 0.7s ease forwards";
}

function closePanel() {
    const panel = document.querySelector(".notification-panel");
    panel.style.animation = "";
    panel.style.display = "none";
}
