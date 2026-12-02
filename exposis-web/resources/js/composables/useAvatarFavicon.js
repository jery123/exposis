// resources/js/composables/useAvatarFavicon.js
import { onBeforeUnmount } from 'vue';

export function useAvatarFavicon(defaultFaviconUrl = '/favicon.ico') {
  const getFaviconLink = () => {
    let link = document.querySelector("link[rel*='icon']");
    if (!link) {
      link = document.createElement('link');
      link.rel = 'icon';
      document.head.appendChild(link);
    }
    return link;
  };

  const applyDataUrl = (dataUrl) => {
    const link = getFaviconLink();
    link.type = 'image/png';
    link.href = dataUrl;
  };

  const drawFallbackInitials = (ctx, size, name, showBadge) => {
    ctx.clearRect(0, 0, size, size);
    ctx.beginPath();
    ctx.arc(size / 2, size / 2, size / 2, 0, Math.PI * 2);
    ctx.fillStyle = '#4f46e5'; // Brand fallback color
    ctx.fill();

    const initials = (name || '?')
      .split(' ')
      .map((part) => part[0])
      .slice(0, 2)
      .join('')
      .toUpperCase();

    ctx.fillStyle = '#ffffff';
    ctx.font = 'bold 28px sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(initials, size / 2, size / 2 + 2);

    if (showBadge) drawUnreadDot(ctx, size);
  };

  const drawUnreadDot = (ctx, size) => {
    ctx.beginPath();
    ctx.arc(size - 12, 12, 10, 0, Math.PI * 2);
    ctx.fillStyle = '#ef4444';
    ctx.fill();
    ctx.lineWidth = 3;
    ctx.strokeStyle = '#ffffff';
    ctx.stroke();
  };

  /**
   * Sets the browser tab favicon to the sender/conversation avatar.
   * @param {string|null} avatarUrl - Public URL or data URI of the sender's profile picture
   * @param {string} senderName - Fallback name for initials if avatarUrl fails or is null
   * @param {boolean} showBadge - Draws a small red notification dot in the top-right corner
   */
  const setConversationFavicon = (avatarUrl, senderName = '', showBadge = true) => {
    const size = 64;
    const canvas = document.createElement('canvas');
    canvas.width = size;
    canvas.height = size;
    const ctx = canvas.getContext('2d');

    if (!avatarUrl) {
      drawFallbackInitials(ctx, size, senderName, showBadge);
      applyDataUrl(canvas.toDataURL('image/png'));
      return;
    }

    const img = new Image();
    img.crossOrigin = 'anonymous'; // Required if avatars are served from S3/CDN

    img.onload = () => {
      ctx.clearRect(0, 0, size, size);

      // Clip into a circle
      ctx.save();
      ctx.beginPath();
      ctx.arc(size / 2, size / 2, size / 2, 0, Math.PI * 2);
      ctx.closePath();
      ctx.clip();

      // Center-crop image to square
      const minSide = Math.min(img.width, img.height);
      const sx = (img.width - minSide) / 2;
      const sy = (img.height - minSide) / 2;
      ctx.drawImage(img, sx, sy, minSide, minSide, 0, 0, size, size);
      ctx.restore();

      if (showBadge) {
        drawUnreadDot(ctx, size);
      }

      applyDataUrl(canvas.toDataURL('image/png'));
    };

    img.onerror = () => {
      drawFallbackInitials(ctx, size, senderName, showBadge);
      applyDataUrl(canvas.toDataURL('image/png'));
    };

    img.src = avatarUrl;
  };

  const resetFavicon = () => {
    const link = getFaviconLink();
    link.href = defaultFaviconUrl;
  };

  onBeforeUnmount(() => {
    resetFavicon();
  });

  return {
    setConversationFavicon,
    resetFavicon,
  };
}