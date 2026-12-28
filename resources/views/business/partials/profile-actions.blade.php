<div class="profile-top-actions" aria-label="Rate and connect" style="position:relative;z-index:1;display:flex;flex-wrap:wrap;justify-content:center;gap:12px;padding:20px 16px;">
    <a data-track="review"
        href="{{ $business->review_url ?: (($previewMode ?? false) ? '#' : route('business.rating', $business->id)) }}"
        @if ($business->review_url) target="_blank" rel="noopener noreferrer" @endif
        style="display:flex;align-items:center;justify-content:center;flex:1 1 220px;max-width:420px;min-height:64px;padding:14px 22px;border:2px solid #fbbf24;border-radius:16px;background:linear-gradient(135deg,#fef3c7,#fbbf24);color:#422006;box-shadow:0 6px 22px rgba(245,158,11,.3);font-size:18px;font-weight:900;text-align:center;text-decoration:none;">
        ★ Rate &amp; Review
    </a>
    @if (filled($business->whatsapp_group_url))
        <a data-track="whatsapp_group" href="{{ $business->whatsapp_group_url }}" target="_blank" rel="noopener noreferrer"
            style="display:flex;align-items:center;justify-content:center;flex:1 1 220px;max-width:420px;min-height:64px;padding:14px 22px;border:2px solid #34d399;border-radius:16px;background:#047857;color:#fff;box-shadow:0 6px 22px rgba(4,120,87,.2);font-size:17px;font-weight:900;text-align:center;text-decoration:none;">
            Join WhatsApp Group ↗
        </a>
    @endif
</div>
