/**
 * PWA Install Handler - 1º de Agosto
 * Handles automatic install prompts across all devices
 */

(function () {
    'use strict';

    // Configuration
    const CONFIG = {
        bannerDelay: 3000,           // Show banner after 3 seconds
        bannerDismissKey: 'pwa-install-dismissed',
        bannerDismissExpiry: 7 * 24 * 60 * 60 * 1000, // 7 days
        iosBannerKey: 'ios-install-shown',
        iosBannerExpiry: 30 * 24 * 60 * 60 * 1000  // 30 days for iOS
    };

    let deferredPrompt = null;
    let isInstalled = false;

    // Check if app is already installed
    function checkIfInstalled() {
        // Check if running in standalone mode
        if (window.matchMedia('(display-mode: standalone)').matches) {
            isInstalled = true;
            return true;
        }
        // Check iOS standalone
        if (window.navigator.standalone === true) {
            isInstalled = true;
            return true;
        }
        return false;
    }

    // Check if banner was recently dismissed
    function wasBannerDismissed() {
        const dismissed = localStorage.getItem(CONFIG.bannerDismissKey);
        if (dismissed) {
            const dismissedTime = parseInt(dismissed, 10);
            if (Date.now() - dismissedTime < CONFIG.bannerDismissExpiry) {
                return true;
            }
        }
        return false;
    }

    // Dismiss banner
    function dismissBanner() {
        localStorage.setItem(CONFIG.bannerDismissKey, Date.now().toString());
        hideBanner();
    }

    // Create install banner HTML
    function createBanner() {
        const banner = document.createElement('div');
        banner.id = 'pwa-install-banner';
        banner.className = 'pwa-install-banner';
        banner.innerHTML = `
            <div class="pwa-banner-content">
                <div class="pwa-banner-icon">
                    <img src="/assets/img/logo.png" alt="1º de Agosto" onerror="this.src='/public/icons/icon-96x96.png'">
                </div>
                <div class="pwa-banner-text">
                    <strong>Instale a App 1º Agosto</strong>
                    <span>Acesso rápido e funciona offline</span>
                </div>
                <div class="pwa-banner-actions">
                    <button class="pwa-btn-install" onclick="window.pwaInstall()">
                        Instalar
                    </button>
                    <button class="pwa-btn-close" onclick="window.pwaDismiss()">
                        ✕
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(banner);

        // Add styles
        addBannerStyles();
    }

    // Create iOS specific banner
    function createIOSBanner() {
        const banner = document.createElement('div');
        banner.id = 'pwa-install-banner';
        banner.className = 'pwa-install-banner pwa-ios-banner';
        banner.innerHTML = `
            <div class="pwa-banner-content pwa-ios-content">
                <button class="pwa-btn-close pwa-ios-close" onclick="window.pwaDismiss()">✕</button>
                <div class="pwa-banner-icon">
                    <img src="/assets/img/logo.png" alt="1º de Agosto" onerror="this.src='/public/icons/icon-96x96.png'">
                </div>
                <div class="pwa-banner-text pwa-ios-text">
                    <strong>Instale a App 1º Agosto</strong>
                    <span>Toque em <span class="ios-share-icon">⬆</span> e depois em "Adicionar à Tela de Início"</span>
                </div>
            </div>
        `;
        document.body.appendChild(banner);
        addBannerStyles();
    }

    // Add CSS styles for banner
    function addBannerStyles() {
        if (document.getElementById('pwa-banner-styles')) return;

        const styles = document.createElement('style');
        styles.id = 'pwa-banner-styles';
        styles.textContent = `
            .pwa-install-banner {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: linear-gradient(135deg, #1a1a1a 0%, #0f0f0f 100%);
                border-top: 3px solid #dc2626;
                padding: 16px;
                z-index: 99999;
                box-shadow: 0 -4px 20px rgba(0,0,0,0.3);
                animation: slideUp 0.3s ease-out;
            }
            
            @keyframes slideUp {
                from { transform: translateY(100%); opacity: 0; }
                to { transform: translateY(0); opacity: 1; }
            }
            
            .pwa-banner-content {
                max-width: 600px;
                margin: 0 auto;
                display: flex;
                align-items: center;
                gap: 16px;
            }
            
            .pwa-banner-icon img {
                width: 48px;
                height: 48px;
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
            }
            
            .pwa-banner-text {
                flex: 1;
                color: #fff;
            }
            
            .pwa-banner-text strong {
                display: block;
                font-size: 16px;
                font-weight: 600;
                margin-bottom: 2px;
            }
            
            .pwa-banner-text span {
                font-size: 13px;
                color: #9ca3af;
            }
            
            .pwa-banner-actions {
                display: flex;
                align-items: center;
                gap: 12px;
            }
            
            .pwa-btn-install {
                background: linear-gradient(135deg, #dc2626, #991b1b);
                color: #fff;
                border: none;
                padding: 10px 24px;
                border-radius: 8px;
                font-weight: 600;
                font-size: 14px;
                cursor: pointer;
                transition: all 0.2s;
                box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
            }
            
            .pwa-btn-install:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(220, 38, 38, 0.5);
            }
            
            .pwa-btn-close {
                background: transparent;
                border: none;
                color: #6b7280;
                font-size: 20px;
                cursor: pointer;
                padding: 8px;
                line-height: 1;
                transition: color 0.2s;
            }
            
            .pwa-btn-close:hover {
                color: #fff;
            }
            
            /* iOS specific styles */
            .pwa-ios-banner {
                bottom: auto;
                top: 0;
                border-top: none;
                border-bottom: 3px solid #dc2626;
                animation: slideDown 0.3s ease-out;
            }
            
            @keyframes slideDown {
                from { transform: translateY(-100%); opacity: 0; }
                to { transform: translateY(0); opacity: 1; }
            }
            
            .pwa-ios-content {
                flex-direction: column;
                text-align: center;
                padding: 8px 0;
                position: relative;
            }
            
            .pwa-ios-text {
                text-align: center;
            }
            
            .pwa-ios-close {
                position: absolute;
                top: -8px;
                right: 0;
            }
            
            .ios-share-icon {
                display: inline-block;
                background: #007aff;
                color: #fff;
                padding: 2px 6px;
                border-radius: 4px;
                font-size: 12px;
            }
            
            /* Mobile adjustments */
            @media (max-width: 480px) {
                .pwa-banner-content {
                    flex-wrap: wrap;
                    justify-content: center;
                    text-align: center;
                }
                
                .pwa-banner-text {
                    width: 100%;
                    order: 2;
                }
                
                .pwa-banner-icon {
                    order: 1;
                }
                
                .pwa-banner-actions {
                    order: 3;
                    width: 100%;
                    justify-content: center;
                    margin-top: 8px;
                }
            }
        `;
        document.head.appendChild(styles);
    }

    // Show banner
    function showBanner() {
        if (checkIfInstalled() || wasBannerDismissed()) return;

        const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
        const isInStandaloneMode = ('standalone' in window.navigator) && window.navigator.standalone;

        // Don't show if already in standalone mode
        if (isInStandaloneMode) return;

        if (isIOS) {
            // Check if iOS banner was shown recently
            const iosShown = localStorage.getItem(CONFIG.iosBannerKey);
            if (iosShown && Date.now() - parseInt(iosShown, 10) < CONFIG.iosBannerExpiry) {
                return;
            }
            createIOSBanner();
            localStorage.setItem(CONFIG.iosBannerKey, Date.now().toString());
        } else if (deferredPrompt) {
            createBanner();
        }
    }

    // Hide banner
    function hideBanner() {
        const banner = document.getElementById('pwa-install-banner');
        if (banner) {
            banner.style.animation = 'slideDown 0.3s ease-in reverse';
            setTimeout(() => banner.remove(), 300);
        }
    }

    // Install PWA
    window.pwaInstall = async function () {
        if (!deferredPrompt) {
            // For browsers that don't support beforeinstallprompt
            alert('Para instalar:\n\n• Chrome/Edge: Menu ⋮ → "Instalar aplicativo"\n• Safari/iOS: Partilhar ⬆ → "Adicionar à Tela de Início"');
            return;
        }

        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;

        console.log('[PWA] Install outcome:', outcome);

        if (outcome === 'accepted') {
            hideBanner();
        }

        deferredPrompt = null;
    };

    // Dismiss banner
    window.pwaDismiss = function () {
        dismissBanner();
    };

    // Register Service Worker
    async function registerServiceWorker() {
        if ('serviceWorker' in navigator) {
            try {
                const registration = await navigator.serviceWorker.register('/sw.js', {
                    scope: '/'
                });
                console.log('[PWA] Service Worker registered:', registration.scope);

                // Check for updates
                registration.addEventListener('updatefound', () => {
                    const newWorker = registration.installing;
                    newWorker.addEventListener('statechange', () => {
                        if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                            showUpdateNotification();
                        }
                    });
                });
            } catch (error) {
                console.log('[PWA] Service Worker registration failed:', error);
            }
        }
    }

    // Show update notification
    function showUpdateNotification() {
        const notification = document.createElement('div');
        notification.className = 'pwa-update-notification';
        notification.innerHTML = `
            <span>Nova versão disponível!</span>
            <button onclick="location.reload()">Atualizar</button>
        `;
        notification.style.cssText = `
            position: fixed;
            top: 16px;
            right: 16px;
            background: #2563eb;
            color: white;
            padding: 12px 16px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 99999;
            box-shadow: 0 4px 20px rgba(37, 99, 235, 0.4);
        `;
        notification.querySelector('button').style.cssText = `
            background: white;
            color: #2563eb;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
        `;
        document.body.appendChild(notification);
    }

    // Initialize
    function init() {
        // Don't run if already installed
        if (checkIfInstalled()) {
            console.log('[PWA] App is already installed');
            return;
        }

        // Register service worker
        registerServiceWorker();

        // Listen for install prompt
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            console.log('[PWA] Install prompt available');

            // Show banner after delay
            setTimeout(showBanner, CONFIG.bannerDelay);
        });

        // Listen for successful install
        window.addEventListener('appinstalled', () => {
            console.log('[PWA] App installed');
            isInstalled = true;
            hideBanner();
            deferredPrompt = null;
        });

        // For iOS, show banner after delay
        const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
        if (isIOS && !checkIfInstalled()) {
            setTimeout(showBanner, CONFIG.bannerDelay);
        }
    }

    // Run when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
