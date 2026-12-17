@once
    <style id="lf-find-lawyer-modal-styles">
        .lf-fl-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 2147483640;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        .lf-fl-modal-overlay.is-open {
            display: flex;
        }

        .lf-fl-modal-card {
            position: relative;
            width: 100%;
            max-width: 460px;
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 28px 26px 24px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
            animation: lfFlModalIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        @keyframes lfFlModalIn {
            from {
                opacity: 0;
                transform: translateY(10px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .lf-fl-close-btn {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 34px;
            height: 34px;
            padding: 0;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .lf-fl-close-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
            border-color: #cbd5e1;
        }

        .lf-fl-close-btn:focus-visible {
            outline: 2px solid #0f766e;
            outline-offset: 2px;
        }

        .lf-fl-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
            padding-right: 36px;
        }

        .lf-fl-icon-badge {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #000000;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .lf-fl-soon-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 999px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .lf-fl-title {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 21px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .lf-fl-desc {
            margin: 0 0 18px;
            font-size: 14px;
            line-height: 1.6;
            color: #475569;
        }

        .lf-fl-features {
            list-style: none;
            margin: 0 0 22px;
            padding: 14px 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .lf-fl-features li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            font-weight: 500;
            color: #1e293b;
        }

        .lf-fl-features li i {
            color: #0f766e;
            font-size: 14px;
            flex-shrink: 0;
        }

        .lf-fl-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .lf-fl-btn-primary {
            flex: 1 1 140px;
            padding: 11px 18px;
            border-radius: 10px;
            border: 1px solid #000000;
            background: #000000;
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            transition: background-color 0.15s ease;
        }

        .lf-fl-btn-primary:hover {
            background: #18181b;
        }

        .lf-fl-btn-secondary {
            flex: 1 1 170px;
            padding: 11px 16px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a !important;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none !important;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .lf-fl-btn-secondary:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        @media (max-width: 480px) {
            .lf-fl-modal-card {
                padding: 24px 18px 20px;
                border-radius: 16px;
            }

            .lf-fl-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .lf-fl-btn-primary,
            .lf-fl-btn-secondary {
                flex: none;
                width: 100%;
            }
        }
    </style>

    <div id="lfFindLawyerModal" class="lf-fl-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="lfFindLawyerModalTitle" aria-hidden="true">
        <div class="lf-fl-modal-card">
            <button type="button" class="lf-fl-close-btn" id="lfFindLawyerCloseBtn" onclick="closeFindLawyerModal()" aria-label="Close Find a Lawyer modal">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>

            <div class="lf-fl-header">
                <div class="lf-fl-icon-badge">
                    <i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>
                </div>
                <div>
                    <span class="lf-fl-soon-pill">
                        <i class="fa-regular fa-clock" aria-hidden="true"></i> Coming Soon
                    </span>
                    <h3 class="lf-fl-title" id="lfFindLawyerModalTitle">Find a Lawyer</h3>
                </div>
            </div>

            <p class="lf-fl-desc">
                We are building a verified directory of practising Ghanaian lawyers across every practice area so you can connect with trusted legal counsel directly on Legals Forum.
            </p>

            <ul class="lf-fl-features">
                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Verified practising lawyers across Ghana</li>
                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Search by practice area &amp; location</li>
                <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Direct consultation requests</li>
            </ul>

            <div class="lf-fl-actions">
                <button type="button" class="lf-fl-btn-primary" onclick="closeFindLawyerModal()">Got It</button>
                <a href="{{ route('chatroom.index') }}" class="lf-fl-btn-secondary">
                    Explore Legal Chatroom <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var modal = document.getElementById('lfFindLawyerModal');
            var closeBtn = document.getElementById('lfFindLawyerCloseBtn');

            window.openFindLawyerModal = function () {
                if (!modal) {
                    return;
                }
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                if (closeBtn) {
                    closeBtn.focus();
                }
            };

            window.closeFindLawyerModal = function () {
                if (!modal) {
                    return;
                }
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            };

            if (modal) {
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) {
                        window.closeFindLawyerModal();
                    }
                });
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && modal && modal.classList.contains('is-open')) {
                    window.closeFindLawyerModal();
                }
            });
        })();
    </script>
@endonce
