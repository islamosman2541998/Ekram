@php
$settings = App\Charity\Settings\SettingSingleton::getInstance();
@endphp
@if ($settings->getItem('show_slider'))

<header class="hero-section hero-full" dir="ltr">
    <div class="pattern-section d-none d-lg-block">
        <img src="./img/1.png" alt="زخارف" class="pattern-img">
    </div>

    <div class="swiper bannerSwiper">
        <div class="swiper-wrapper">
            @forelse ($slides as $key => $slide)
            <div class="swiper-slide hero-slide">
                {{-- Full-bleed background image --}}
                <img src="{{ asset(getImageWebp($slide->image)) }}" alt="{{ @$slide->trans?->where('locale', $current_lang)->first()?->title ?: $settings->getItem('site_name') }}" class="hero-bg">
                <div class="hero-overlay"></div>

                {{-- Logo + text on top of the image (right side) --}}
                <div class="hero-content" dir="rtl">
                    <div class="hero-content-inner">
                        <div class="logo-container mb-4 d-none d-lg-block">
                            <img src="{{ asset(getImage($settings->getItem('logo')) ?? site_path('img/logo.png')) }}" alt="{{ $settings->getItem('site_name') }}" class="logo-img">
                        </div>

                        <p class="description second-font">
                            {{ @$slide->trans?->where('locale', $current_lang)->first()?->description }}
                        </p>

                        <div class="stars-decoration">
                            <span class="star star-1">✦</span>
                            <span class="star star-2">✦</span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            @endforelse
        </div>
        <div class="swiper-pagination"></div>
    </div>
</header>

<style>
    /* Hero: the slide image fills the whole hero; the strip, logo and text sit on top of it. */
    .hero-section.hero-full {
        padding: 0 !important;
        overflow: hidden;
        /* 55vw keeps the decorative strip (1.png) covering the full height at every desktop width */
        height: min(640px, 55vw);
        min-height: 420px;
    }

    .hero-full .bannerSwiper,
    .hero-full .swiper-wrapper,
    .hero-full .hero-slide {
        height: 100%;
    }

    .hero-full .hero-slide {
        position: relative;
        overflow: hidden;
    }

    .hero-full .hero-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    /* Darken the right side so the logo and text stay readable */
    .hero-full .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to left,
                rgba(44, 95, 93, 0.88) 0%,
                rgba(44, 95, 93, 0.6) 35%,
                rgba(44, 95, 93, 0) 65%);
    }

    .hero-full .hero-content {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: flex-start; /* rtl: start = right side */
        padding: 0 6%;
        z-index: 1;
    }

    .hero-full .hero-content-inner {
        position: relative;
        max-width: 460px;
        color: #fff;
        text-align: right;
    }

    .hero-full .logo-container {
        text-align: right;
    }

    .hero-full .description {
        color: #fff;
        text-align: right;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
        margin-bottom: 0;
    }

    /* Decorative strip: an overlay layer on top of the image (it must not take up height in the hero) */
    .hero-full .pattern-section {
        position: absolute;
        inset: 0;
        height: auto;
        z-index: 2;
        pointer-events: none;
    }

    .hero-section .pattern-section .pattern-img {
        top: 0 !important;
        transform: translateY(-13.85%);
        z-index: 2 !important;
        pointer-events: none;
    }

    .hero-full .swiper-pagination {
        z-index: 3;
    }

    @media (max-width: 991.98px) {
        /* 3:2 ratio: crops the white top/bottom bands that some slide images have */
        .hero-section.hero-full {
            height: 66vw;
            min-height: 250px;
            max-height: 520px;
        }

        /* No strip on small screens: overlay the whole image and center the text */
        .hero-full .hero-overlay {
            background: rgba(44, 95, 93, 0.55);
        }

        .hero-full .hero-content {
            justify-content: center;
            padding: 0 20px;
        }

        .hero-full .hero-content-inner,
        .hero-full .description {
            text-align: center;
        }
    }
</style>

@endif
