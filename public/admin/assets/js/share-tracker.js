// Share Tracking System
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("[data-share-platform]").forEach((button) => {
        button.addEventListener("click", function (e) {
            e.preventDefault();

            const platform = this.dataset.sharePlatform;
            const entityType = this.dataset.entityType;
            const entityId = this.dataset.entityId;
            const pageUrl = this.dataset.pageUrl || window.location.href;

            fetch("/share/generate", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]',
                    ).content,
                },
                body: JSON.stringify({
                    platform: platform,
                    entity_type: entityType,
                    entity_id: entityId,
                    page_url: pageUrl,
                }),
            })
                .then((response) => response.json())
                .then((data) => {
                    const shareUrl = data.share_url;
                    const title = this.dataset.shareTitle || document.title;
                    const cleanTitle = title
                        .replace(/&amp;/g, "&")
                        .replace(/&lt;/g, "<")
                        .replace(/&gt;/g, ">")
                        .replace(/&quot;/g, '"');
                    const encodedUrl = encodeURIComponent(shareUrl);
                    const encodedTitle = encodeURIComponent(cleanTitle);
                    let shareLink = "";

                    switch (platform) {
                        case "whatsapp":
                            shareLink = `https://wa.me/?text=${encodedTitle}%0A%0A${encodedUrl}`;
                            break;
                        case "facebook":
                            shareLink = `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`;
                            break;
                        case "twitter":
                            shareLink = `https://twitter.com/intent/tweet?url=${encodedUrl}&text=${encodedTitle}`;
                            break;
                        case "linkedin":
                            shareLink = `https://www.linkedin.com/sharing/share-offsite/?url=${encodedUrl}`;
                            break;
                        case "telegram":
                            shareLink = `https://t.me/share/url?url=${encodedUrl}&text=${encodedTitle}`;
                            break;
                    }

                    if (shareLink) {
                        window.open(
                            shareLink,
                            "_blank",
                            "width=600,height=400",
                        );
                    }
                });
        });
    });
});
