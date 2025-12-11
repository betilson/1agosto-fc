/**
 * PWA Splash Screen - 1º de Agosto
 * Shows loading animation when app starts
 */

(function () {
    'use strict';

    // Only show splash for PWA mode
    const isPWA = window.matchMedia('(display-mode: standalone)').matches ||
        window.navigator.standalone === true;

    if (!isPWA) return;

    // Create splash screen
    function createSplash() {
        const splash = document.createElement('div');
        splash.id = 'pwa-splash';
        splash.innerHTML = `
            <div class="splash-content">
                <div class="splash-logo">
                    <img src="/assets/img/logo.png" alt="1º de Agosto" onerror="this.src='/public/icons/icon-192x192.png'">
                </div>
                <div class="splash-title">1º de Agosto</div>
                <div class="splash-subtitle">Clube Desportivo</div>
                <div class="splash-loader">
                    <div class="loader-bar"></div>
                </div>
                <div class="splash-text">A carregar...</div>
            </div>
        `;
        document.body.insertBefore(splash, document.body.firstChild);
        addSplashStyles();
    }

    // Add splash styles
    function addSplashStyles() {
        const styles = document.createElement('style');
        styles.id = 'pwa-splash-styles';
        styles.textContent = `
            #pwa-splash {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(180deg, #0f0f0f 0%, #1a1a1a 50%, #0f0f0f 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 999999;
                transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
            }
            
            #pwa-splash.hidden {
                opacity: 0;
                visibility: hidden;
            }
            
            .splash-content {
                text-align: center;
                animation: fadeInUp 0.6s ease-out;
            }
            
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .splash-logo {
                margin-bottom: 24px;
                animation: pulse 2s infinite;
            }
            
            @keyframes pulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.05); }
            }
            
            .splash-logo img {
                width: 120px;
                height: 120px;
                border-radius: 24px;
                box-shadow: 0 8px 32px rgba(220, 38, 38, 0.4);
            }
            
            .splash-title {
                color: #fff;
                font-size: 28px;
                font-weight: 700;
                margin-bottom: 4px;
                text-shadow: 0 2px 8px rgba(0,0,0,0.5);
            }
            
            .splash-subtitle {
                color: #dc2626;
                font-size: 14px;
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 3px;
                margin-bottom: 32px;
            }
            
            .splash-loader {
                width: 200px;
                height: 4px;
                background: rgba(255,255,255,0.1);
                border-radius: 2px;
                overflow: hidden;
                margin: 0 auto 16px;
            }
            
            .loader-bar {
                height: 100%;
                width: 0%;
                background: linear-gradient(90deg, #dc2626, #ef4444, #dc2626);
                background-size: 200% 100%;
                border-radius: 2px;
                animation: loadProgress 2s ease-out forwards, shimmer 1s linear infinite;
            }
            
            @keyframes loadProgress {
                0% { width: 0%; }
                50% { width: 60%; }
                100% { width: 100%; }
            }
            
            @keyframes shimmer {
                0% { background-position: 200% 0; }
                100% { background-position: -200% 0; }
            }
            
            .splash-text {
                color: #6b7280;
                font-size: 13px;
            }
            
            /* iOS Safe Area */
            @supports (padding-top: env(safe-area-inset-top)) {
                #pwa-splash {
                    padding-top: env(safe-area-inset-top);
                    padding-bottom: env(safe-area-inset-bottom);
                }
            }
        `;
        document.head.appendChild(styles);
    }

    // Hide splash when page is ready
    function hideSplash() {
        const splash = document.getElementById('pwa-splash');
        if (splash) {
            splash.classList.add('hidden');
            setTimeout(() => splash.remove(), 500);
        }
    }

    // Initialize
    function init() {
        createSplash();

        // Hide splash when page is fully loaded
        if (document.readyState === 'complete') {
            setTimeout(hideSplash, 1500);
        } else {
            window.addEventListener('load', () => {
                setTimeout(hideSplash, 1000);
            });
        }
    }

    // Run immediately
    init();
})();
