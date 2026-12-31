<?php

namespace App\Services;

use App\Models\Link;

/**
 * Scores how closely a link resembles known fraud patterns. A score is a reason for a
 * person to look, not proof: nothing is blocked here. Hard blocks live in LinkSafety.
 */
final class LinkRisk
{
    public const REVIEW = 30;
    public const HIGH = 60;

    /** Brands commonly impersonated in India and worldwide, with the domains they really use. */
    private const BRANDS = [
        'sbi' => ['sbi.co.in', 'onlinesbi.sbi', 'sbi', 'sbicard.com', 'sbilife.co.in'],
        'hdfc' => ['hdfcbank.com', 'hdfc.com', 'hdfclife.com', 'hdfcbank.bank.in'],
        'icici' => ['icicibank.com', 'icicidirect.com', 'iciciprulife.com', 'icici.bank.in'],
        'axisbank' => ['axisbank.com', 'axis.bank.in'],
        'kotak' => ['kotak.com', 'kotak.bank.in'],
        'pnb' => ['pnbindia.in', 'pnb.bank.in'],
        'paytm' => ['paytm.com', 'paytmbank.com'],
        'phonepe' => ['phonepe.com'],
        'gpay' => ['google.com', 'pay.google'],
        'uidai' => ['uidai.gov.in'],
        'aadhaar' => ['uidai.gov.in'],
        'irctc' => ['irctc.co.in', 'irctctourism.com'],
        'epfo' => ['epfindia.gov.in'],
        'incometax' => ['incometax.gov.in'],
        'indiapost' => ['indiapost.gov.in'],
        'flipkart' => ['flipkart.com', 'fkrt.it'],
        'amazon' => ['amazon.com', 'amazon.in', 'amazonaws.com', 'amzn.in', 'amzn.to', 'amazon.co.uk', 'amazon.de', 'aboutamazon.com'],
        'meesho' => ['meesho.com'],
        'paypal' => ['paypal.com', 'paypal.me'],
        'netflix' => ['netflix.com'],
        'whatsapp' => ['whatsapp.com', 'whatsapp.net', 'wa.me'],
        'instagram' => ['instagram.com', 'cdninstagram.com'],
        'facebook' => ['facebook.com', 'fb.com', 'facebook.net'],
        'telegram' => ['telegram.org', 'telegram.me', 't.me', 'telegra.ph'],
        'google' => ['google.com', 'google.co.in', 'googleapis.com', 'googleusercontent.com', 'withgoogle.com', 'google', 'goo.gl'],
        'microsoft' => ['microsoft.com', 'microsoftonline.com', 'office.com', 'live.com'],
        'apple' => ['apple.com', 'icloud.com'],
        'binance' => ['binance.com'],
        'metamask' => ['metamask.io'],
    ];

    /** Google's own country sites, such as google.co.il. A look-alike like google.co.il.example.com does not match. */
    private const GOOGLE_COUNTRY_SITE = '/(?:^|\.)google\.(?:'
        . 'com\.(?:af|ag|ai|ar|au|bd|bh|bn|bo|br|bz|co|cu|cy|do|ec|eg|et|fj|gh|gi|gt|hk|jm|kh|kw|lb|ly|mm|mt|mx|my|na|ng|ni|np|om|pa|pe|pg|ph|pk|pr|py|qa|sa|sb|sg|sl|sv|tj|tr|tw|ua|uy|vc|vn)'
        . '|co\.(?:ao|bw|ck|cr|id|il|jp|ke|kr|ls|ma|mz|nz|th|tz|ug|uk|uz|ve|vi|za|zm|zw)'
        . '|a[delmstz]|b[aefgijsty]|c[adfghilmnvz]|d[ejkmz]|e[es]|f[imr]|g[aeglmry]|h[nrtu]|i[emqst]|j[eo]|k[giz]|l[aiktuv]|m[degklnuvw]|n[eloru]|p[lnst]|r[osuw]|s[cehikmnort]|t[dglmnot]|v[su]|ws'
        . ')$/';

    /** Endings that only banks or government bodies in India can register. */
    private const RESTRICTED_ENDINGS = ['bank.in', 'gov.in', 'nic.in'];

    /** Free hosts where anyone can publish a page in minutes. Normal on their own; telling with other signs. */
    private const DISPOSABLE_HOSTS = ['web.app', 'firebaseapp.com', 'pages.dev', 'workers.dev', 'vercel.app', 'netlify.app', 'github.io',
        'weebly.com', 'wixsite.com', 'blogspot.com', 'glitch.me', 'repl.co', 'replit.app', 'onrender.com', 'surge.sh', 'r2.dev', '000webhostapp.com',
        'ngrok.io', 'ngrok-free.app', 'trycloudflare.com', 'duckdns.org', 'serveo.net', 'ipfs.io', 'typedream.app', 'square.site', 'webflow.io'];

    /** Pages anyone can publish on a trusted domain, so the domain itself vouches for nothing. */
    private const USER_CONTENT_HOSTS = ['telegra.ph', 'sites.google.com', 'docs.google.com', 'forms.gle', 'drive.google.com', 'storage.googleapis.com',
        'googleusercontent.com', 'amazonaws.com', 'forms.office.com', 'onedrive.live.com'];

    private const ABUSED_TLDS = ['top', 'xyz', 'icu', 'cam', 'click', 'buzz', 'rest', 'tk', 'ml', 'ga', 'cf', 'gq', 'zip', 'mov', 'quest', 'cyou',
        'sbs', 'cfd', 'bond', 'monster', 'work', 'loan', 'win', 'bid', 'vip', 'lol'];

    private const LURES = ['kyc', 'otp', 'verify', 'verification', 'login', 'signin', 'secure', 'account', 'suspend', 'suspended', 'blocked', 'unblock',
        'update', 'refund', 'reward', 'rewards', 'lottery', 'lucky', 'winner', 'prize', 'gift', 'giftcard', 'claim', 'bonus', 'cashback', 'freerecharge',
        'recharge', 'subsidy', 'yojana', 'electricity', 'ebill', 'challan', 'customs', 'parcel', 'wallet', 'seedphrase', 'airdrop', 'giveaway', 'loan',
        'instantloan', 'investment', 'doubling', 'workfromhome', 'parttimejob', 'helpdesk', 'customercare', 'pancard', 'aadhar'];

    private const DOWNLOADS = ['exe', 'msi', 'scr', 'bat', 'cmd', 'ps1', 'vbs', 'jar', 'iso', 'dmg', 'apk', 'xapk', 'apks', 'hta', 'lnk'];

    /** @return array{score: int, severity: ?string, reasons: list<string>, host: string} */
    public function analyze(string $url, ?string $alias = null): array
    {
        $parts = parse_url($url) ?: [];
        $host = rtrim(strtolower($parts['host'] ?? ''), '.');
        $path = strtolower(rawurldecode($parts['path'] ?? ''));
        $query = strtolower(rawurldecode($parts['query'] ?? ''));
        $findings = [];
        $add = function (int $points, string $reason) use (&$findings) {
            $findings[$reason] = $points;
        };

        $domain = $this->registrableDomain($host);
        $hostWords = preg_split('/[.\-_]/', $host) ?: [];
        $isForeignGoogle = preg_match(self::GOOGLE_COUNTRY_SITE, $host) === 1;
        $isBrandSite = $isForeignGoogle || $this->endsWithAny($host, array_merge(self::RESTRICTED_ENDINGS, ...array_values(self::BRANDS)));
        $isUserContent = $this->endsWithAny($host, self::USER_CONTENT_HOSTS);

        if (!$isBrandSite || $isUserContent) {
            if (!$isBrandSite && ($brand = $this->impersonatedBrand($host, $hostWords))) {
                $add(55, "Web address imitates “{$brand}” but is not its website");
            }
            if ($alias !== null && ($brand = $this->brandIn(preg_split('/[-_]/', strtolower($alias)) ?: []))) {
                $add(30, "Short link name mentions “{$brand}” but leads somewhere else");
            }
            $lures = array_values(array_unique(array_intersect(self::LURES, [...$hostWords, ...preg_split('/[^a-z0-9]+/', $path) ?: []])));
            if ($lures) {
                $add(count($lures) > 1 ? 30 : 15, 'Contains words common in scams: ' . implode(', ', array_slice($lures, 0, 4)));
            }
            if ($isUserContent || $this->endsWithAny($host, self::DISPOSABLE_HOSTS)) {
                $add(15, "Hosted on a service where anyone can publish ({$domain})");
            }
        }
        if (str_contains($host, 'xn--')) {
            $add(40, 'Web address uses look-alike international characters');
        }
        if (!$isForeignGoogle && in_array(substr((string) strrchr($host, '.'), 1), self::ABUSED_TLDS, true)) {
            $add(15, 'Uses a domain ending that is often abused');
        }
        if (in_array(pathinfo($path, PATHINFO_EXTENSION), self::DOWNLOADS, true)) {
            $add(45, 'Downloads a program instead of opening a page');
        }
        if (substr_count($domain, '-') >= 2 || preg_match('/\d{4,}/', $domain)) {
            $add(10, 'Unusual domain name');
        }
        if (isset($parts['port']) && !in_array($parts['port'], [80, 443], true)) {
            $add(20, "Uses a non-standard port ({$parts['port']})");
        }
        if (preg_match('~(?:^|[=&])https?://~', $query) && preg_match('/(?:^|&)(url|redirect|next|goto|target|continue|r|u)=/', $query)) {
            $add(15, 'Forwards to another address hidden inside the link');
        }
        if ($isForeignGoogle && $path === '/url' && preg_match('/(?:^|&)(?:q|url)=/', $query)) {
            // People in India copy google.com addresses from search. Other countries' are mostly used to disguise spam.
            $add(30, 'Uses a Google country site to hide the real address');
        }
        if (($parts['scheme'] ?? '') === 'http') {
            $add(5, 'Connection is not encrypted (HTTP)');
        }

        $score = min(100, array_sum($findings));
        arsort($findings);

        return [
            'score' => $score,
            'severity' => $score >= self::HIGH ? 'high' : ($score >= self::REVIEW ? 'medium' : null),
            'reasons' => array_keys($findings),
            'host' => $host,
        ];
    }

    /** Patterns that only show up across an account's recent activity. @return list<array{int, string}> */
    public function activity(Link $link): array
    {
        $signals = [];
        if (!$link->user_id) {
            return $signals;
        }
        $lastHour = Link::withTrashed()->where('user_id', $link->user_id)->where('created_at', '>=', now()->subHour())->count();
        $owner = $link->user;
        $newAccount = $owner && $owner->created_at && $owner->created_at->gt(now()->subDay());
        // Paying customers are expected to create links in bulk.
        if ($newAccount && $lastHour >= 10 && !$owner->isPro()) {
            $signals[] = [35, "New account created {$lastHour} links in an hour"];
        } elseif ($lastHour >= 60 && !$owner?->isPro()) {
            $signals[] = [30, "Account created {$lastHour} links in an hour"];
        }

        return $signals;
    }

    private function impersonatedBrand(string $host, array $words): ?string
    {
        if ($brand = $this->brandIn($words)) {
            return $brand;
        }
        foreach ($words as $word) {
            // paypa1, amaz0n, faceb00k …
            $plain = strtr($word, ['0' => 'o', '1' => 'l', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't', '8' => 'b', '$' => 's']);
            foreach (array_keys(self::BRANDS) as $brand) {
                if (strlen($brand) < 6 || $word === $brand) {
                    continue;
                }
                if ($plain === $brand || (abs(strlen($word) - strlen($brand)) <= 1 && levenshtein($word, $brand) === 1)
                    || (strlen($word) > strlen($brand) && str_contains($plain, $brand))) {
                    return $brand;
                }
            }
        }

        return null;
    }

    private function brandIn(array $words): ?string
    {
        foreach (array_keys(self::BRANDS) as $brand) {
            if (in_array($brand, $words, true)) {
                return $brand;
            }
        }

        return null;
    }

    private function endsWithAny(string $host, array $domains): bool
    {
        foreach ($domains as $domain) {
            if ($host === $domain || str_ends_with($host, '.' . $domain)) {
                return true;
            }
        }

        return false;
    }

    private function registrableDomain(string $host): string
    {
        $labels = explode('.', $host);
        $take = count($labels) > 2 && strlen($labels[count($labels) - 2]) <= 3 && strlen(end($labels)) === 2 ? 3 : 2;

        return implode('.', array_slice($labels, -$take));
    }
}
