import Alpine from 'alpinejs';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

window.Alpine = Alpine;

Alpine.data('productDetail', (config) => ({
    images: config.images || [],
    activeImageIndex: 0,
    zoomOpen: false,
    variants: config.variants || [],
    selectedIndex: config.initialVariantIndex ?? 0,
    basePrice: config.basePrice ?? null,
    currency: config.currency || 'FCFA',
    productTitle: config.title || '',
    whatsappBase: config.whatsappBase || '',

    get activeImage() {
        return this.images[this.activeImageIndex] || null;
    },

    get selectedVariant() {
        if (!this.variants.length) {
            return null;
        }
        return this.variants[this.selectedIndex] || this.variants[0];
    },

    get displayPrice() {
        if (this.selectedVariant && this.selectedVariant.price !== null && this.selectedVariant.price !== undefined) {
            return Number(this.selectedVariant.price);
        }
        return this.basePrice !== null && this.basePrice !== undefined ? Number(this.basePrice) : null;
    },

    get formattedPrice() {
        if (this.displayPrice === null || Number.isNaN(this.displayPrice)) {
            return 'Sur demande';
        }
        return `${new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(this.displayPrice)} ${this.currency}`;
    },

    get whatsappHref() {
        const lines = [
            'Bonjour Sarahluxury ABAYA,',
            `Je souhaite réserver / commander : *${this.productTitle}*`,
        ];

        if (this.selectedVariant) {
            const group = this.selectedVariant.group ? `${this.selectedVariant.group} : ` : '';
            lines.push(`Option retenue : ${group}${this.selectedVariant.label}`);
        }

        if (this.displayPrice !== null && !Number.isNaN(this.displayPrice)) {
            lines.push(`Tarif affiché : ${this.formattedPrice}`);
        }

        lines.push(`Lien : ${window.location.href}`);

        const separator = this.whatsappBase.includes('?') ? '&' : '?';
        return `${this.whatsappBase}${separator}text=${encodeURIComponent(lines.join('\n'))}`;
    },

    selectImage(index) {
        this.activeImageIndex = index;
    },

    nextImage() {
        if (this.images.length < 2) {
            return;
        }
        this.activeImageIndex = (this.activeImageIndex + 1) % this.images.length;
    },

    prevImage() {
        if (this.images.length < 2) {
            return;
        }
        this.activeImageIndex = (this.activeImageIndex - 1 + this.images.length) % this.images.length;
    },
}));

Alpine.start();

function initEditorialMotion() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion) {
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    const heroTitleLines = document.querySelectorAll('[data-gsap-hero-line]');
    if (heroTitleLines.length) {
        gsap.from(heroTitleLines, {
            y: 22,
            duration: 0.95,
            stagger: 0.09,
            ease: 'power3.out',
            clearProps: 'transform',
        });
    }

    const heroMedia = document.querySelector('[data-gsap-hero-media]');
    if (heroMedia) {
        gsap.from(heroMedia, {
            scale: 1.035,
            duration: 1.25,
            ease: 'power2.out',
            clearProps: 'transform',
        });
    }

    document.querySelectorAll('[data-gsap-reveal]').forEach((element) => {
        gsap.from(element, {
            y: 26,
            opacity: 0,
            duration: 0.85,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: element,
                start: 'top 86%',
                once: true,
            },
        });
    });

    document.querySelectorAll('[data-gsap-stagger-group]').forEach((group) => {
        const items = group.querySelectorAll('[data-gsap-stagger-item]');
        if (!items.length) {
            return;
        }

        gsap.from(items, {
            y: 24,
            opacity: 0,
            duration: 0.8,
            stagger: 0.1,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: group,
                start: 'top 84%',
                once: true,
            },
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initEditorialMotion, { once: true });
} else {
    initEditorialMotion();
}
