(function () {
    const reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const finePointerQuery = window.matchMedia('(hover: hover) and (pointer: fine)');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function initNavigation() {
        const siteHeader = document.getElementById('site-header');
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const sideMenuBackdrop = document.getElementById('side-menu-backdrop');
        const sideMenuPanel = document.getElementById('side-menu-panel');
        const sideMenuClose = document.getElementById('side-menu-close');
        let sideMenuCloseTimer = null;

        function isSideMenuOpen() {
            return Boolean(mobileMenu && !mobileMenu.classList.contains('hidden'));
        }

        function updateHeader() {
            if (!siteHeader) return;
            siteHeader.classList.toggle('header-scrolled', window.scrollY > 16 || isSideMenuOpen());
        }

        function openSideMenu() {
            if (!mobileMenu || !sideMenuPanel || !sideMenuBackdrop || !mobileMenuBtn) return;
            clearTimeout(sideMenuCloseTimer);
            mobileMenu.classList.remove('hidden');
            mobileMenu.setAttribute('aria-hidden', 'false');
            mobileMenuBtn.classList.add('is-open');
            mobileMenuBtn.setAttribute('aria-expanded', 'true');
            document.body.classList.add('overflow-hidden');
            updateHeader();

            requestAnimationFrame(() => {
                sideMenuBackdrop.classList.remove('opacity-0');
                sideMenuBackdrop.classList.add('opacity-100');
                sideMenuPanel.classList.remove('-translate-x-full');
                sideMenuPanel.classList.add('translate-x-0');
            });

            if (sideMenuClose) {
                setTimeout(() => sideMenuClose.focus(), 80);
            }
        }

        function closeSideMenu() {
            if (!mobileMenu || !sideMenuPanel || !sideMenuBackdrop || !mobileMenuBtn || !isSideMenuOpen()) return;
            sideMenuBackdrop.classList.add('opacity-0');
            sideMenuBackdrop.classList.remove('opacity-100');
            sideMenuPanel.classList.add('-translate-x-full');
            sideMenuPanel.classList.remove('translate-x-0');
            mobileMenuBtn.classList.remove('is-open');
            mobileMenuBtn.setAttribute('aria-expanded', 'false');
            mobileMenu.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');

            const delay = reducedMotionQuery.matches ? 0 : 260;
            clearTimeout(sideMenuCloseTimer);
            sideMenuCloseTimer = setTimeout(() => {
                mobileMenu.classList.add('hidden');
                updateHeader();
            }, delay);
        }

        window.addEventListener('scroll', updateHeader, { passive: true });
        updateHeader();

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                isSideMenuOpen() ? closeSideMenu() : openSideMenu();
            });
        }
        if (sideMenuClose) {
            sideMenuClose.addEventListener('click', () => {
                closeSideMenu();
                mobileMenuBtn?.focus();
            });
        }
        if (sideMenuBackdrop) {
            sideMenuBackdrop.addEventListener('click', closeSideMenu);
        }

        const mobileServicesBtn = document.getElementById('mobile-services-btn');
        const mobileServicesPanel = document.getElementById('mobile-services-panel');
        const mobileServicesChevron = document.getElementById('mobile-services-chevron');
        if (mobileServicesBtn && mobileServicesPanel && mobileServicesChevron) {
            mobileServicesBtn.addEventListener('click', () => {
                const isOpen = mobileServicesPanel.classList.contains('flex');
                mobileServicesPanel.classList.toggle('hidden', isOpen);
                mobileServicesPanel.classList.toggle('flex', !isOpen);
                mobileServicesPanel.classList.toggle('flex-col', !isOpen);
                mobileServicesChevron.style.transform = isOpen ? '' : 'rotate(180deg)';
                mobileServicesBtn.setAttribute('aria-expanded', String(!isOpen));
            });
        }

        const servicesNavItem = document.getElementById('services-nav-item');
        const servicesNavBtn = document.getElementById('services-nav-btn');
        const servicesMega = document.getElementById('services-mega');
        const servicesChevron = document.getElementById('services-chevron');

        if (servicesNavItem && servicesNavBtn && servicesMega && servicesChevron) {
            const openMega = () => {
                servicesMega.classList.remove('opacity-0', 'invisible', 'translate-y-1');
                servicesMega.classList.add('opacity-100', 'visible', 'translate-y-0');
                servicesMega.style.pointerEvents = 'auto';
                servicesChevron.style.transform = 'rotate(180deg)';
                servicesNavBtn.setAttribute('aria-expanded', 'true');
            };

            const closeMega = () => {
                servicesMega.classList.add('opacity-0', 'invisible', 'translate-y-1');
                servicesMega.classList.remove('opacity-100', 'visible', 'translate-y-0');
                servicesMega.style.pointerEvents = 'none';
                servicesChevron.style.transform = '';
                servicesNavBtn.setAttribute('aria-expanded', 'false');
            };

            let megaCloseTimer;
            servicesNavItem.addEventListener('mouseenter', () => {
                clearTimeout(megaCloseTimer);
                openMega();
            });
            servicesNavItem.addEventListener('mouseleave', () => {
                megaCloseTimer = setTimeout(closeMega, 120);
            });
            servicesNavBtn.addEventListener('click', () => {
                servicesMega.classList.contains('invisible') ? openMega() : closeMega();
            });
            servicesNavItem.addEventListener('focusout', (e) => {
                if (e.relatedTarget && !servicesNavItem.contains(e.relatedTarget)) {
                    closeMega();
                }
            });
            document.addEventListener('click', (e) => {
                if (!servicesNavItem.contains(e.target)) {
                    closeMega();
                }
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeMega();
                    if (isSideMenuOpen()) {
                        closeSideMenu();
                        mobileMenuBtn?.focus();
                    }
                }
            });
        }
    }

    function initNewsletterForms() {
        document.querySelectorAll('.newsletter-form').forEach((form) => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const input = form.querySelector('input[type="email"]');
                const status = form.parentElement?.querySelector('.newsletter-status');
                if (!input || !status) return;

                const val = input.value.trim();
                if (!val || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                    status.textContent = 'Please enter a valid work email.';
                    status.className = 'newsletter-status font-body text-[12px] text-[#BA1A1A]';
                    input.focus();
                    return;
                }

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ email: val }),
                    });
                    const payload = await response.json();
                    if (!response.ok) {
                        status.textContent = payload.message || 'Please enter a valid work email.';
                        status.className = 'newsletter-status font-body text-[12px] text-[#BA1A1A]';
                        return;
                    }
                    status.textContent = payload.message;
                    status.className = 'newsletter-status font-body text-[12px] text-[#16A34A]';
                    input.value = '';
                } catch {
                    status.textContent = 'Unable to submit right now. Please email info@sphinixmarketing.com directly.';
                    status.className = 'newsletter-status font-body text-[12px] text-[#A83300]';
                }
            });
        });
    }

    function initContactForm() {
        const contactForm = document.getElementById('contact-form');
        if (!contactForm) return;

        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('contact-name').value.trim();
            const email = document.getElementById('contact-email').value.trim();
            const phone = document.getElementById('contact-phone').value.trim();
            const service = document.getElementById('contact-service').value;
            const message = document.getElementById('contact-message').value.trim();
            const errBox = document.getElementById('form-error');
            const okBox = document.getElementById('form-success');

            if (!name || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || !phone || !service) {
                errBox.textContent = 'Please fill in your name, a valid work email, phone number, and primary service.';
                errBox.classList.remove('hidden');
                okBox.classList.add('hidden');
                return;
            }

            try {
                const response = await fetch(contactForm.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ name, email, phone, service, message }),
                });
                const payload = await response.json();
                if (!response.ok) {
                    errBox.textContent = payload.message || 'Please check the form fields and try again.';
                    errBox.classList.remove('hidden');
                    okBox.classList.add('hidden');
                    return;
                }
                errBox.classList.add('hidden');
                okBox.textContent = payload.message;
                okBox.classList.remove('hidden');
                contactForm.reset();
            } catch {
                errBox.textContent = 'Unable to send right now. Please message us on WhatsApp or call +91 7048239155.';
                errBox.classList.remove('hidden');
                okBox.classList.add('hidden');
            }
        });
    }

    function initHomeTestimonials() {
        const carouselEl = document.getElementById('testimonial-carousel');
        const stageEl = document.getElementById('testimonial-stage');
        const quoteEl = document.getElementById('testimonial-quote');
        const authorEl = document.getElementById('testimonial-author');
        const roleEl = document.getElementById('testimonial-role');
        if (!carouselEl || !stageEl || !quoteEl || !authorEl || !roleEl) return;

        const TESTIMONIAL_AUTOPLAY_MS = 4500;
        const TESTIMONIAL_RESUME_DELAY_MS = 1000;
        let testimonials = [];
        try {
            testimonials = JSON.parse(carouselEl.dataset.testimonials || '[]');
        } catch {
            testimonials = [];
        }
        if (!Array.isArray(testimonials) || testimonials.length === 0) return;

        let current = 0;
        let autoplayTimer = null;
        let resumeTimer = null;
        let fadeTimer = null;
        let isHovered = false;
        let hasFocusInside = false;

        const tabs = document.querySelectorAll('.testimonial-tab');
        const dots = document.querySelectorAll('.testimonial-dot');

        function updateAriaLive() {
            const pausedOrReduced = reducedMotionQuery.matches || isHovered || hasFocusInside || document.hidden;
            stageEl.setAttribute('aria-live', pausedOrReduced ? 'polite' : 'off');
        }

        function clearTimers() {
            if (autoplayTimer !== null) {
                clearInterval(autoplayTimer);
                autoplayTimer = null;
            }
            if (resumeTimer !== null) {
                clearTimeout(resumeTimer);
                resumeTimer = null;
            }
        }

        function startAutoplay() {
            clearTimers();
            if (reducedMotionQuery.matches || isHovered || hasFocusInside || document.hidden) {
                updateAriaLive();
                return;
            }
            updateAriaLive();
            autoplayTimer = setInterval(() => render(current + 1, false), TESTIMONIAL_AUTOPLAY_MS);
        }

        function scheduleResume() {
            clearTimers();
            updateAriaLive();
            if (reducedMotionQuery.matches || isHovered || hasFocusInside || document.hidden) return;
            resumeTimer = setTimeout(() => {
                resumeTimer = null;
                startAutoplay();
            }, TESTIMONIAL_RESUME_DELAY_MS);
        }

        function applySlideContent(index) {
            const item = testimonials[index];
            quoteEl.textContent = item.quote;
            authorEl.textContent = item.author;
            roleEl.textContent = item.role;

            tabs.forEach((tab, idx) => {
                const active = idx === index;
                tab.setAttribute('aria-selected', String(active));
                tab.classList.toggle('bg-[#E5652F]', active);
                tab.classList.toggle('text-white', active);
                tab.classList.toggle('text-[#24252C]/80', !active);
            });

            dots.forEach((dot, idx) => {
                const active = idx === index;
                dot.classList.toggle('bg-[#E5652F]', active);
                dot.classList.toggle('bg-[#888889]/25', !active);
            });
        }

        function render(index, isManual = true) {
            const nextIndex = (index + testimonials.length) % testimonials.length;
            if (nextIndex === current && !isManual) return;
            current = nextIndex;

            if (fadeTimer !== null) {
                clearTimeout(fadeTimer);
                fadeTimer = null;
            }

            if (reducedMotionQuery.matches) {
                applySlideContent(current);
                stageEl.classList.remove('is-transitioning');
            } else {
                stageEl.classList.add('is-transitioning');
                fadeTimer = setTimeout(() => {
                    fadeTimer = null;
                    applySlideContent(current);
                    stageEl.classList.remove('is-transitioning');
                }, 170);
            }

            if (isManual) startAutoplay();
        }

        tabs.forEach((tab) => tab.addEventListener('click', () => render(Number(tab.dataset.tab), true)));
        dots.forEach((dot) => dot.addEventListener('click', () => render(Number(dot.dataset.tabDot), true)));
        document.getElementById('prev-testimonial')?.addEventListener('click', () => render(current - 1, true));
        document.getElementById('next-testimonial')?.addEventListener('click', () => render(current + 1, true));

        carouselEl.addEventListener('mouseenter', () => {
            isHovered = true;
            clearTimers();
            updateAriaLive();
        });
        carouselEl.addEventListener('mouseleave', () => {
            isHovered = false;
            scheduleResume();
        });
        carouselEl.addEventListener('focusin', () => {
            hasFocusInside = true;
            clearTimers();
            updateAriaLive();
        });
        carouselEl.addEventListener('focusout', (e) => {
            if (e.relatedTarget && carouselEl.contains(e.relatedTarget)) return;
            hasFocusInside = false;
            scheduleResume();
        });

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                clearTimers();
                updateAriaLive();
            } else {
                startAutoplay();
            }
        });

        reducedMotionQuery.addEventListener('change', () => {
            if (reducedMotionQuery.matches) {
                clearTimers();
                stageEl.style.opacity = '1';
            } else {
                startAutoplay();
            }
            updateAriaLive();
        });

        window.addEventListener('pagehide', () => {
            clearTimers();
            if (fadeTimer !== null) {
                clearTimeout(fadeTimer);
                fadeTimer = null;
            }
        });

        startAutoplay();
    }

    function initHomeJournalSpread() {
        const insightsSpread = document.getElementById('insights-spread');
        const featuredCard = document.getElementById('insight-featured-card');
        const coverPrimary = document.getElementById('insight-cover-primary');
        const coverSecondary = document.getElementById('insight-cover-secondary');
        const stageBody = document.getElementById('insight-stage-body');
        if (!insightsSpread || !featuredCard || !coverPrimary || !coverSecondary || !stageBody) return;

        const stageBadge = document.getElementById('insight-stage-badge');
        const stageReadtime = document.getElementById('insight-stage-readtime');
        const stageKicker = document.getElementById('insight-stage-kicker');
        const stageTitle = document.getElementById('insight-stage-title');
        const stageDesc = document.getElementById('insight-stage-desc');
        const stageCta = document.getElementById('insight-stage-cta');
        const resetFeaturedBtn = document.getElementById('insight-reset-featured');
        const journalRows = document.querySelectorAll('.journal-row[data-insight-key]');
        const baseInsightsUrl = featuredCard.dataset.defaultHref || '/insights';

        const journalEntries = {
            featured: {
                badge: featuredCard.dataset.featuredBadge || stageBadge?.textContent?.trim() || 'Featured Note',
                kicker: featuredCard.dataset.featuredKicker || stageKicker?.textContent?.trim() || 'Editorial Cover',
                readTime: featuredCard.dataset.featuredReadtime || stageReadtime?.textContent?.trim() || '',
                title: featuredCard.dataset.featuredTitle || stageTitle?.textContent?.trim() || '',
                desc: featuredCard.dataset.featuredDesc || stageDesc?.textContent?.trim() || '',
                cta: featuredCard.dataset.featuredCta || stageCta?.textContent?.trim() || 'Read Featured Note',
                href: baseInsightsUrl,
                img: coverPrimary.dataset.featuredSrc || coverPrimary.getAttribute('src') || '',
                alt: featuredCard.dataset.featuredAlt || coverPrimary.getAttribute('alt') || '',
            },
        };

        journalRows.forEach((row) => {
            const key = row.dataset.insightKey;
            if (!key) return;
            journalEntries[key] = {
                badge: row.dataset.badge || key,
                kicker: 'Selected Entry',
                readTime: row.dataset.readTime || '',
                title: row.dataset.title || '',
                desc: row.dataset.desc || '',
                cta: row.dataset.cta || 'Read Note',
                href: row.getAttribute('href') || baseInsightsUrl,
                img: row.dataset.img || '',
                alt: row.dataset.alt || '',
            };
        });

        let activeInsightKey = 'featured';
        let activeCoverSlot = 0;
        let swapTimer = null;
        let resetTimer = null;
        let stageRequestId = 0;
        let preloaded = false;

        function preloadCovers() {
            if (preloaded) return;
            preloaded = true;
            Object.keys(journalEntries).forEach((k) => {
                if (k !== 'featured' && journalEntries[k].img) {
                    const preloadImg = new Image();
                    preloadImg.src = journalEntries[k].img;
                }
            });
        }

        function setJournalStage(key) {
            const entry = journalEntries[key];
            if (!entry || key === activeInsightKey) return;
            activeInsightKey = key;
            const reqId = ++stageRequestId;

            journalRows.forEach((row) => {
                row.classList.toggle('is-active', row.dataset.insightKey === key);
            });

            featuredCard.setAttribute('href', entry.href);

            const incoming = activeCoverSlot === 0 ? coverSecondary : coverPrimary;
            const outgoing = activeCoverSlot === 0 ? coverPrimary : coverSecondary;
            activeCoverSlot = activeCoverSlot === 0 ? 1 : 0;

            incoming.onload = null;
            outgoing.onload = null;
            incoming.src = entry.img;
            incoming.alt = entry.alt;
            incoming.removeAttribute('aria-hidden');
            outgoing.setAttribute('aria-hidden', 'true');

            const revealCover = () => {
                if (reqId !== stageRequestId) return;
                incoming.classList.remove('opacity-0');
                incoming.classList.add('opacity-100');
                outgoing.classList.remove('opacity-100');
                outgoing.classList.add('opacity-0');
            };

            if (incoming.complete) {
                revealCover();
            } else {
                incoming.onload = revealCover;
            }

            if (swapTimer !== null) {
                clearTimeout(swapTimer);
                swapTimer = null;
            }

            if (reducedMotionQuery.matches) {
                stageBadge.textContent = entry.badge;
                stageReadtime.textContent = entry.readTime;
                stageKicker.textContent = entry.kicker;
                stageTitle.textContent = entry.title;
                stageDesc.textContent = entry.desc;
                stageCta.textContent = entry.cta;
                return;
            }

            stageBody.classList.add('is-swapping');
            swapTimer = setTimeout(() => {
                swapTimer = null;
                stageBadge.textContent = entry.badge;
                stageReadtime.textContent = entry.readTime;
                stageKicker.textContent = entry.kicker;
                stageTitle.textContent = entry.title;
                stageDesc.textContent = entry.desc;
                stageCta.textContent = entry.cta;
                stageBody.classList.remove('is-swapping');
            }, 120);
        }

        insightsSpread.addEventListener('mouseenter', () => {
            preloadCovers();
            if (resetTimer !== null) {
                clearTimeout(resetTimer);
                resetTimer = null;
            }
        });

        insightsSpread.addEventListener('mouseleave', () => {
            if (!finePointerQuery.matches) return;
            resetTimer = setTimeout(() => {
                resetTimer = null;
                setJournalStage('featured');
            }, 140);
        });

        insightsSpread.addEventListener('focusout', (e) => {
            if (e.relatedTarget && insightsSpread.contains(e.relatedTarget)) return;
            setJournalStage('featured');
        });

        journalRows.forEach((row) => {
            row.addEventListener('mouseenter', () => {
                if (!finePointerQuery.matches) return;
                preloadCovers();
                if (resetTimer !== null) {
                    clearTimeout(resetTimer);
                    resetTimer = null;
                }
                setJournalStage(row.dataset.insightKey);
            });
            row.addEventListener('focusin', () => {
                preloadCovers();
                setJournalStage(row.dataset.insightKey);
            });
        });

        resetFeaturedBtn?.addEventListener('click', () => setJournalStage('featured'));
    }

    function initServicesAccordion() {
        const servicesAccordion = document.getElementById('services-accordion');
        if (!servicesAccordion) return;

        const serviceRows = Array.from(servicesAccordion.querySelectorAll('.service-row'));
        const stageImg = document.getElementById('services-stage-img');

        serviceRows.forEach((row) => {
            const src = row.dataset.serviceImg;
            if (src) {
                const preload = new Image();
                preload.src = src;
            }
        });

        function closeServiceRow(row) {
            if (!row) return;
            const btn = row.querySelector('.service-trigger');
            row.classList.remove('is-open');
            btn?.setAttribute('aria-expanded', 'false');
        }

        function openServiceRow(targetRow) {
            if (!targetRow) return;
            serviceRows.forEach((row) => {
                const btn = row.querySelector('.service-trigger');
                const active = row === targetRow;
                row.classList.toggle('is-open', active);
                btn?.setAttribute('aria-expanded', String(active));
            });

            const nextSrc = targetRow.dataset.serviceImg;
            const nextAlt = targetRow.dataset.serviceAlt;
            if (stageImg && nextSrc && stageImg.getAttribute('src') !== nextSrc) {
                stageImg.style.opacity = '0.35';
                setTimeout(() => {
                    stageImg.setAttribute('src', nextSrc);
                    stageImg.setAttribute('alt', nextAlt || '');
                    stageImg.style.opacity = '1';
                }, 120);
            }
        }

        serviceRows.forEach((row) => {
            const trigger = row.querySelector('.service-trigger');
            if (!trigger) return;

            row.addEventListener('mouseenter', () => {
                if (finePointerQuery.matches && !row.dataset.closedByClick) {
                    openServiceRow(row);
                }
            });
            row.addEventListener('mouseleave', () => {
                delete row.dataset.closedByClick;
            });
            trigger.addEventListener('click', (e) => {
                e.preventDefault();
                if (row.classList.contains('is-open')) {
                    closeServiceRow(row);
                    row.dataset.closedByClick = '1';
                } else {
                    delete row.dataset.closedByClick;
                    openServiceRow(row);
                }
            });
        });

        servicesAccordion.addEventListener('mouseleave', () => {
            if (finePointerQuery.matches) {
                serviceRows.forEach(closeServiceRow);
            }
        });

        function openFromHash() {
            const hash = window.location.hash.replace('#', '');
            if (!hash) return;
            const match = document.getElementById(hash);
            if (match && match.classList.contains('service-row')) {
                delete match.dataset.closedByClick;
                openServiceRow(match);
            }
        }

        window.addEventListener('hashchange', openFromHash);
        openFromHash();
    }

    function initWorkFilters() {
        const tabsRoot = document.getElementById('work-filter-tabs');
        if (!tabsRoot) return;

        const filterBtns = Array.from(tabsRoot.querySelectorAll('.filter-btn'));
        const projectCards = Array.from(document.querySelectorAll('.project-card'));
        const emptyState = document.getElementById('projects-empty');

        function applyFilter(filter, pushHash) {
            const valid = filterBtns.some((b) => b.dataset.filter === filter);
            const activeFilter = valid ? filter : 'all';

            filterBtns.forEach((b) => {
                const isMatch = b.dataset.filter === activeFilter;
                b.setAttribute('aria-selected', String(isMatch));
                b.classList.toggle('border-[#A83300]', isMatch);
                b.classList.toggle('text-[#A83300]', isMatch);
                b.classList.toggle('border-transparent', !isMatch);
                b.classList.toggle('text-[#18181B]', !isMatch);
            });

            let shown = 0;
            projectCards.forEach((card) => {
                const categories = (card.dataset.category || '').split(/\s+/);
                const show = activeFilter === 'all' || categories.includes(activeFilter);
                card.classList.toggle('hidden', !show);
                if (show) shown++;
            });

            emptyState?.classList.toggle('hidden', shown > 0);
            if (pushHash) {
                history.replaceState(null, '', activeFilter === 'all' ? location.pathname : '#' + activeFilter);
            }
        }

        filterBtns.forEach((btn, idx) => {
            btn.addEventListener('click', () => applyFilter(btn.dataset.filter, true));
            btn.addEventListener('keydown', (e) => {
                let next = -1;
                if (e.key === 'ArrowRight') next = (idx + 1) % filterBtns.length;
                else if (e.key === 'ArrowLeft') next = (idx - 1 + filterBtns.length) % filterBtns.length;
                else if (e.key === 'Home') next = 0;
                else if (e.key === 'End') next = filterBtns.length - 1;
                if (next >= 0) {
                    e.preventDefault();
                    filterBtns[next].focus();
                    applyFilter(filterBtns[next].dataset.filter, true);
                }
            });
        });

        window.addEventListener('hashchange', () => {
            const h = (location.hash || '').replace('#', '').trim();
            applyFilter(h || 'all', false);
        });

        const initialHash = (location.hash || '').replace('#', '').trim();
        applyFilter(initialHash || 'all', false);
    }

    function isSafeMediaUrl(url) {
        const trimmed = (url || '').trim();
        if (!trimmed) return false;
        if (/^(?:javascript|vbscript|data):/i.test(trimmed)) return false;
        return /^(?:https?:\/\/|\/(?!\/)|storage\/|images\/)/i.test(trimmed);
    }

    function normalizeVideoEmbedUrl(url) {
        if (!isSafeMediaUrl(url)) return '';
        const ytWatch = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/shorts\/)([A-Za-z0-9_-]{6,})/i);
        if (ytWatch && ytWatch[1]) {
            return `https://www.youtube.com/embed/${ytWatch[1]}?rel=0`;
        }
        const vimeo = url.match(/vimeo\.com\/(?:video\/)?(\d+)/i);
        if (vimeo && vimeo[1]) {
            return `https://player.vimeo.com/video/${vimeo[1]}`;
        }
        return url;
    }

    function initCaseStudyMedia() {
        document.querySelectorAll('.case-video-stage').forEach((stage) => {
            const rawSrc = (stage.dataset.videoSrc || '').trim();
            if (!rawSrc) return;
            const src = normalizeVideoEmbedUrl(rawSrc);
            if (!src) return;
            const title = stage.dataset.videoTitle || 'Campaign Video';
            const poster = (stage.dataset.videoPoster || '').trim();
            stage.replaceChildren();
            stage.classList.remove('p-8', 'text-center');

            if (/^https:\/\/(?:www\.youtube\.com\/embed\/|player\.vimeo\.com\/video\/)/i.test(src)) {
                const iframe = document.createElement('iframe');
                iframe.src = src;
                iframe.title = title;
                iframe.className = 'w-full h-full border-0';
                iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
                iframe.allowFullscreen = true;
                iframe.loading = 'lazy';
                stage.appendChild(iframe);
            } else {
                const video = document.createElement('video');
                video.src = src;
                video.controls = true;
                video.playsInline = true;
                video.preload = 'metadata';
                if (poster && isSafeMediaUrl(poster)) video.poster = poster;
                video.className = 'w-full h-full object-cover';
                video.setAttribute('aria-label', title);
                stage.appendChild(video);
            }
        });

        const galleryRegion = document.getElementById('case-gallery');
        const galleryTrack = document.getElementById('gallery-track');
        const gallerySlides = Array.from(document.querySelectorAll('.gallery-slide'));
        const galleryCounter = document.getElementById('gallery-counter');
        const galleryPrev = document.getElementById('gallery-prev');
        const galleryNext = document.getElementById('gallery-next');
        const galleryDots = Array.from(document.querySelectorAll('.gallery-dot'));

        if (galleryTrack && gallerySlides.length > 0) {
            let currentSlide = 0;
            const totalSlides = gallerySlides.length;

            function renderSlide(idx) {
                currentSlide = ((idx % totalSlides) + totalSlides) % totalSlides;
                galleryTrack.style.transform = `translateX(-${currentSlide * 100}%)`;
                if (galleryCounter) {
                    galleryCounter.textContent = `${currentSlide + 1} / ${totalSlides}`;
                }
                galleryDots.forEach((dot, dIdx) => {
                    const active = dIdx === currentSlide;
                    dot.setAttribute('aria-current', String(active));
                    dot.classList.toggle('w-7', active);
                    dot.classList.toggle('bg-[#A83300]', active);
                    dot.classList.toggle('w-2.5', !active);
                    dot.classList.toggle('bg-[#D4D0C8]', !active);
                });
            }

            galleryPrev?.addEventListener('click', () => renderSlide(currentSlide - 1));
            galleryNext?.addEventListener('click', () => renderSlide(currentSlide + 1));
            galleryDots.forEach((dot, dIdx) => dot.addEventListener('click', () => renderSlide(dIdx)));

            if (galleryRegion) {
                galleryRegion.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowLeft') {
                        e.preventDefault();
                        renderSlide(currentSlide - 1);
                    } else if (e.key === 'ArrowRight') {
                        e.preventDefault();
                        renderSlide(currentSlide + 1);
                    }
                });

                let touchStartX = 0;
                galleryTrack.addEventListener('touchstart', (e) => {
                    touchStartX = e.changedTouches[0].screenX;
                }, { passive: true });
                galleryTrack.addEventListener('touchend', (e) => {
                    const dx = e.changedTouches[0].screenX - touchStartX;
                    if (Math.abs(dx) > 40) {
                        renderSlide(dx < 0 ? currentSlide + 1 : currentSlide - 1);
                    }
                }, { passive: true });
            }
        }
    }

    function initInsightsBlog() {
        const pillarStack = document.getElementById('pillar-stack');
        const blogFilters = document.getElementById('blog-filters');
        if (!pillarStack && !blogFilters) return;

        if (pillarStack) {
            const PILLAR_CONTENT = {
                why: {
                    top: '13%',
                    segments: [
                        ['“We publish ', false],
                        ['practical field notes', true],
                        [' instead of agency buzzwords—documenting what actually changes ', false],
                        ['ad spend efficiency, search indexing, and conversion follow-up', true],
                        ['.”', false],
                    ],
                },
                how: {
                    top: '37%',
                    segments: [
                        ['“From ', false],
                        ['negative-keyword cleanups', true],
                        [' and ', false],
                        ['technical SEO crawls', true],
                        [' to WhatsApp API routing in ', false],
                        ['ChatBox 360 Suite', true],
                        [', we share the exact checklists our Bhavnagar team uses.”', false],
                    ],
                },
                what: {
                    top: '62%',
                    segments: [
                        ['“Short breakdowns across ', false],
                        ['Google Ads, Meta Ads, Local SEO, e-commerce feeds, and retention emails', true],
                        ['—written to be read in 5 minutes and applied immediately.”', false],
                    ],
                },
                who: {
                    top: '85%',
                    segments: [
                        ['“Built for ', false],
                        ['business owners and marketing teams', true],
                        [' who want plain numbers from ', false],
                        ['Google Ads, Meta campaigns, technical SEO, and WhatsApp workflows', true],
                        [' before scaling budget.”', false],
                    ],
                },
            };

            const pillarBtns = Array.from(pillarStack.querySelectorAll('.pillar-word'));
            const pillarDesc = document.getElementById('pillar-desc');
            const pillarPointer = document.getElementById('pillar-pointer');

            function activatePillar(key) {
                const data = PILLAR_CONTENT[key];
                if (!data) return;
                pillarBtns.forEach((btn) => {
                    const active = btn.dataset.pillar === key;
                    btn.classList.toggle('is-active', active);
                    btn.setAttribute('aria-pressed', String(active));
                });
                if (pillarDesc) {
                    const frag = document.createDocumentFragment();
                    data.segments.forEach(([text, bold]) => {
                        if (bold) {
                            const strong = document.createElement('strong');
                            strong.textContent = text;
                            frag.appendChild(strong);
                        } else {
                            frag.appendChild(document.createTextNode(text));
                        }
                    });
                    pillarDesc.replaceChildren(frag);
                }
                if (pillarPointer) pillarPointer.style.top = data.top;
            }

            pillarBtns.forEach((btn) => {
                const key = btn.dataset.pillar;
                btn.addEventListener('mouseenter', () => activatePillar(key));
                btn.addEventListener('focus', () => activatePillar(key));
                btn.addEventListener('click', () => activatePillar(key));
            });
        }

        if (blogFilters) {
            document.documentElement.classList.add('js-insights');
            const filterPills = Array.from(blogFilters.querySelectorAll('.insight-pill'));
            const articleCards = Array.from(document.querySelectorAll('.article-card'));

            const categoryCounts = {};
            articleCards.forEach((card) => {
                const cat = card.dataset.category;
                if (cat) categoryCounts[cat] = (categoryCounts[cat] || 0) + 1;
            });

            filterPills.forEach((pill) => {
                const filter = pill.dataset.blogFilter;
                if (filter !== 'all' && (categoryCounts[filter] || 0) < 1) {
                    pill.hidden = true;
                    pill.style.display = 'none';
                }
            });

            function applyFilter(filterKey, updateUrl) {
                const validCategories = ['ads', 'seo', 'strategy'];
                const activeFilter = validCategories.includes(filterKey) && (categoryCounts[filterKey] || 0) >= 1 ? filterKey : 'all';

                filterPills.forEach((pill) => {
                    const isMatch = pill.dataset.blogFilter === activeFilter;
                    pill.classList.toggle('border-[#E5652F]', isMatch);
                    pill.classList.toggle('text-[#E5652F]', isMatch);
                    pill.classList.toggle('border-transparent', !isMatch);
                    pill.classList.toggle('text-[#24252C]', !isMatch);
                    if (isMatch) pill.setAttribute('aria-current', 'page');
                    else pill.removeAttribute('aria-current');
                });

                articleCards.forEach((card) => {
                    card.style.display = activeFilter === 'all' || card.dataset.category === activeFilter ? 'flex' : 'none';
                });

                if (updateUrl && window.history?.replaceState) {
                    const nextHash = activeFilter === 'all' ? '' : '#category-' + activeFilter;
                    window.history.replaceState(null, '', window.location.pathname + window.location.search + nextHash);
                }
            }

            function getFilterFromLocation() {
                const params = new URLSearchParams(window.location.search);
                const queryCat = params.get('category');
                if (queryCat) return queryCat;
                const hash = window.location.hash.replace('#category-', '').replace('#', '');
                return hash || 'all';
            }

            filterPills.forEach((pill) => {
                pill.addEventListener('click', (e) => {
                    e.preventDefault();
                    applyFilter(pill.dataset.blogFilter, true);
                });
            });

            window.addEventListener('hashchange', () => applyFilter(getFilterFromLocation(), false));
            applyFilter(getFilterFromLocation(), false);
        }
    }

    function initMotionChoreography() {
        const targets = Array.from(document.querySelectorAll('[data-reveal]'));
        if (targets.length === 0) return;

        if (reducedMotionQuery.matches || typeof IntersectionObserver === 'undefined') {
            targets.forEach((el) => el.classList.add('is-revealed'));
            return;
        }

        document.documentElement.classList.add('js-motion');

        const reveal = (el) => el.classList.add('is-revealed');
        const viewportH = window.innerHeight || document.documentElement.clientHeight;

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    reveal(entry.target);
                    obs.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: '0px 0px -6% 0px',
            threshold: 0.06,
        });

        targets.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top < viewportH * 0.95) {
                reveal(el);
            } else {
                observer.observe(el);
            }
        });

        window.addEventListener('pageshow', () => {
            targets.forEach((el) => {
                if (!el.classList.contains('is-revealed') && el.getBoundingClientRect().top < (window.innerHeight || 900)) {
                    reveal(el);
                }
            });
        }, { passive: true });
    }

    function initTabVisibilityAttention() {
        const originalTitle = document.title;
        let faviconLink = document.getElementById('site-favicon') || document.querySelector("link[rel~='icon']");
        if (!faviconLink) {
            faviconLink = document.createElement('link');
            faviconLink.id = 'site-favicon';
            faviconLink.rel = 'icon';
            faviconLink.type = 'image/png';
            faviconLink.href = '/images/sphinix-favicon.png';
            document.head.appendChild(faviconLink);
        }
        const originalFavicon = faviconLink.getAttribute('href') || '/images/sphinix-favicon.png';
        const originalType = faviconLink.getAttribute('type') || 'image/png';
        const awayFavicon = 'data:image/svg+xml,' + encodeURIComponent(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">'
            + '<circle cx="32" cy="32" r="28" fill="#FACC15"/>'
            + '<path d="M18 27q4 4 8 0M38 27q4 4 8 0" fill="none" stroke="#3F2E1E" stroke-width="3.2" stroke-linecap="round"/>'
            + '<path d="M23 44q9-8 18 0" fill="none" stroke="#3F2E1E" stroke-width="3.5" stroke-linecap="round"/>'
            + '</svg>'
        );

        function showActiveTab() {
            document.title = originalTitle;
            faviconLink.setAttribute('type', originalType);
            faviconLink.setAttribute('href', originalFavicon);
        }

        function showAwayTab() {
            document.title = 'Missing you already';
            faviconLink.setAttribute('type', 'image/svg+xml');
            faviconLink.setAttribute('href', awayFavicon);
        }

        function syncTabState() {
            if (document.hidden) {
                showAwayTab();
            } else {
                showActiveTab();
            }
        }

        document.addEventListener('visibilitychange', syncTabState);
        window.addEventListener('focus', () => {
            if (!document.hidden) showActiveTab();
        }, { passive: true });
        window.addEventListener('pageshow', () => {
            if (!document.hidden) showActiveTab();
        }, { passive: true });

        syncTabState();
    }

    function initHeroHeadlineRotator() {
        const container = document.getElementById('hero-headline-rotator');
        if (!container) return;

        const slides = Array.from(container.querySelectorAll('.hero-headline-slide'));
        if (slides.length < 2) return;

        const ROTATE_INTERVAL_MS = 2800;
        const EXIT_RESET_MS = 480;
        let currentIndex = 0;
        let rotateTimer = null;
        let resetTimer = null;

        function resetInactiveSlides() {
            if (resetTimer !== null) {
                clearTimeout(resetTimer);
                resetTimer = null;
            }
            slides.forEach((slide, idx) => {
                if (idx === currentIndex) return;
                slide.classList.add('is-resetting');
                slide.classList.remove('is-leaving');
                void slide.offsetWidth;
                slide.classList.remove('is-resetting');
            });
        }

        function goToSlide(nextIndex, immediate = false) {
            const targetIndex = (nextIndex + slides.length) % slides.length;
            if (targetIndex === currentIndex && !immediate) return;

            const prevSlide = slides[currentIndex];
            const nextSlide = slides[targetIndex];
            currentIndex = targetIndex;

            resetInactiveSlides();

            if (immediate || reducedMotionQuery.matches) {
                slides.forEach((slide, idx) => {
                    const active = idx === currentIndex;
                    slide.classList.toggle('is-active', active);
                    slide.setAttribute('aria-hidden', String(!active));
                });
                return;
            }

            // Park incoming slide cleanly at rest before entering
            nextSlide.classList.add('is-resetting');
            nextSlide.classList.remove('is-leaving', 'is-active');
            void nextSlide.offsetWidth;
            nextSlide.classList.remove('is-resetting');

            // Stagger outgoing upward glide while incoming glides up from below
            prevSlide.classList.remove('is-active');
            prevSlide.classList.add('is-leaving');
            prevSlide.setAttribute('aria-hidden', 'true');

            nextSlide.classList.add('is-active');
            nextSlide.setAttribute('aria-hidden', 'false');

            resetTimer = setTimeout(() => {
                resetTimer = null;
                prevSlide.classList.add('is-resetting');
                prevSlide.classList.remove('is-leaving');
                void prevSlide.offsetWidth;
                prevSlide.classList.remove('is-resetting');
            }, EXIT_RESET_MS);
        }

        function stopRotation() {
            if (rotateTimer !== null) {
                clearInterval(rotateTimer);
                rotateTimer = null;
            }
        }

        function startRotation() {
            stopRotation();
            if (reducedMotionQuery.matches || document.hidden) return;
            rotateTimer = setInterval(() => {
                goToSlide(currentIndex + 1);
            }, ROTATE_INTERVAL_MS);
        }

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stopRotation();
                resetInactiveSlides();
            } else {
                startRotation();
            }
        });

        reducedMotionQuery.addEventListener('change', () => {
            if (reducedMotionQuery.matches) {
                stopRotation();
                resetInactiveSlides();
                goToSlide(0, true);
            } else {
                startRotation();
            }
        });

        startRotation();
    }

    function initHomeWorkShowcase() {
        const list = document.getElementById('work-raid-list');
        const cover = document.getElementById('work-raid-cover');
        const coverLink = document.getElementById('work-raid-cover-link');
        const industry = document.getElementById('work-raid-industry');
        const services = document.getElementById('work-raid-services');
        const title = document.getElementById('work-raid-title');
        const desc = document.getElementById('work-raid-desc');
        const cta = document.getElementById('work-raid-cta');
        if (!list || !cover || !coverLink || !industry || !services || !title || !desc || !cta) return;

        const tabs = Array.from(list.querySelectorAll('.work-raid-tab'));
        if (tabs.length === 0) return;

        function selectWork(tab) {
            tabs.forEach((btn) => {
                const active = btn === tab;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-selected', String(active));
            });

            const href = tab.dataset.workHref || '#';
            const name = tab.dataset.workName || '';
            cover.src = tab.dataset.workCover || cover.src;
            cover.alt = name ? `${name} case study visual` : cover.alt;
            coverLink.setAttribute('href', href);
            cta.setAttribute('href', href);
            industry.textContent = tab.dataset.workIndustry || '';
            services.textContent = tab.dataset.workServices || '';
            title.textContent = name;
            desc.textContent = tab.dataset.workDesc || '';
        }

        tabs.forEach((tab) => {
            tab.addEventListener('mouseenter', () => selectWork(tab));
            tab.addEventListener('focus', () => selectWork(tab));
            tab.addEventListener('click', () => selectWork(tab));
        });
    }

    function initAdminControls() {
        const navToggle = document.getElementById('admin-nav-toggle');
        const navDrawer = document.getElementById('admin-sidebar-drawer');
        if (navToggle && navDrawer) {
            navToggle.addEventListener('click', () => {
                const isHidden = navDrawer.classList.contains('hidden');
                navDrawer.classList.toggle('hidden', !isHidden);
                navDrawer.classList.toggle('flex', isHidden);
                navToggle.setAttribute('aria-expanded', String(isHidden));
            });
        }

        document.querySelectorAll('form[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (e) => {
                const msg = form.getAttribute('data-confirm') || 'Are you sure?';
                if (!window.confirm(msg)) {
                    e.preventDefault();
                }
            });
        });
    }

    initMotionChoreography();
    initHeroHeadlineRotator();
    initTabVisibilityAttention();
    initNavigation();
    initNewsletterForms();
    initContactForm();
    initHomeTestimonials();
    initHomeWorkShowcase();
    initHomeJournalSpread();
    initServicesAccordion();
    initWorkFilters();
    initCaseStudyMedia();
    initInsightsBlog();
    initAdminControls();
})();
