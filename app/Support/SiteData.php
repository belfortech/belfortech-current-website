<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class SiteData
{
    /**
     * Resolve site-wide shared view data.
     *
     * @param  array  $overrides  Variables already present in the calling view.
     */
    public static function resolve(array $overrides = []): array
    {
        $siteConfig = config('site', []);

        $branding = Arr::get($overrides, 'branding', []);
        $branding = array_merge(self::brandingDefaults($siteConfig), $branding);

        $headerContact = Arr::get($overrides, 'headerContact', []);
        $headerContact = array_merge(self::contactDefaults($siteConfig), $headerContact);
        $headerContact['phone_url'] = $headerContact['phone_url'] ?? self::formatPhone($headerContact['phone'] ?? null);
        $headerContact['email_url'] = $headerContact['email_url'] ?? self::formatEmail($headerContact['email'] ?? null);

        $socialLinks = self::normaliseLinks(
            Arr::get($overrides, 'socialLinks', Arr::get($siteConfig, 'social_links', []))
        );

        $homeDemos = self::normaliseDemoLinks(Arr::get($overrides, 'homeDemos', Arr::get($siteConfig, 'home_demos', [])));

        $pageCategories = Arr::get($overrides, 'pageCategories');
        if (! $pageCategories) {
            $pageCategories = self::resolvePageCategories(Arr::get($siteConfig, 'page_categories', []));
        }

        $serviceCatalog = collect(config('services.items', []));
        $serviceListingUrl = Arr::get($overrides, 'serviceListingUrl', route('home') . '#services');
        $serviceDetailUrl = Arr::get($overrides, 'serviceDetailUrl', $serviceCatalog->isNotEmpty()
            ? route('services.show', $serviceCatalog->first()['slug'])
            : $serviceListingUrl
        );

        $pageCategories = self::injectServiceUrls($pageCategories, $serviceListingUrl, $serviceDetailUrl);

        $servicesMegaMenu = Arr::get($overrides, 'servicesMegaMenu');
        if (! $servicesMegaMenu) {
            $servicesMegaMenu = $serviceCatalog
                ->map(static fn ($service) => [
                    'icon' => $service['icon'] ?? 'tji-service-1',
                    'label' => $service['short_label'] ?? $service['name'],
                    'url' => route('services.show', $service['slug']),
                    'description' => $service['summary'] ?? null,
                ])
                ->toArray();
        }

        $pageFeature = Arr::get($overrides, 'pageFeature');
        if (! $pageFeature) {
            $pageFeature = self::resolvePageFeature(Arr::get($siteConfig, 'page_feature', []));
        }

        $primaryNav = Arr::get($overrides, 'primaryNav');
        if (! $primaryNav) {
            $primaryNav = self::resolvePrimaryNav(
                Arr::get($siteConfig, 'primary_nav', []),
                $serviceListingUrl
            );
        }

        $headerCta = Arr::get($overrides, 'headerCta');
        if (! $headerCta) {
            $headerCta = self::resolveHeaderCta(Arr::get($siteConfig, 'header_cta', []));
        }

        $footerConfig = Arr::get($siteConfig, 'footer', []);

        $footerCta = Arr::get($overrides, 'footerCta', Arr::get($footerConfig, 'cta', []));
        $footerCta['email_url'] = $footerCta['email_url'] ?? self::formatEmail($footerCta['email'] ?? null);

        $footerServiceLinks = Arr::get($overrides, 'footerServiceLinks', Arr::get($footerConfig, 'service_links', []));
        $footerServiceLinks = self::normaliseLinks($footerServiceLinks);

        $footerResourceLinks = Arr::get($overrides, 'footerResourceLinks', Arr::get($footerConfig, 'resource_links', []));
        $footerResourceLinks = self::normaliseLinks($footerResourceLinks);

        $footerOffice = Arr::get($overrides, 'footerOffice', Arr::get($footerConfig, 'office', []));
        $footerOffice['phone_url'] = $footerOffice['phone_url'] ?? self::formatPhone($footerOffice['phone'] ?? null);
        $footerOffice['email_url'] = $footerOffice['email_url'] ?? self::formatEmail($footerOffice['email'] ?? null);

        $footerAwards = Arr::get($overrides, 'footerAwards', Arr::get($footerConfig, 'awards', []));
        $footerAwards = array_map(static function (array $award): array {
            if (! empty($award['image'])) {
                $award['image'] = self::ensureAsset($award['image']);
            }
            return $award;
        }, $footerAwards);

        $footerSocialLinks = Arr::get($overrides, 'footerSocialLinks', Arr::get($footerConfig, 'social_links', $socialLinks));
        $footerSocialLinks = self::normaliseLinks($footerSocialLinks);

        $footerLegalLinks = Arr::get($overrides, 'footerLegalLinks', Arr::get($footerConfig, 'legal_links', []));
        $footerLegalLinks = array_map(static function (array $link): array {
            if (! isset($link['url'])) {
                $link['url'] = isset($link['route']) ? route($link['route']) : '#';
            }
            return $link;
        }, $footerLegalLinks);

        $newsletterForm = Arr::get($overrides, 'newsletterForm', Arr::get($footerConfig, 'newsletter', []));
        $newsletterForm = array_merge([
            'action' => '#',
            'method' => 'post',
            'placeholder' => 'Enter email',
            'submit_label' => 'Subscribe',
        ], $newsletterForm);

        $copyright = Arr::get($overrides, 'copyright', Arr::get($footerConfig, 'copyright', [
            'text' => '&copy; ' . now()->year,
            'url' => '/',
            'brand' => config('app.name'),
            'suffix' => 'All rights reserved',
        ]));

        return compact(
            'branding',
            'headerContact',
            'socialLinks',
            'homeDemos',
            'pageCategories',
            'pageFeature',
            'servicesMegaMenu',
            'serviceListingUrl',
            'serviceDetailUrl',
            'primaryNav',
            'headerCta',
            'footerCta',
            'footerServiceLinks',
            'footerResourceLinks',
            'footerOffice',
            'footerAwards',
            'footerSocialLinks',
            'footerLegalLinks',
            'newsletterForm',
            'copyright'
        );
    }

    protected static function ensureAsset(?string $path): ?string
    {
        if (! $path) {
            return $path;
        }

        return Str::startsWith($path, ['http://', 'https://', '//'])
            ? $path
            : asset($path);
    }

    protected static function ensureUrl(?string $path, bool $allowHash = false): ?string
    {
        if (! $path) {
            return $path;
        }

        if ($allowHash && Str::startsWith($path, '#')) {
            return $path;
        }

        return Str::startsWith($path, ['http://', 'https://', '//'])
            ? $path
            : url($path);
    }

    protected static function brandingDefaults(array $config): array
    {
        $branding = Arr::get($config, 'branding', []);

        return [
            'home_url' => self::ensureUrl($branding['home_url'] ?? '/'),
            'logo_primary' => self::ensureAsset($branding['logo_primary'] ?? 'assets/images/logos/logo-color.png'),
            'logo_primary_alt' => $branding['logo_primary_alt'] ?? 'Belfor Tech Consultants primary logo',
            'logo_mark' => self::ensureAsset($branding['logo_mark'] ?? 'assets/images/logos/logo-color.png'),
            'logo_mark_alt' => $branding['logo_mark_alt'] ?? 'Belfor Tech Consultants mark',
        ];
    }

    protected static function contactDefaults(array $config): array
    {
        $contact = Arr::get($config, 'contact', []);

        return [
            'phone' => $contact['phone'] ?? '+254768262704',
            'email' => $contact['email'] ?? 'info@belfortech.dev',
            'address' => $contact['address'] ?? 'Ngong Road, Kingston Residence, 3rd Floor, Nairobi, Kenya',
            'hours' => $contact['hours'] ?? 'Mon-Fri 09am-6pm',
        ];
    }

    protected static function normaliseLinks(array $links): array
    {
        return array_map(static function (array $link): array {
            if (! isset($link['url']) && isset($link['route'])) {
                $link['url'] = route($link['route']);
            }

            $link['url'] = $link['url'] ?? '#';

            if (! empty($link['hash'])) {
                $hash = ltrim($link['hash'], '#');
                $link['url'] .= '#' . $hash;
            }

            return $link;
        }, $links);
    }

    protected static function normaliseDemoLinks(array $demos): array
    {
        return array_map(function (array $demo): array {
            $demo['url'] = self::ensureUrl($demo['url'] ?? '/');
            if (! empty($demo['image'])) {
                $demo['image'] = self::ensureAsset($demo['image']);
            }
            return $demo;
        }, $demos);
    }

    protected static function resolvePageCategories(array $categories): array
    {
        return array_map(function (array $category): array {
            $items = array_map(function (array $item): array {
                if (! isset($item['url']) && isset($item['route'])) {
                    $item['url'] = route($item['route']);
                }

                $item['url'] = $item['url'] ?? '#';

                if (! empty($item['hash'])) {
                    $item['url'] .= '#' . ltrim($item['hash'], '#');
                }

            return $item;
            }, $category['items'] ?? []);

            $category['items'] = $items;

            return $category;
        }, $categories);
    }

    protected static function resolvePageFeature(array $feature): array
    {
        return [
            'cta_label' => $feature['cta_label'] ?? 'Learn More',
            'cta_url' => isset($feature['cta_route'])
                ? route($feature['cta_route'])
                : ($feature['cta_url'] ?? route('about')),
            'image' => self::ensureAsset($feature['image'] ?? 'assets/images/service/Hero-1.png'),
            'image_alt' => $feature['image_alt'] ?? 'Team collaborating on digital strategy',
        ];
    }

    protected static function resolvePrimaryNav(array $items, string $serviceListingUrl): array
    {
        return array_map(function (array $item) use ($serviceListingUrl): array {
            if (! isset($item['url']) && isset($item['route'])) {
                $item['url'] = route($item['route']);
            }

            if (($item['type'] ?? null) === 'mega-services' && empty($item['url'])) {
                $item['url'] = $serviceListingUrl;
            }

            $children = $item['items'] ?? [];
            if (! empty($children)) {
                $item['items'] = array_map(static function (array $child): array {
                    if (! isset($child['url']) && isset($child['route'])) {
                        $child['url'] = route($child['route']);
                    }

                    if (! empty($child['hash'])) {
                        $child['url'] = ($child['url'] ?? '#') . '#' . ltrim($child['hash'], '#');
                    }

                    return $child;
                }, $children);
            }

            $url = $item['url'] ?? null;
            $childActive = ! empty($item['items'])
                ? collect($item['items'])
                    ->pluck('url')
                    ->filter()
                    ->contains(static fn ($childUrl) => request()->fullUrlIs($childUrl))
                : false;

            $item['active'] = $item['active'] ?? ($childActive || ($url ? request()->fullUrlIs($url) : false));

            return $item;
        }, $items);
    }

    protected static function resolveHeaderCta(array $cta): array
    {
        return [
            'label' => $cta['label'] ?? "Let's Talk",
            'url' => isset($cta['route'])
                ? route($cta['route'])
                : ($cta['url'] ?? route('contact.show')),
        ];
    }

    protected static function injectServiceUrls(array $pageCategories, string $listing, string $detail): array
    {
        if (! isset($pageCategories[1]['items'])) {
            return $pageCategories;
        }

        if (isset($pageCategories[1]['items'][0]) && ($pageCategories[1]['items'][0]['url'] ?? null) === 'service.html') {
            $pageCategories[1]['items'][0]['url'] = $listing;
        }

        if (isset($pageCategories[1]['items'][1]) && ($pageCategories[1]['items'][1]['url'] ?? null) === 'service-details.html') {
            $pageCategories[1]['items'][1]['url'] = $detail;
        }

        return $pageCategories;
    }

    protected static function formatPhone(?string $phone): ?string
    {
        return $phone ? 'tel:' . preg_replace('/[^0-9+]/', '', $phone) : null;
    }

    protected static function formatEmail(?string $email): ?string
    {
        return $email ? 'mailto:' . $email : null;
    }
}
