import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';
import StatCard from './components/StatCard';
import FeatureCard from './components/FeatureCard';
import TechStack from './components/TechStack';
import AnimatedSection from './components/AnimatedSection';

// Initialize React components when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
  // Stats Section
  const statsContainer = document.getElementById('stats-container');
  if (statsContainer) {
    const root = createRoot(statsContainer);
    const stats = [
      { number: 150, label: 'Projects Delivered' },
      { number: 98, label: 'Client Satisfaction %' },
      { number: 50, label: 'Expert Engineers' },
      { number: 10, label: 'Countries Served' }
    ];

    root.render(
      <div className="row g-4">
        {stats.map((stat, index) => (
          <div key={index} className="col-lg-3 col-md-6">
            <StatCard
              number={stat.number}
              label={stat.label}
              delay={index * 0.1 + 0.3}
            />
          </div>
        ))}
      </div>
    );
  }

  // Features Section
  const featuresContainer = document.getElementById('features-container');
  if (featuresContainer) {
    const root = createRoot(featuresContainer);
    const features = [
      {
        icon: 'tji-shield',
        title: 'Enterprise Security',
        description: 'Bank-grade encryption, compliance-ready architecture, and proactive threat monitoring to protect your critical data and operations.'
      },
      {
        icon: 'tji-growth',
        title: 'Scalable Architecture',
        description: 'Cloud-native solutions designed to grow with your business, from startup MVPs to enterprise-scale platforms serving millions.'
      },
      {
        icon: 'tji-support',
        title: '24/7 Support',
        description: 'Round-the-clock technical support and maintenance to ensure your systems run smoothly without interruption.'
      },
      {
        icon: 'tji-rocket',
        title: 'Rapid Deployment',
        description: 'Agile methodologies and modern DevOps practices enable us to ship production-ready features in weeks, not months.'
      },
      {
        icon: 'tji-brain',
        title: 'AI-Powered Innovation',
        description: 'Leverage machine learning and AI to automate workflows, gain insights, and create intelligent user experiences.'
      },
      {
        icon: 'tji-worldwide',
        title: 'Global Standards',
        description: 'We follow international best practices and coding standards to deliver world-class solutions that compete globally.'
      }
    ];

    root.render(
      <div className="feature-grid">
        {features.map((feature, index) => (
          <FeatureCard
            key={index}
            icon={feature.icon}
            title={feature.title}
            description={feature.description}
            delay={index * 0.1 + 0.3}
          />
        ))}
      </div>
    );
  }

  // Tech Stack Section
  const techStackContainer = document.getElementById('tech-stack-container');
  if (techStackContainer) {
    const root = createRoot(techStackContainer);
    const technologies = [
      { icon: 'fab fa-laravel', name: 'Laravel' },
      { icon: 'fab fa-react', name: 'React' },
      { icon: 'fab fa-vuejs', name: 'Vue.js' },
      { icon: 'fab fa-node-js', name: 'Node.js' },
      { icon: 'fab fa-python', name: 'Python' },
      { icon: 'fab fa-aws', name: 'AWS' },
      { icon: 'fab fa-docker', name: 'Docker' },
      { icon: 'fab fa-android', name: 'Android' }
    ];

    root.render(
      <TechStack technologies={technologies} />
    );
  }

  // Add parallax scroll effect to hero section
  const heroSection = document.querySelector('.h10-hero');
  if (heroSection) {
    window.addEventListener('scroll', () => {
      const scrolled = window.pageYOffset;
      const banner = document.querySelector('.h10-hero-banner');
      if (banner) {
        banner.style.transform = `translateY(${scrolled * 0.3}px)`;
      }
    });
  }

  // Magnetic button effect
  const buttons = document.querySelectorAll('.tj-primary-btn');
  buttons.forEach(button => {
    button.addEventListener('mousemove', (e) => {
      const rect = button.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;

      button.style.transform = `translate(${x * 0.1}px, ${y * 0.1}px)`;
    });

    button.addEventListener('mouseleave', () => {
      button.style.transform = 'translate(0, 0)';
    });
  });

  // Smooth reveal on scroll
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('active');
      }
    });
  }, observerOptions);

  const revealElements = document.querySelectorAll('.reveal');
  revealElements.forEach(el => observer.observe(el));

  // Add floating animation to award badge
  const circleText = document.querySelector('.circle-text');
  if (circleText) {
    circleText.classList.add('float-animation');
  }

  // Enhanced scroll performance
  let ticking = false;
  window.addEventListener('scroll', () => {
    if (!ticking) {
      window.requestAnimationFrame(() => {
        // Parallax backgrounds
        const scrolled = window.pageYOffset;
        const parallaxElements = document.querySelectorAll('[data-parallax]');

        parallaxElements.forEach(element => {
          const speed = element.dataset.parallax || 0.5;
          element.style.transform = `translateY(${scrolled * speed}px)`;
        });

        ticking = false;
      });
      ticking = true;
    }
  });

  // Add interactive load animation to cards
  const cards = document.querySelectorAll('.stat-card, .feature-card-modern, .service-item, .pricing-box, .blog-item');
  cards.forEach((card, index) => {
    card.classList.add('interactive-load');
    card.style.animationDelay = `${index * 0.05}s`;
  });

  // Client logo grayscale hover effect already handled by CSS

  // Add smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (href !== '#' && document.querySelector(href)) {
        e.preventDefault();
        const target = document.querySelector(href);
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });
});
