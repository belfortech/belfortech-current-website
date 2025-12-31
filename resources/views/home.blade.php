@extends('layouts.app')

@section('meta_title', 'Belfor Tech Consultants | HR, Cloud, and AI Platforms for African Businesses')
@section('meta_description', 'Belfor Tech Consultants designs HR platforms, ERP/POS solutions, and AI-ready cloud products for ambitious companies in Nairobi, Kenya, and across Africa. Partner with senior engineers who ship secure, scalable software faster.')
@section('meta_image', asset('assets/images/background-image.jpg'))
@section('meta_robots', 'index, follow')
@section('meta_locale', 'en_KE')
@section('meta_sameas', '"https://www.linkedin.com/company/belfor-tech-consultant/"')
@section('meta_image', asset('assets/images/hero/h10-hero-banner.webp'))

@push('styles')
    <style>
        .h10-hero-award-wrapper .circle-text {
            animation: none !important;
        }

        /* Modern Enhancements */

        /* Hero Section Improvements */
        .banner-content-2 .banner-title {
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .banner-content-2 .banner-title span {
            color: #008dc0;
            background: linear-gradient(135deg, #008dc0 0%, #006a92 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Fallback for browsers that don't support background-clip */
        @supports not ((-webkit-background-clip: text) or (background-clip: text)) {
            .banner-content-2 .banner-title span {
                color: #008dc0;
            }
        }

        .h6-hero-history {
            background: linear-gradient(135deg, rgba(0, 141, 192, 0.1) 0%, rgba(0, 106, 146, 0.1) 100%);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid rgba(0, 141, 192, 0.2);
            backdrop-filter: blur(10px);
        }

        .h6-hero-history-title {
            background: linear-gradient(135deg, #008dc0 0%, #006a92 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }

        .h10-hero-banner {
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
        }

        .tj-primary-btn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .tj-primary-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .stats-section {
            background: linear-gradient(135deg, #020e0d 0%, #0a1f1e 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none"><path fill="%23ffffff" fill-opacity="0.03" d="M0,50 Q250,0 500,50 T1000,50 L1000,100 L0,100 Z"></path></svg>');
            opacity: 0.1;
        }

        .stat-card {
            text-align: center;
            padding: 30px 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .stat-number {
            font-size: 48px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 10px;
            display: block;
        }

        .stat-label {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        .tech-stack-section {
            background: #f8f9fa;
            padding: 60px 0;
        }

        .tech-stack-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .tech-item {
            text-align: center;
            padding: 25px;
            background: #fff;
            border-radius: 15px;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .tech-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border-color: rgba(0, 0, 0, 0.1);
        }

        .tech-item i {
            font-size: 40px;
            margin-bottom: 12px;
            display: block;
            background: linear-gradient(135deg, #008dc0 0%, #006a92 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .tech-item span {
            font-size: 14px;
            color: #333;
            font-weight: 600;
        }

        .cta-banner {
            background: linear-gradient(135deg, #008dc0 0%, #006a92 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .cta-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(30px); }
        }

        .cta-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: #fff;
        }

        .cta-content h2 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .cta-content p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        .btn-white {
            background: #fff !important;
            color: #008dc0 !important;
            border: 2px solid #fff !important;
        }

        .btn-white:hover {
            background: transparent !important;
            color: #fff !important;
        }

        .btn-outline-white {
            background: transparent !important;
            color: #fff !important;
            border: 2px solid rgba(255, 255, 255, 0.5) !important;
        }

        .btn-outline-white:hover {
            background: #fff !important;
            color: #008dc0 !important;
            border-color: #fff !important;
        }

        .social-proof-section {
            background: #fff;
            padding: 60px 0;
        }

        .metric-highlight {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            padding: 20px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .metric-highlight i {
            font-size: 32px;
            color: #008dc0;
        }

        .metric-highlight .metric-text h4 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
            color: #333;
        }

        .metric-highlight .metric-text p {
            font-size: 14px;
            color: #666;
            margin: 0;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .feature-card-modern {
            padding: 35px;
            background: #fff;
            border-radius: 20px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .feature-card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #008dc0 0%, #006a92 100%);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .feature-card-modern:hover::before {
            transform: scaleX(1);
        }

        .feature-card-modern:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            border-color: rgba(0, 141, 192, 0.3);
        }

        .feature-icon-modern {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #008dc0 0%, #006a92 100%);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            transition: all 0.3s ease;
        }

        .feature-card-modern:hover .feature-icon-modern {
            transform: rotateY(360deg);
        }

        .feature-icon-modern i {
            font-size: 32px;
            color: #fff;
        }

        .feature-card-modern h4 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #1a1a1a;
        }

        .feature-card-modern p {
            font-size: 15px;
            line-height: 1.7;
            color: #666;
        }

        /* Service Section Enhancements */
        .service-item.style-4 {
            background: #fff;
            border-radius: 25px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .service-item.style-4::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #008dc0 0%, #006a92 100%);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .service-item.style-4:hover::before {
            transform: scaleX(1);
        }

        .service-item.style-4:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
            border-color: rgba(0, 141, 192, 0.2);
        }

        .service-icon {
            transition: all 0.4s ease;
        }

        .service-item.style-4:hover .service-icon {
            transform: scale(1.1) rotateY(360deg);
        }

        /* Blog Section Enhancements */
        .blog-item.style-2 {
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .blog-item.style-2:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .blog-thumb {
            border-radius: 20px 20px 0 0;
            overflow: hidden;
        }

        .blog-thumb img {
            transition: transform 0.5s ease;
        }

        .blog-item.style-2:hover .blog-thumb img {
            transform: scale(1.1);
        }

        /* Pricing Card Enhancements */
        .pricing-box.h10-pricing-box {
            border-radius: 25px;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.08);
        }

        .pricing-box.h10-pricing-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.12);
        }

        .pricing-box.h10-pricing-box.active {
            border: 2px solid #008dc0;
            box-shadow: 0 20px 40px rgba(0, 141, 192, 0.2);
        }

        /* Testimonial Enhancements */
        .testimonial-item {
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .testimonial-item:hover {
            transform: translateY(-5px);
        }

        .author-img img {
            border-radius: 50%;
            border: 3px solid rgba(0, 141, 192, 0.2);
        }

        /* Process Section Enhancements */
        .h10-process-item {
            position: relative;
            padding: 35px;
            background: #fff;
            border-radius: 25px;
            margin-bottom: 30px;
            border: 1px solid rgba(0, 0, 0, 0.06);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .h10-process-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(180deg, #008dc0 0%, #006a92 100%);
            transform: scaleY(0);
            transform-origin: top;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .h10-process-item:hover::before {
            transform: scaleY(1);
        }

        .h10-process-item:hover {
            transform: translateX(10px);
            box-shadow: -10px 10px 40px rgba(0, 141, 192, 0.15);
            border-color: rgba(0, 141, 192, 0.2);
        }

        .h10-process-sln {
            display: inline-block;
            padding: 8px 20px;
            background: linear-gradient(135deg, rgba(0, 141, 192, 0.1) 0%, rgba(0, 106, 146, 0.1) 100%);
            border-radius: 50px;
            color: #008dc0;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 20px;
            border: 1px solid rgba(0, 141, 192, 0.2);
            transition: all 0.3s ease;
        }

        .h10-process-item:hover .h10-process-sln {
            background: linear-gradient(135deg, #008dc0 0%, #006a92 100%);
            color: #fff;
            transform: scale(1.05);
        }

        .h10-process-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #008dc0 0%, #006a92 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(0, 141, 192, 0.2);
        }

        .h10-process-icon i {
            font-size: 36px;
            color: #fff;
            transition: transform 0.4s ease;
        }

        .h10-process-item:hover .h10-process-icon {
            transform: rotateY(360deg) scale(1.1);
            box-shadow: 0 15px 40px rgba(0, 141, 192, 0.3);
        }

        .h10-process-item:hover .h10-process-icon i {
            transform: scale(1.1);
        }

        .h10-process-content .title {
            font-size: 22px;
            font-weight: 700;
            color: #0c1e21;
            margin-bottom: 15px;
            transition: color 0.3s ease;
        }

        .h10-process-item:hover .h10-process-content .title {
            color: #008dc0;
        }

        .h10-process-content .desc {
            font-size: 15px;
            line-height: 1.7;
            color: #364e52;
        }

        .h10-process-wrapper {
            position: relative;
        }

        .h10-process-wrapper::before {
            content: '';
            position: absolute;
            left: 40px;
            top: 80px;
            bottom: 80px;
            width: 2px;
            background: linear-gradient(180deg,
                transparent 0%,
                rgba(0, 141, 192, 0.2) 10%,
                rgba(0, 141, 192, 0.4) 50%,
                rgba(0, 141, 192, 0.2) 90%,
                transparent 100%
            );
        }

        @media (max-width: 991px) {
            .h10-process-wrapper::before {
                display: none;
            }
        }

        /* Marquee Section Enhancements */
        .tj-marquee-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .tj-marquee-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 50%, rgba(0, 141, 192, 0.05) 0%, transparent 50%),
                        radial-gradient(circle at 80% 50%, rgba(0, 106, 146, 0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        .marquee-wrapper {
            position: relative;
            z-index: 1;
        }

        .marquee-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 30px 40px;
            background: #fff;
            border-radius: 20px;
            border: 2px solid transparent;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .marquee-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 141, 192, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .marquee-item:hover::before {
            left: 100%;
        }

        .marquee-item:hover {
            transform: translateY(-8px) scale(1.02);
            border-color: rgba(0, 141, 192, 0.3);
            box-shadow: 0 15px 40px rgba(0, 141, 192, 0.15);
        }

        .marquee-text {
            font-size: 24px;
            font-weight: 700;
            color: var(--tj-color-heading-primary, #0c1e21);
            margin: 0;
            white-space: nowrap;
            transition: all 0.3s ease;
            position: relative;
        }

        .marquee-text::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #008dc0 0%, #006a92 100%);
            transition: width 0.4s ease;
        }

        .marquee-item:hover .marquee-text {
            color: #008dc0;
        }

        .marquee-item:hover .marquee-text::after {
            width: 100%;
        }

        /* Add gaps between marquee items */
        .marquee-slider .swiper-wrapper {
            gap: 25px;
            padding: 10px 0;
        }

        .marquee-slider .swiper-slide {
            width: auto !important;
            margin-right: 0 !important;
        }

        .marquee-img {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(0, 141, 192, 0.1) 0%, rgba(0, 106, 146, 0.1) 100%);
            border-radius: 15px;
            transition: all 0.4s ease;
            padding: 12px;
        }

        .marquee-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: grayscale(20%);
            transition: all 0.4s ease;
        }

        .marquee-item:hover .marquee-img {
            background: linear-gradient(135deg, #008dc0 0%, #006a92 100%);
            transform: rotateY(360deg);
            box-shadow: 0 10px 30px rgba(0, 141, 192, 0.3);
        }

        .marquee-item:hover .marquee-img img {
            filter: grayscale(0%) brightness(1.2);
            transform: scale(1.1);
        }

        /* Add gradient overlay to marquee section edges */
        .marquee-wrapper::before,
        .marquee-wrapper::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 100px;
            z-index: 2;
            pointer-events: none;
        }

        .marquee-wrapper::before {
            left: 0;
            background: linear-gradient(90deg, #f8f9fa 0%, transparent 100%);
        }

        .marquee-wrapper::after {
            right: 0;
            background: linear-gradient(90deg, transparent 0%, #f8f9fa 100%);
        }

        @media (max-width: 768px) {
            .marquee-item {
                padding: 20px 30px;
                gap: 15px;
            }

            .marquee-text {
                font-size: 18px;
            }

            .marquee-img {
                width: 50px;
                height: 50px;
            }
        }

        /* Smooth Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .wow {
            visibility: hidden;
        }

        .wow.fadeInUp {
            animation: fadeInUp 0.8s ease forwards;
            visibility: visible;
        }

        .wow.slideInRight {
            animation: slideInRight 0.8s ease forwards;
            visibility: visible;
        }

        /* Additional Modern Enhancements */

        /* Parallax Effect for Hero */
        .h10-hero {
            position: relative;
            overflow: hidden;
        }

        .banner-content-2 {
            position: relative;
            z-index: 2;
        }

        /* Floating Animation for Elements */
        @keyframes float-slow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        @keyframes float-medium {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
        }

        .float-animation {
            animation: float-slow 6s ease-in-out infinite;
        }

        .circle-text {
            animation: float-medium 8s ease-in-out infinite !important;
        }

        /* Gradient Text Animation */
        @keyframes gradient-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .gradient-animated {
            background-size: 200% auto;
            animation: gradient-shift 3s ease infinite;
        }

        /* Pulse Effect for CTAs */
        @keyframes pulse-ring {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            100% {
                transform: scale(1.3);
                opacity: 0;
            }
        }

        .tj-primary-btn {
            position: relative;
            overflow: visible;
        }

        .tj-primary-btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            border: 2px solid #008dc0;
            border-radius: 50px;
            transform: translate(-50%, -50%);
            animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.2, 1) infinite;
            opacity: 0;
        }

        .tj-primary-btn:hover::after {
            animation: none;
        }

        /* Testimonial Card Improvements */
        .testimonial-item {
            background: #fff;
            padding: 35px;
            position: relative;
            overflow: hidden;
        }

        .testimonial-item::before {
            content: '"';
            position: absolute;
            top: 10px;
            left: 20px;
            font-size: 120px;
            font-family: Georgia, serif;
            color: rgba(0, 141, 192, 0.05);
            line-height: 1;
            z-index: 0;
        }

        .testimonial-item .desc {
            position: relative;
            z-index: 1;
        }

        .star-ratings {
            position: relative;
            display: inline-block;
        }

        .star-ratings .fill-ratings {
            color: #ffc107;
            filter: drop-shadow(0 2px 4px rgba(255, 193, 7, 0.3));
        }

        /* Blog Card Hover Enhancement */
        .blog-item.style-2 {
            background: #fff;
            position: relative;
        }

        .blog-item.style-2::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 141, 192, 0.05) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }

        .blog-item.style-2:hover::after {
            opacity: 1;
        }

        /* Pricing Badge Enhancement */
        .pricing-badge {
            position: relative;
            overflow: hidden;
        }

        .pricing-badge::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: rotate(45deg);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(100%) rotate(45deg); }
        }

        /* Loading State for Interactive Elements */
        .interactive-load {
            transform: scale(0.95);
            opacity: 0;
            animation: scaleIn 0.5s ease forwards;
        }

        @keyframes scaleIn {
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Smooth Color Transitions */
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Client Logo Enhancement */
        .client-logo {
            position: relative;
            transition: all 0.3s ease;
            filter: grayscale(100%) opacity(0.6);
        }

        .client-logo:hover {
            filter: grayscale(0%) opacity(1);
            transform: scale(1.1);
        }

        .client-logo img {
            transition: all 0.3s ease;
        }

        /* Video Background Enhancement */
        .h10-hero-banner-video video {
            transition: transform 0.3s ease;
        }

        .h10-hero:hover .h10-hero-banner-video video {
            transform: scale(1.02);
        }

        /* Section Backgrounds */
        .section-gap {
            position: relative;
        }

        /* Button Magnetic Effect */
        .tj-primary-btn {
            will-change: transform;
        }

        @media (max-width: 768px) {
            .stat-number { font-size: 36px; }
            .cta-content h2 { font-size: 32px; }
            .tech-stack-grid { grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); gap: 20px; }
            .feature-grid { grid-template-columns: 1fr; }
            .h10-hero-banner { border-radius: 15px; }

            .tj-primary-btn::after {
                display: none;
            }

            .testimonial-item::before {
                font-size: 80px;
            }
        }
    </style>
@endpush

@section('content')
    <main id="primary" class="site-main">
            <div class="top-space-15"></div>
            <!-- start: Banner Section -->
            <section class="tj-banner-section-2 h10-hero section-gap-x zoom-on-scroll-wrapper">
              <div class="container">
                <div class="row flex-column-reverse flex-lg-row">
                  <div class="col-lg-4 col-xl-3">
                    <div class="h10-hero-award-wrapper">
                      <div class="h6-hero-history wow fadeInUp" data-wow-delay=".3s">
                        <div class="h6-hero-history-title">#1 African Tech Studio</div>
                        <p class="h6-hero-history-desc">We craft human-centered HR platforms, ERP/POS solutions, and AI-powered apps that streamline operations and unlock growth.</p>
                      </div>
                      <div class="circle-text-wrap wow bounceInLeft" data-wow-delay=".5s">
                        <span class="circle-text" data-bg-image="{{ asset('assets/images/service/Hero-1.png') }}"></span>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-8 col-xl-9">
                    <div class="banner-content-2">
                  <h1 class="banner-title text-anim">Empowering Businesses with <br>Human-centred Technology.</br><i class="tji-curve-arrow wow fadeInRight" data-wow-delay=".7s"></i>
                  </h1>
                      <div class="banner-desc-area wow fadeInUp" data-wow-delay=".7s">
                        <a class="tj-primary-btn" href="{{ route('contact.show') }}">
                          <span class="btn-text"><span>Book a strategy call</span></span>
                          <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                        </a>
                        <div class="banner-desc">Our Nairobi-led, globally distributed team blends enterprise experience with startup velocity to deliver secure, scalable platforms across HRTech, fintech, and logistics. Let’s architect the future of your operations.</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="container-fluid gap-0">
                <div class="row">
                  <div class="col-12">
                    <div class="h10-hero-banner zoom-on-scroll">
                      <div class="h10-hero-banner-img h10-hero-banner-video">
                        <video autoplay="" loop="" muted="" playsinline="" data-wf-ignore="true" data-object-fit="cover" poster="assets/images/hero/h10-hero-banner.webp">
                          <source src="assets/media/Innovators1.mp4" data-wf-ignore="true">
                          <source src="assets/media/Innovators1.mp4" data-wf-ignore="true">
                        </video>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="bg-shape-1">
                <img src="assets/images/shape/pattern-2.svg" alt="">
              </div>
              <div class="bg-shape-2">
                <img src="assets/images/shape/pattern-3.svg" alt="">
              </div>
            </section>
            <!-- end: Banner Section -->

            <!-- start: Service Section -->
            <section id="services" class="h5-service-section h10-service section-gap">
              <div class="container">
                <div class="row">
                  <div class="col-12">
                    <div class="sec-heading-wrap style-8">
                      <div class="heading-wrap-content">
                        <div class="sec-heading style-3">
                          <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i> Services</span>
                          <h2 class="sec-title text-anim">Full-stack product teams for HR, fintech, and enterprise platforms.</h2>
                        </div>
                        <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                          <a class="tj-primary-btn" href="{{ route('home') }}#services">
                            <span class="btn-text"><span>Explore More</span></span>
                            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                @php
$serviceCatalog = collect(config('services.items', []));
                @endphp
                <div class="row ">
                  <div class="col-12">
                    <div class="service-wrapper h10-service-wrapper wow fadeInUp" data-wow-delay=".4s">
                      <div class="swiper h10-service-slider">
                        <div class="swiper-wrapper">
                          @foreach ($serviceCatalog as $index => $service)
                            <div class="swiper-slide">
                              <div class="service-item style-4 wow fadeInUp" data-wow-delay="{{ number_format(0.1 + ($index * 0.2), 1) }}s">
                                <h6 class="h10-service-sln">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}.</h6>
                                <div class="service-icon">
                                  <i class="{{ $service['icon'] }}"></i>
                                </div>
                                <div class="service-content">
                                  <h4 class="title">
                                    <a href="{{ route('services.show', $service['slug']) }}">{{ $service['short_label'] ?? $service['name'] }}</a>
                                  </h4>
                                  <p class="desc">{{ $service['summary'] }}</p>
                                  <a class="text-btn" href="{{ route('services.show', $service['slug']) }}">
                                    <span class="btn-text"><span>Learn More</span></span>
                                    <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                                  </a>
                                </div>
                              </div>
                            </div>
                          @endforeach
                        </div>
                        <div class="swiper-pagination-area"></div>
                      </div>
                    </div>


                  </div>

                </div>
              </div>
            </section>
            <!-- end: Service Section -->

            <!-- start: Marquee Section -->
            <section class="tj-marquee-section section-gap-x">
              <div class="container">
                <div class="row">
                  <div class="col-12">
                    <div class="sec-heading style-3 sec-heading-centered mb-5">
                      <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i> Industries We Serve</span>
                      <h2 class="sec-title text-anim">Trusted Across Multiple Sectors</h2>
                      <p class="wow fadeInUp" data-wow-delay=".5s">From startups to enterprises, we deliver cutting-edge solutions across diverse industries</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="marquee-wrapper">
                <div class="swiper marquee-slider">
                  <div class="swiper-wrapper">
                    <div class="swiper-slide marquee-item wow fadeInUp" data-wow-delay=".3s">
                      <h4 class="marquee-text" style="color:#0c1e21">HRTech</h4>
                      <div class="marquee-img">
                        <img src="assets/images/marquee/new-hire.png" alt="HRTech Solutions Icon">
                      </div>
                    </div>
                    <div class="swiper-slide marquee-item wow fadeInUp" data-wow-delay=".35s">
                      <h4 class="marquee-text">FinTech</h4>
                      <div class="marquee-img">
                        <img src="assets/images/marquee/fintech.png" alt="FinTech Solutions Icon">
                      </div>
                    </div>
                    <div class="swiper-slide marquee-item wow fadeInUp" data-wow-delay=".4s">
                      <h4 class="marquee-text">AgriTech</h4>
                      <div class="marquee-img">
                        <img src="assets/images/marquee/agriculture.png" alt="AgriTech Solutions Icon">
                      </div>
                    </div>
                    <div class="swiper-slide marquee-item wow fadeInUp" data-wow-delay=".45s">
                      <h4 class="marquee-text">EduTech</h4>
                      <div class="marquee-img">
                        <img src="assets/images/marquee/edu.png" alt="EduTech Solutions Icon">
                      </div>
                    </div>
                    <div class="swiper-slide marquee-item wow fadeInUp" data-wow-delay=".5s">
                      <h4 class="marquee-text">HealthTech</h4>
                      <div class="marquee-img">
                        <img src="assets/images/marquee/health-insurance.png" alt="HealthTech Solutions Icon">
                      </div>
                    </div>
                    <div class="swiper-slide marquee-item wow fadeInUp" data-wow-delay=".55s">
                      <h4 class="marquee-text">Telecom & Media</h4>
                      <div class="marquee-img">
                        <img src="assets/images/marquee/signal-tower.png" alt="Telecom and Media Solutions Icon">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>
            <!-- end: Marquee Section -->

            <!-- start: Stats Section -->
            <section class="stats-section">
              <div class="container">
                <div class="row">
                  <div class="col-12 text-center mb-5">
                    <h2 class="sec-title text-white wow fadeInUp" data-wow-delay=".3s">Trusted by Leading Organizations</h2>
                    <p class="text-white-50 wow fadeInUp" data-wow-delay=".4s">Delivering exceptional results across Africa</p>
                  </div>
                </div>
                <div id="stats-container"></div>
              </div>
            </section>
            <!-- end: Stats Section -->

            <!-- start: Why Choose Us Section -->
            <section class="social-proof-section section-gap">
              <div class="container">
                <div class="row">
                  <div class="col-12">
                    <div class="sec-heading style-3 sec-heading-centered">
                      <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i> Why Choose Us</span>
                      <h2 class="sec-title text-anim">Built for Scale, Designed for Impact</h2>
                      <p class="wow fadeInUp" data-wow-delay=".5s">We combine technical excellence with deep industry knowledge to deliver solutions that transform businesses</p>
                    </div>
                  </div>
                </div>
                <div id="features-container"></div>
              </div>
            </section>
            <!-- end: Why Choose Us Section -->

            <!-- start: Tech Stack Section -->
            <section class="tech-stack-section">
              <div class="container">
                <div class="row">
                  <div class="col-12">
                    <div class="sec-heading style-3 sec-heading-centered">
                      <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i> Technology Stack</span>
                      <h2 class="sec-title text-anim">Powered by Modern Technologies</h2>
                      <p class="wow fadeInUp" data-wow-delay=".5s">We leverage cutting-edge tools and frameworks to build robust, future-proof solutions</p>
                    </div>
                  </div>
                </div>
                <div id="tech-stack-container"></div>
              </div>
            </section>
            <!-- end: Tech Stack Section -->

            <!-- start: Process Section -->
            <section class="h10-process section-gap section-gap-x tj-sticky-panel-3-container">
              <div class="container">
                <div class="row">
                  <div class="col-12 col-lg-5">
                    <div class="sec-heading style-3 tj-sticky-panel-3">
                      <span class="sub-title"><i class="tji-box"></i> Our 5-Step Workflow</span>
                      <h2 class="sec-title text-anim">Our 5-step process ensures efficient, transparent, and high-impact IT solutions.</h2>
                      <div class="h10-process-more">
                        <a class="tj-primary-btn" href="aboout.html">
                          <span class="btn-text"><span>Explore More</span></span>
                          <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                        </a>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-lg-7 ">
                    <div class="h10-process-wrapper">
                      <div class="h10-process-item tj-sticky-panel-3 wow slideInRight" data-wow-delay=".3s">
                        <h6 class="h10-process-sln">Step 01</h6>
                        <div class="h10-process-icon">
                          <i class="tji-growth"></i>
                        </div>
                        <div class="h10-process-content">
                          <h4 class="title">Discovery & Ideation</h4>
                          <p class="desc">We begin by understanding your vision. Through in-depth discussions, we capture your goals, challenges, and user
                        stories. This foundation helps us define key features, technical requirements, and coding standards that guide the
                        project from start to finish.
                          </p>
                        </div>
                      </div>
                      <div class="h10-process-item tj-sticky-panel-3 wow slideInRight" data-wow-delay=".4s">
                        <h6 class="h10-process-sln">Step 02</h6>
                        <div class="h10-process-icon">
                          <i class="tji-worldwide"></i>
                        </div>
                        <div class="h10-process-content">
                          <h4 class="title">Planning & Strategy</h4>
                          <p class="desc">Our experts create a detailed project roadmap with clear milestones and timelines. We identify resources, assess risks,
                        and define success metrics to ensure every step aligns with your objectives, budget, and overall business goals.
                          </p>
                        </div>
                      </div>
                      <div class="h10-process-item tj-sticky-panel-3 wow slideInRight" data-wow-delay=".5s">
                        <h6 class="h10-process-sln">Step 03</h6>
                        <div class="h10-process-icon">
                          <i class="tji-complete"></i>
                        </div>
                        <div class="h10-process-content">
                          <h4 class="title">Design & Development</h4>
                          <p class="desc">We craft intuitive UI/UX designs and develop robust, scalable solutions tailored to your business needs. Our team
                        follows best practices and coding standards to ensure high-quality, efficient, and future-ready software.
                          </p>
                        </div>
                      </div>
                        <div class="h10-process-item tj-sticky-panel-3 wow slideInRight" data-wow-delay=".6s">
                            <h6 class="h10-process-sln">Step 04</h6>
                            <div class="h10-process-icon">
                                <i class="tji-complete"></i>
                            </div>
                            <div class="h10-process-content">
                                <h4 class="title">Testing & Deployment</h4>
                                <p class="desc">We conduct rigorous quality assurance and performance testing to ensure your solution is reliable and bug-free. Once
                                approved, we deploy seamlessly, delivering a fully functional system that meets your business objectives and user
                                expectations.
                                </p>
                            </div>
                        </div>
                        <div class="h10-process-item tj-sticky-panel-3 wow slideInRight" data-wow-delay=".7s">
                            <h6 class="h10-process-sln">Step 05</h6>
                            <div class="h10-process-icon">
                                <i class="tji-complete"></i>
                            </div>
                            <div class="h10-process-content">
                                <h4 class="title">Support & Optimization</h4>
                                <p class="desc">After deployment, we provide ongoing maintenance, updates, and performance enhancements. Our team ensures your solution
                                continues to operate smoothly, adapts to evolving needs, and delivers sustained value for your business.
                                </p>
                            </div>
                        </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="bg-shape-1">
                <img src="assets/images/shape/pattern-2.svg" alt="">
              </div>
              <div class="bg-shape-2">
                <img src="assets/images/shape/pattern-3.svg" alt="">
              </div>
              <div class="bg-shape-3">
                <img src="./assets/images/shape/h7-testimonial-shape-blur.svg" alt="">
              </div>
            </section>
            <!-- end: Process Section -->


            <!-- start: Testimonial Section -->
            <section class="h10-project section-gap section-gap-x">
              <div class="container">
                <div class="row justify-content-between">
                  <div class="col-12">
                    <div class="sec-heading-wrap">
                      <div class="heading-wrap-content">
                        <div class="sec-heading style-3">
                          <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i>Client
                            Feedback</span>
                          <h2 class="sec-title text-anim">What Our Clients Say About Us</h2>
                        </div>
                        <div class="slider-navigation d-none d-md-inline-flex wow fadeInUp" data-wow-delay=".5s">
                          <div class="slider-prev">
                            <span class="anim-icon">
                              <i class="tji-arrow-left"></i>
                              <i class="tji-arrow-left"></i>
                            </span>
                          </div>
                          <div class="slider-next">
                            <span class="anim-icon">
                              <i class="tji-arrow-right"></i>
                              <i class="tji-arrow-right"></i>
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>

              </div>
              <div class="container-fluid gap-0">
                <div class="row">
                  <div class="col-12">
                    <div class="testimonial-wrapper h8-testimonial-wrapper  wow fadeInUp" data-wow-delay=".3s">
                      <div class="swiper swiper-container h10-testimonial-slider">
                        <div class="swiper-wrapper">
                          <div class="swiper-slide">
                            <div class="testimonial-item">
                              <div class="testimonial-author">
                                <div class="author-inner">
                                  <div class="author-img">
                                    <img src="assets/images/testimonial/Ellipse42.png" alt="Portrait of Belfor client Amina W.">
                                  </div>
                                  <div class="author-header">
                                    <h5 class="title">Micheal Otieno</h5>
                                    <span class="designation">Shop Owner</span>
                                  </div>
                                </div>
                              </div>
                              <div class="desc">
                                <p>Switching to Belfor Tech’s Ontap Global Workspace has been a game changer. It saves us hours every week, and tracking sales is now
                                faster and more accurate than ever.</p>
                              </div>
                              <div class="star-ratings">
                                <div class="fill-ratings" style="width: 100%">
                                  <span>★★★★★</span>
                                </div>
                                <div class="empty-ratings">
                                  <span>★★★★★</span>
                                </div>
                              </div>

                            </div>
                          </div>
                          <div class="swiper-slide">
                            <div class="testimonial-item">
                              <div class="testimonial-author">
                                <div class="author-inner">
                                  <div class="author-img">
                                    <img src="assets/images/testimonial/tes-img05.jpg" alt="Portrait of Belfor client David K.">
                                  </div>
                                  <div class="author-header">
                                    <h5 class="title">Julient Nyaboke</h5>
                                    <span class="designation">CEO</span>
                                  </div>
                                </div>
                              </div>
                              <div class="desc">
                                <p>I had tried working with 2 companies in Nairobi and it’s like they were not understanding me and my business. They were
                                making me look like am a mad woman 🤣 I was so frustrated. I prayed about it and next day i saw your AD on instagram.
                                You truly understand my business and I am so happy . Thank you so much"
                                </p>
                              </div>
                              <div class="star-ratings">
                                <div class="fill-ratings" style="width: 100%">
                                  <span>★★★★★</span>
                                </div>
                                <div class="empty-ratings">
                                  <span>★★★★★</span>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="swiper-slide">
                            <div class="testimonial-item">
                              <div class="testimonial-author">
                                <div class="author-inner">
                                  <div class="author-img">
                                    <img src="assets/images/testimonial/tes-img03.jpg" alt="Portrait of Belfor client Grace N.">
                                  </div>
                                  <div class="author-header">
                                    <h5 class="title">Jane Mugambi</h5>
                                    <span class="designation">Business Owner</span>
                                  </div>
                                </div>
                              </div>
                              <div class="desc">
                                <p>Belfor Tech turned my ideas into reality with expert web development. Reliable, creative, and easy to work with
                                </p>
                              </div>
                              <div class="star-ratings">
                                <div class="fill-ratings" style="width: 100%">
                                  <span>★★★★★</span>
                                </div>
                                <div class="empty-ratings">
                                  <span>★★★★★</span>
                                </div>
                              </div>
                            </div>
                          </div>
                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="testimonial-author">
                                    <div class="author-inner">
                                        <div class="author-img">
                                            <img src="assets/images/testimonial/tes-img02.jpg" alt="Portrait of Belfor client Grace N.">
                                        </div>
                                        <div class="author-header">
                                            <h5 class="title">Jane Mugambi</h5>
                                            <span class="designation">Business Owner</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="desc">
                                    <p>I absolutely love Ontap Global Workspace! It's fast, reliable, and user-friendly. The Belfor Tech team is always responsive and
                                    supportive. I’ll definitely keep using their services and highly recommend them to others!"
                                    </p>
                                </div>
                                <div class="star-ratings">
                                    <div class="fill-ratings" style="width: 100%">
                                        <span>★★★★★</span>
                                    </div>
                                    <div class="empty-ratings">
                                        <span>★★★★★</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="swiper-pagination-area"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="bg-shape-1">
                <img src="assets/images/shape/pattern-2.svg" alt="">
              </div>
              <div class="bg-shape-2">
                <img src="assets/images/shape/pattern-3.svg" alt="">
              </div>
            </section>
            <!-- end: Testimonial Section -->

            <!-- start: CTA Banner Section -->
            <section class="cta-banner">
              <div class="container">
                <div class="row">
                  <div class="col-12">
                    <div class="cta-content">
                      <h2 class="wow fadeInUp" data-wow-delay=".3s">Ready to Transform Your Business?</h2>
                      <p class="wow fadeInUp" data-wow-delay=".4s">Let's build something extraordinary together. Our team is ready to turn your vision into reality.</p>
                      <div class="d-flex justify-content-center gap-3 flex-wrap wow fadeInUp" data-wow-delay=".5s">
                        <a class="tj-primary-btn btn-white" href="{{ route('contact.show') }}">
                          <span class="btn-text"><span>Start Your Project</span></span>
                          <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                        </a>
                        <a class="tj-primary-btn btn-outline-white" href="{{ route('home') }}#services">
                          <span class="btn-text"><span>View Our Work</span></span>
                          <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>
            <!-- end: CTA Banner Section -->

            <!-- start: Pricing Section -->
            @php
$pricingPlans = collect($pricingPlans ?? config('pricing.plans'));
            @endphp
            <section class="h10-pricing section-gap">
              <div class="container">
                <div class="row">
                  <div class="col-12">
                    <div class="sec-heading style-3 sec-heading-centered">
                      <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i>Our PRICING PLAN</span>
                      <h2 class="sec-title text-anim">Our Pricing Plan.</h2>
                    </div>
                  </div>
                </div>
                <div class="row row-gap-4">
                  @foreach ($pricingPlans as $plan)
                    @php
    $isFeatured = data_get($plan, 'is_featured', false);
    $isQuote = data_get($plan, 'price.is_quote', false);
    $badge = data_get($plan, 'badge');
    $wowDelay = sprintf('%.1f', 0.5 + ($loop->index * 0.2));
    $ctaRoute = data_get($plan, 'cta.route');
    $ctaUrl = $ctaRoute ? route($ctaRoute) : '#';
    $ctaLabel = data_get($plan, 'cta.label', 'Choose Plan');
    $featureMeta = data_get($plan, 'features', []);
    $listClass = data_get($featureMeta, 'list_class', 'list-items');
                    @endphp
                    <div class="col-xl-4 col-md-6">
                      <div class="pricing-box h10-pricing-box{{ $isFeatured ? ' active' : '' }} wow fadeInUp" data-wow-delay=".{{ $wowDelay }}s">
                        <div class="pricing-header">
                          @if ($badge)
                            <div class="pricing-badge">
                              @if (!empty($badge['icon']))
                                <i class="{{ $badge['icon'] }}"></i>
                              @endif
                              <span>{{ $badge['text'] ?? '' }}</span>
                            </div>
                          @endif
                          <h4 class="package-name">{{ data_get($plan, 'name') }}</h4>
                          <div class="package-desc">
                            <p>{{ data_get($plan, 'summary') }}</p>
                          </div>
                          @if ($isQuote)
                            <div class="package-price package-price--quote">
                              <span class="package-period">{{ data_get($plan, 'price.label', 'Request Quote') }}</span>
                            </div>
                          @else
                            <div class="package-price">
                              <span class="package-currency">{{ data_get($plan, 'price.currency') }}</span>
                              <span class="price-number">{{ data_get($plan, 'price.amount') }}</span>
                            </div>
                          @endif
                        </div>
                        <div class="pricing-body">
                          <div class="{{ $listClass }}">
                            <div class="title-wrapper">
                              <h5 class="title">{{ data_get($featureMeta, 'title', 'Features') }}</h5>
                              @if (!empty($featureMeta['description']))
                                <p class="desc">{{ $featureMeta['description'] }}</p>
                              @endif
                            </div>
                            <ul>
                              @foreach (data_get($featureMeta, 'items', []) as $feature)
                                <li><i class="tji-list"></i>{{ $feature }}</li>
                              @endforeach
                            </ul>
                          </div>
                          <div class="pricing-btn">
                            <a class="text-btn" href="{{ $ctaUrl }}">
                              <span class="btn-text"><span>{{ $ctaLabel }}</span></span>
                              <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>

            </section>
            <!-- end: Pricing Section -->

            <!-- start: Client Section -->
            <section class="tj-client-section-2 h6-client section-gap-x wow fadeInUp" data-wow-delay=".4s">
              <div class="container-fluid client-container">
                <div class="row">
                  <div class="col-12">
                    <div class="h6-client-title-wrapper">
                      <h6 class="h6-client-title">We’re proud to partner with best-in-class teams</h6>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="swiper client-slider client-slider-2 h6-client-slider">
                      <div class="swiper-wrapper">
                        <div class="swiper-slide client-item">
                          <div class="client-logo">
                            <img src="assets/images/brands/logo.png" alt="Strategic partner brand 1 logo">
                          </div>
                        </div>
                        <div class="swiper-slide client-item">
                          <div class="client-logo">
                            <img src="assets/images/brands/SHULE1_LOGO.png" alt="Strategic partner brand 2 logo">
                          </div>
                        </div>
                        <div class="swiper-slide client-item">
                          <div class="client-logo">
                            <img src="assets/images/brands/image10.png" alt="Strategic partner brand 3 logo">
                          </div>
                        </div>
                        <div class="swiper-slide client-item">
                          <div class="client-logo">
                            <img src="assets/images/brands/paystack.png" alt="Strategic partner brand 4 logo">
                          </div>
                        </div>
                        <div class="swiper-slide client-item">
                          <div class="client-logo">
                            <img src="assets/images/brands/Frame-16865532.png" alt="Strategic partner brand 5 logo">
                          </div>
                        </div>
                        <div class="swiper-slide client-item">
                          <div class="client-logo">
                            <img src="assets/images/brands/Content.png" alt="Strategic partner brand 6 logo">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>
            <!-- end: Client Section -->

            <!-- start: Blog Section -->
            <section class="h10-blog section-gap">
              <div class="container">
                <div class="row">
                  <div class="col-12">
                    <div class="sec-heading-wrap ">
                      <div class="heading-wrap-content">
                        <div class="sec-heading style-3">
                          <span class="sub-title wow fadeInUp" data-wow-delay=".3s"><i class="tji-box"></i>Insights &
                            Ideas</span>
                          <h2 class="sec-title text-anim">The Ultimate Resource.</h2>
                        </div>
                        <div class="btn-area wow fadeInUp" data-wow-delay=".8s">
                          <a class="tj-primary-btn" href="{{ route('blog.index') }}">
                            <span class="btn-text"><span>Explore All</span></span>
                            <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 ">
                    @php($latestPosts = $latestPosts ?? collect())
                    <div class="blog-wrapper h8-blog-wrapper h10-blog-wrapper ">
                      @forelse ($latestPosts as $post)
                        @php($delay = number_format(0.3 + ($loop->index * 0.1), 1))
                        <div class="blog-item style-2 wow fadeInUp" data-wow-delay="{{ $delay }}s">
                          <div class="blog-thumb">
                            <a href="{{ route('blog.show', $post->slug) }}">
                              <img src="{{ $post->featured_image ? asset($post->featured_image) : asset('assets/images/blog/blog-1.webp') }}" alt="{{ $post->title }}">
                            </a>
                          </div>
                          <div class="blog-content">
                            <div class="blog-meta">
                              <div class="blog-date-wrapper">
                                <span class="blog-author">By <span>{{ data_get($post->meta, 'author', 'Admin') }}</span></span>
                                <span class="blog-date">{{ optional($post->published_at)->format('F d, Y') ?? $post->created_at->format('F d, Y') }}</span>
                              </div>
                            </div>
                            <div class="title-area">
                              <h3 class="title"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                              <p>{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?? $post->content), 120) }}</p>
                              <a class="text-btn" href="{{ route('blog.show', $post->slug) }}">
                                <span class="btn-text"><span>Read Story</span></span>
                                <span class="btn-icon"><i class="tji-arrow-right-long"></i></span>
                              </a>
                            </div>

                          </div>
                        </div>
                      @empty
                        <div class="empty-state text-center wow fadeInUp" data-wow-delay=".3s">
                          <h3 class="title">Fresh stories are coming soon</h3>
                          <p>We’re crafting new insights and case studies. Check back shortly or visit our Insights hub for more updates.</p>
                        </div>
                      @endforelse
                    </div>
                  </div>
                </div>

              </div>
            </section>
            <!-- end: Blog Section -->
    </main>

@endsection
