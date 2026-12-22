/**
 * NotificationCache
 * Store paginated API notifications (always 5 per page)
 * Pagination logic is independent of WebSocket notifications
 */
class NotificationCache {
    constructor() {
        this.notifications = [];
        this.unreadCount = 0;
    }

    /**
     * Adds a notification to the cache if it doesn't already exist.
     * Increments unreadCount if the notification is unread.
     * @param {Object} notification - Notification object {id, read_at, ...}.
     */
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
 * WebSocketCache
 * Store real-time WebSocket notifications
 * Display these FIRST with "New Notification" banner
 * Independent from pagination cache
 */
class WebSocketCache {
    constructor() {
        this.notifications = [];
        this.unreadCount = 0;

        // Bind methods to preserve 'this' context
        this.add = this.add.bind(this);
        this.remove = this.remove.bind(this);
        this.markRead = this.markRead.bind(this);
        this.markAllRead = this.markAllRead.bind(this);
        this.getUnread = this.getUnread.bind(this);
        this.exists = this.exists.bind(this);
    }

    /**
     * Adds a notification to the cache if it doesn't already exist.
     * Adds new notifications to the top of the list.
     * Increments unreadCount if the notification is unread.
     * @param {Object} notification - Notification object {id, read_at, ...}.
     */
    add(notification) {
        console.log("📍 WebSocketCache.add called with:", notification);

        // Check for duplicates by ID
        if (!this.notifications.find((n) => n.id === notification.id)) {
            this.notifications.unshift(notification); // Add to top
            if (!notification.read_at) this.unreadCount++;

            console.log(
                `%c🟢 WS Cache Add`,
                "color: #0aa; font-weight: bold;",
                {
                    added: notification,
                    totalInCache: this.notifications.length,
                    unread: this.unreadCount,
                }
            );
        } else {
            console.log(
                "⚠️ Duplicate notification, skipping:",
                notification.id
            );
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

    clear() {
        this.notifications = [];
        this.unreadCount = 0;
    }

    // Get all unread WS notifications
    getUnread() {
        return this.notifications.filter((n) => !n.read_at);
    }

    /**
     * Checks if a notification with the given ID exists in the cache.
     * @param {number|string} id - ID of the notification to check.
     * @returns {boolean} - True if the notification exists, false otherwise.
     */
    exists(id) {
        return this.notifications.some((n) => n.id === id);
    }
}

/**
 * WebSocketNotification
 * Transport layer for real-time notifications
 */
class WebSocketNotification {
    /**
     * @param {string|number} userId
     * @param {Function} onNewNotification
     */
    constructor(userId, onNewNotification) {
        this.userId = userId;
        this.onNewNotification = onNewNotification;

        this.ws = null;
        this.reconnectAttempts = 0;
        this.maxReconnects = 2;
        this.reconnectDelay = 2000;
    }

    connect(wsUrl) {
        console.log("🔌 Connecting to WebSocket:", wsUrl);

        this.ws = new WebSocket(wsUrl);

        this.ws.onopen = () => {
            console.log("✅ WebSocket connected");

            this.identify();
        };

        this.ws.onmessage = (event) => {
            this.handleMessage(event.data);
        };

        this.ws.onclose = (event) => {
            console.warn(
                "⚠️ WebSocket closed",
                "code:",
                event.code,
                "reason:",
                event.reason || "(no reason)",
                "clean:",
                event.wasClean
            );

            this.reconnect(wsUrl);
        };

        this.ws.onerror = (error) => {
            console.error("❌ WebSocket error:", error);
        };
    }

    identify() {
        const payload = {
            type: "identify",
            userId: this.userId,
        };

        console.log("📤 Sending identify payload:", payload);
        this.send(payload);
    }

    handleMessage(rawData) {
        console.log("📥 Raw WS message:", rawData);

        let data;
        try {
            data = JSON.parse(rawData);
        } catch {
            console.error("❌ Invalid JSON from WS:", rawData);
            return;
        }

        console.log("📦 Parsed WS message:", data);

        if (data.payload) {
            console.log("🔔 Notification received:", data.payload);
            this.onNewNotification(data.payload);
        }
        // Also support legacy format: { type: 'notification', payload: {...} }
        else if (data.type === "notification" && data.payload) {
            console.log("🔔 Notification received:", data.payload);
            this.onNewNotification(data.payload);
        } else {
            console.warn("⚠️ Unknown message format:", data);
        }
    }

    reconnect(wsUrl) {
        if (this.reconnectAttempts >= this.maxReconnects) {
            console.error("❌ Max WebSocket reconnect attempts reached");
            return;
        }

        this.reconnectAttempts++;
        const delay = this.reconnectDelay * this.reconnectAttempts;

        console.warn(
            `🔄 Reconnecting in ${delay}ms (attempt ${this.reconnectAttempts})`
        );

        setTimeout(() => this.connect(wsUrl), delay);
    }

    send(data) {
        if (!this.ws || this.ws.readyState !== WebSocket.OPEN) {
            console.warn("⚠️ WS not open. Message not sent:", data);
            return;
        }

        this.ws.send(JSON.stringify(data));
    }

    disconnect() {
        if (this.ws) {
            this.ws.close();
            this.ws = null;
        }
    }
}

/**
 * NotificationHandler
 * manages both NotificationCache (API) and WebSocketCache (real-time)
 */
class NotificationHandler {
    constructor(userId, wsUrl) {
        this.userId = userId;
        this.cache = new NotificationCache(); // API paginated cache
        this.wcCache = new WebSocketCache(); // WebSocket real-time cache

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
        this.wsInit(wsUrl);
    }

    init() {
        this.bellIcon.addEventListener("click", (e) => {
            e.stopPropagation();
            this.togglePanel();
        });

        document.addEventListener("click", (e) => {
            // Close panel when clicking outside
            if (
                !this.notificationPanel.contains(e.target) &&
                e.target !== this.bellIcon
            ) {
                this.closePanel();
            }
        });

        // inititalizae the MARKALLREAD & loadMore button for fast ui.
        this.markAllReadBtn.addEventListener("click", () =>
            this.markAllAsRead()
        );
        this.notificationList.addEventListener("scroll", () =>
            this.handleInfiniteScroll()
        );

        this.loadUnreadCount(); // the the count of unread and some notification to store in cache.
    }

    wsInit(wsUrl) {
        this.ws = new WebSocketNotification(this.userId, (notification) => {
            // console.log("🔥 CALLBACK TRIGGERED:", notification);
            // Ensure wcCache exists before calling
            if (this.wcCache) {
                this.handleWsNotification(notification);
            } else {
                console.error("❌ wcCache not initialized!");
            }
        });

        this.ws.connect(wsUrl);
    }

    /**
     * Store server's unread count as the source of truth
     */
    setServerUnreadCount(count) {
        this.serverUnreadCount = count;
    }

    /**
     * Handle incoming WebSocket notification
     * Store in wcCache only, increment server unread count
     */
    handleWsNotification(payload) {
        const normalized = this.normalizeWsNotification(payload);

        // CRITICAL: Check if this notification already exists in API cache
        const existsInApiCache = this.cache.notifications.find(
            (n) => n.id === normalized.id
        );

        if (existsInApiCache) {
            console.log(
                "⚠️ Notification already in API cache, skipping WC cache:",
                normalized.id
            );
            return;
        }

        // Safety check
        if (!this.wcCache) {
            console.error("❌ wcCache is undefined!");
            return;
        }

        // Just add to wcCache
        this.wcCache.add(normalized);

        // console.log("wc cached notification", normalized);

        // Increment server unread count (new notification from WS)
        this.serverUnreadCount++;

        // updateBadge will display server's unread count
        this.updateBadge();

        if (this.notificationPanel.style.display === "block") {
            this.renderNotifications();
        }
    }

    /**
     * Convert WebSocket notification format to API format
     * WS: { id, title, description,url, timestamp }
     * API: { id, title, description, url }
     */
    normalizeWsNotification(payload) {
        return {
            id: payload.id,
            title: payload.title,
            description: payload.description,
            url: payload.url,
            created_at: payload.timestamp,
            read_at: null,
        };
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

    /**
     * Main render function
     * Shows all WC notifications at top, then accumulated API notifications
     * On first open: Clear and show WC + first 5 API
     * On load more: Keep existing, append next 5 API
     */
    renderNotifications() {
        // ALWAYS check if we need to clear (only on first page open)
        // But we'll track this differently - only truly clear on initial open
        const shouldClearList = this.currentPage === 1;

        if (shouldClearList) {
            this.notificationList.innerHTML = "";
        }

        // ALWAYS show WC notifications at the top, regardless of current page
        // But only add them if they're not already in the DOM
        const existingWcIds = Array.from(
            this.notificationList.querySelectorAll("[data-notification-id]")
        ).map((el) => parseInt(el.dataset.notificationId));

        this.wcCache.notifications.forEach((n) => {
            // Only add if not already in DOM
            if (!existingWcIds.includes(n.id)) {
                const card = this.createCard(n, true);
                // Insert at the beginning if there are existing cards
                if (this.notificationList.firstChild && !shouldClearList) {
                    this.notificationList.insertBefore(
                        card,
                        this.notificationList.firstChild
                    );
                } else {
                    this.notificationList.appendChild(card);
                }
            }
        });

        // Get and append API notifications for current page
        const start = (this.currentPage - 1) * this.perPage;
        const end = start + this.perPage;
        const paginatedFromApi = this.cache.notifications.slice(start, end);

        let hasApiNotifications = false;

        paginatedFromApi.forEach((n) => {
            // Skip if already in WS cache or already in DOM
            if (!this.wcCache.exists(n.id) && !existingWcIds.includes(n.id)) {
                hasApiNotifications = true;
                const card = this.createCard(n, false);
                this.notificationList.appendChild(card);
            }
        });

        // Empty state only when truly empty
        if (
            this.wcCache.notifications.length === 0 &&
            !hasApiNotifications &&
            shouldClearList
        ) {
            this.notificationList.innerHTML =
                '<div class="empty-state">No notifications</div>';
            return;
        }

        this.updatePagination();
    }

    /**
     * Update pagination - independent of WebSocket cache
     * Based only on lastPage from API
     */
    updatePagination() {
        const totalPages = this.lastPage;
    }

    /**
     * Infinite scroll handler
     * Load next page when user scrolls near bottom
     */
    handleInfiniteScroll() {
        const threshold = 200; // pixels from bottom
        const scrollTop = this.notificationList.scrollTop;
        const scrollHeight = this.notificationList.scrollHeight;
        const clientHeight = this.notificationList.clientHeight;

        // If user is near bottom and we have more pages
        if (
            scrollHeight - (scrollTop + clientHeight) < threshold &&
            this.currentPage < this.lastPage &&
            !this.isFetching
        ) {
            // console.log(
            //     `📜 Infinite scroll triggered - loading page ${
            //         this.currentPage + 1
            //     }`
            // );
            this.fetchNotifications(this.currentPage + 1);
        }
    }

    /**
     * Load more handler (for manual button click if needed)
     */
    loadMore() {
        if (this.currentPage < this.lastPage && !this.isFetching) {
            this.fetchNotifications(this.currentPage + 1);
        }
    }

    /**
     * Fetch from API and store in cache
     * Prevent duplicates: check against both caches before adding
     */
    fetchNotifications(page = 1) {
        // Prevent multiple concurrent fetches
        if (this.isFetching) {
            console.warn("⚠️ Already fetching, skipping this request");
            return;
        }

        this.isFetching = true;
        const url = `${this.baseUrl}/list?page=${page}&per_page=${this.perPage}`;

        // console.log(`🔄 Fetching API notifications page ${page}`);

        fetch(url)
            .then((res) => res.json())
            .then((data) => {
                // console.log(
                //     `📥 API returned ${data.notifications.length} notifications for page ${page}`
                // );

                // Add to cache, skip if already exists
                let skippedCount = 0;
                let addedCount = 0;

                data.notifications.forEach((n) => {
                    // Skip if already in API cache
                    if (this.cache.notifications.find((c) => c.id === n.id)) {
                        // console.log(`  ⏭️  Skip (in API cache): id=${n.id}`);
                        skippedCount++;
                        return;
                    }

                    // Skip if in WC cache (don't re-add from API)
                    if (this.wcCache.exists(n.id)) {
                        // console.log(`  ⏭️  Skip (in WC cache): id=${n.id}`);
                        skippedCount++;
                        return;
                    }

                    // console.log(`  ✅ Add to API cache: id=${n.id}`);
                    this.cache.add(n);
                    addedCount++;
                });

                // console.log(
                //     `   Summary: Added=${addedCount}, Skipped=${skippedCount}`
                // );

                this.currentPage = page;
                this.lastPage = data.last_page;

                // If all notifications on this page were skipped (already in cache/WC),
                // automatically fetch next page
                if (
                    skippedCount === data.notifications.length &&
                    page < data.last_page
                ) {
                    // console.log(
                    //     `⏳ All notifications skipped on page ${page}, fetching next page automatically`
                    // );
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

    /**
     * Create notification card
     * @param {Object} notification
     * @param {Boolean} fromWebSocket - true if from WS, false if from API
     */
    createCard(notification, fromWebSocket = false) {
        const card = document.createElement("div");
        card.className = "chat-card" + (!notification.read_at ? " unread" : "");
        card.dataset.notificationId = notification.id;

        // Icon for title: bell (unread) or bell-slash (read)
        const titleIcon = notification.read_at
            ? '<i class="fa-solid fa-bell me-2 text-muted"></i>'
            : '<i class="fa-solid fa-bell me-2 text-danger"></i>';

        // Red dot for new notifications only if fromWebSocket and unread
        const newBadge =
            fromWebSocket && !notification.read_at
                ? '<span class="new-badge">new</span>'
                : "";

        card.innerHTML = `

                    <div class="chat-info">
                        <div class="chat-name-role">
                            <span class="name">
                                ${titleIcon}
                                ${notification.title}
                            </span>

                        </div>
                            ${newBadge}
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

        // Mark Read button click
        markReadBtn.addEventListener("click", (e) => {
            e.stopPropagation();

            if (!notification.read_at) {
                notification.read_at = true;
                this.markAsRead(notification.id, card);

                card.classList.remove("unread");
                card.querySelector(".new-badge")?.remove();

                // Change title icon to bell-slash muted
                const icon = card.querySelector(".chat-name-role .name i");
                icon.className = "fa-solid fa-bell me-2 text-muted";

                // Make button green and disable it
                markReadBtn.classList.add("read-done");
                markReadBtn.disabled = true;
            }
        });

        // Delete button click
        deleteBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            this.deleteNotification(notification.id, card);
        });

        // Card click (except buttons)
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

                // Also update markReadBtn state for consistency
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
                    return; // Stop here if failed
                }
                console.log("mark as read done");
                this.cache.markRead(id);
                this.wcCache.markRead(id);

                // Decrement server unread count in real time
                if (this.serverUnreadCount > 0) {
                    this.serverUnreadCount--;
                }

                card.classList.remove("unread");

                // Update the mark read button state
                const markReadBtn = card.querySelector(".chat-markread-btn");
                if (markReadBtn) {
                    markReadBtn.classList.add("read-done");
                    markReadBtn.disabled = true;
                }

                // Remove new badge if exists
                card.querySelector(".new-badge")?.remove();

                // Update icon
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
                    return; // Stop here if failed
                }

                console.log("delete vayo data");
                this.cache.remove(id);
                this.wcCache.remove(id);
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
                    return; // Stop here if failed
                }

                console.log("mark all read success");
                this.cache.markAllRead();
                this.wcCache.markAllRead();

                // Reset server unread count to 0
                this.serverUnreadCount = 0;

                document.querySelectorAll(".chat-card").forEach((card) => {
                    card.classList.remove("unread");

                    // Update mark read button
                    const markBtn = card.querySelector(".chat-markread-btn");
                    if (markBtn) {
                        markBtn.classList.add("read-done");
                        markBtn.disabled = true;
                    }

                    // Remove new badge
                    card.querySelector(".new-badge")?.remove();

                    // Update icon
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
                // console.log(`📥 Server unread count: ${data.unread_count}`);
                this.setServerUnreadCount(data.unread_count);
                this.markAllReadBtn.style.display =
                    data.unread_count > 0 ? "inline-block" : "none";
                this.updateBadge();
                this.fetchNotifications(1);
            })
            .catch((err) => console.error("Failed to load count:", err));
    }

    updateBadge() {
        // Display server's unread count (universal source of truth)
        const total = this.serverUnreadCount || 0;

        // console.log(`📊 Badge Calculation: serverUnreadCount=${total}`);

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
    // const userId = "1";
    if (!window.APP_USER) return;

    const userId = window.APP_USER.id; // already string
    const wsUrl = "ws://192.168.10.5:5000/ws";
    new NotificationHandler(userId, wsUrl);
});

function openPanel() {
    const panel = document.querySelector(".notification-panel");
    panel.style.display = "block"; // show the panel
    panel.style.animation = "slideDropDown 0.7s ease forwards"; // trigger animation
}

function closePanel() {
    const panel = document.querySelector(".notification-panel");
    panel.style.animation = ""; // remove animation to avoid animation on close
    panel.style.display = "none"; // instantly hide panel
}
