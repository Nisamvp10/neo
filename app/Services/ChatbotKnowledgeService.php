<?php
namespace App\Services;

use App\Models\ChatbotFaqModel;
use App\Models\ChatbotDocumentModel;

class ChatbotKnowledgeService
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper(['common_helper', 'product_helper', 'moneyformat_helper', 'settings_helper']);
    }

    /**
     * Extract meaningful search keywords from a natural-language customer message
     */
    public function extractKeywords(string $text): array
    {
        $clean = strtolower(preg_replace('/[^a-z0-9\s]/i', ' ', $text));
        $words = preg_split('/\s+/', trim($clean));
        $stopWords = [
            'i', 'me', 'my', 'we', 'our', 'you', 'your', 'the', 'a', 'an', 'is', 'are', 'was',
            'want', 'need', 'looking', 'for', 'to', 'of', 'in', 'on', 'at', 'with', 'and', 'or',
            'can', 'please', 'show', 'tell', 'me', 'about', 'what', 'which', 'how', 'much', 'do',
            'have', 'any', 'some', 'good', 'best', 'nice', 'neon', 'sign', 'signs', 'light', 'lights',
            'hello', 'hi', 'hey', 'there', 'buy', 'get', 'find', 'price', 'cost', 'available'
        ];

        $keywords = [];
        foreach ($words as $w) {
            if (strlen($w) >= 2 && !in_array($w, $stopWords, true)) {
                $keywords[] = $w;
            }
        }
        return array_values(array_unique($keywords));
    }

    /**
     * Search live products from product_management and categories
     */
    public function searchProducts(string $query, int $limit = 4, string $mode = 'search'): array
    {
        try {
            $keywords = $this->extractKeywords($query);
            $builder  = $this->db->table('product_management as pm')
                ->select('pm.id, pm.product_title, pm.slug, pm.price, pm.compare_price, pm.price_offer_type, pm.product_image, pm.product_type, pm.short_description, pm.description, pm.premium_product, pm.featured_product, pm.latest_product, c.category as category_name')
                ->join('categories as c', 'c.id = pm.category_id', 'left')
                ->where('pm.product_status', 1);

            if ($mode === 'featured') {
                $builder->where('pm.featured_product', 1);
            } elseif ($mode === 'premium') {
                $builder->where('pm.premium_product', 1);
            } elseif ($mode === 'latest') {
                $builder->where('pm.latest_product', 1);
            } elseif (!empty($keywords)) {
                $builder->groupStart();
                foreach ($keywords as $kw) {
                    $builder->orLike('pm.product_title', $kw)
                        ->orLike('pm.short_description', $kw)
                        ->orLike('pm.description', $kw)
                        ->orLike('c.category', $kw);
                }
                $builder->groupEnd();
            }

            $rows = $builder->orderBy('pm.featured_product', 'DESC')
                ->orderBy('pm.id', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();

            // If a specific keyword search had 0 matches, fetch popular/featured products so we can suggest alternatives
            $exactMatch = !empty($rows);
            if (empty($rows) && $mode === 'search') {
                $rows = $this->db->table('product_management as pm')
                    ->select('pm.id, pm.product_title, pm.slug, pm.price, pm.compare_price, pm.price_offer_type, pm.product_image, pm.product_type, pm.short_description, pm.description, pm.premium_product, pm.featured_product, pm.latest_product, c.category as category_name')
                    ->join('categories as c', 'c.id = pm.category_id', 'left')
                    ->where('pm.product_status', 1)
                    ->orderBy('pm.featured_product', 'DESC')
                    ->orderBy('pm.id', 'DESC')
                    ->limit($limit)
                    ->get()
                    ->getResultArray();
            }

            $products = [];
            foreach ($rows as $row) {
                $products[] = $this->formatProduct($row, $exactMatch);
            }
            return $products;
        } catch (\Throwable $e) {
            log_message('error', 'ChatbotKnowledgeService searchProducts: ' . $e->getMessage());
            return [];
        }
    }

    private function formatProduct(array $row, bool $exactMatch = true): array
    {
        $price      = (float) ($row['price'] ?? 0);
        $salesPrice = $price;
        $discountLabel = '';

        try {
            $priceInfo = findProductPrice($row['id']);
            if (is_array($priceInfo)) {
                $price      = (float) ($priceInfo['price'] ?? $price);
                $salesPrice = (float) ($priceInfo['salesPrice'] ?? $price);
                if (!empty($row['compare_price']) && (float) $row['compare_price'] > 0 && $price > $salesPrice) {
                    $discountLabel = ((int) ($row['price_offer_type'] ?? 2) === 1)
                        ? ('-' . money_format_custom($row['compare_price']))
                        : ('-' . round((float) $row['compare_price']) . '%');
                }
            }
        } catch (\Throwable $e) {}

        $shortDesc = trim(strip_tags((string) ($row['short_description'] ?: $row['description'] ?: '')));
        if (strlen($shortDesc) > 120) {
            $shortDesc = substr($shortDesc, 0, 117) . '...';
        }

        return [
            'id'                    => (int) $row['id'],
            'title'                 => (string) $row['product_title'],
            'slug'                  => (string) $row['slug'],
            'url'                   => base_url('product-details/' . $row['slug']),
            'image'                 => validImg($row['product_image'] ?? ''),
            'category'              => (string) ($row['category_name'] ?? 'Neon Sign'),
            'price'                 => $price,
            'sales_price'           => $salesPrice,
            'price_formatted'       => money_format_custom($price),
            'sales_price_formatted' => money_format_custom($salesPrice > 0 ? $salesPrice : $price),
            'has_discount'          => $price > $salesPrice && $salesPrice > 0,
            'discount_label'        => $discountLabel,
            'is_customizable'       => ((int) ($row['product_type'] ?? 1)) === 2,
            'short_description'     => $shortDesc,
            'exact_match'           => $exactMatch,
        ];
    }

    public function getCategories(): array
    {
        try {
            return $this->db->table('categories')
                ->select('id, category, slug')
                ->where('is_active', 1)
                ->orderBy('category', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getActiveCoupons(): array
    {
        try {
            $today = date('Y-m-d');
            return $this->db->table('coupons')
                ->select('coupencode, discount, discount_type, minimumShopping, maximum_discount_amount, validity_from, validity_to, description')
                ->where('is_active', 1)
                ->where('validity_to >=', $today)
                ->orderBy('id', 'DESC')
                ->limit(5)
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function getCustomizationOptions(): array
    {
        $fonts  = [];
        $colors = [];
        $sizes  = [];

        try {
            $fontRows = $this->db->table('product_fonts')
                ->select('DISTINCT(font_name) as font_name')
                ->where('status', 1)
                ->limit(12)
                ->get()
                ->getResultArray();
            $fonts = array_values(array_filter(array_column($fontRows, 'font_name')));
        } catch (\Throwable $e) {}

        try {
            $colorRows = $this->db->table('product_colors')
                ->select('DISTINCT(color_name) as color_name')
                ->where('status', 1)
                ->limit(15)
                ->get()
                ->getResultArray();
            $colors = array_values(array_filter(array_column($colorRows, 'color_name')));
        } catch (\Throwable $e) {}

        try {
            $sizeRows = $this->db->table('product_sizes')
                ->select('size_name, width, height')
                ->groupBy('size_name')
                ->limit(8)
                ->get()
                ->getResultArray();
            foreach ($sizeRows as $s) {
                $label = $s['size_name'];
                if (!empty($s['width']) && !empty($s['height'])) {
                    $label .= " ({$s['width']}x{$s['height']})";
                }
                $sizes[] = $label;
            }
        } catch (\Throwable $e) {}

        return [
            'customize_url' => base_url('collections/customize'),
            'fonts'         => $fonts,
            'colors'        => $colors,
            'sizes'         => $sizes,
        ];
    }

    public function getStorePolicies(): array
    {
        $cleanHtml = static function ($val): string {
            if (!$val) return '';
            $txt = html_entity_decode(strip_tags((string) $val), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $txt = preg_replace('/\s+/', ' ', trim($txt));
            return strlen($txt) > 900 ? substr($txt, 0, 897) . '...' : $txt;
        };

        return [
            'company_name'    => getappdata('company_name') ?: 'Neon Stories',
            'phone'           => getappdata('phone') ?: '',
            'email'           => getappdata('email') ?: '',
            'address'         => trim((getappdata('address') ?: '') . ' ' . (getappdata('city') ?: '') . ' ' . (getappdata('state') ?: '')),
            'shipping_policy' => $cleanHtml(getappdata('shippingInput')),
            'refund_policy'   => $cleanHtml(getappdata('refoundInput')),
            'privacy_policy'  => $cleanHtml(getappdata('privacyInput')),
            'terms'           => $cleanHtml(getappdata('termsInput')),
            'shipping_url'    => base_url('shipping-policy'),
            'refund_url'      => base_url('refund-and-cancellation'),
            'tracking_url'    => base_url('product-tracking'),
            'contact_url'     => base_url('contact'),
            'business_url'    => base_url('for-business'),
        ];
    }

    public function searchFaqs(string $query, int $limit = 4): array
    {
        $faqModel = new ChatbotFaqModel();
        $all      = $faqModel->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
        if (empty($all)) {
            return [];
        }

        $keywords = $this->extractKeywords($query);
        if (empty($keywords)) {
            return array_slice($all, 0, $limit);
        }

        $scored = [];
        foreach ($all as $faq) {
            $haystack = strtolower($faq['question'] . ' ' . $faq['answer'] . ' ' . ($faq['keywords'] ?? '') . ' ' . ($faq['category'] ?? ''));
            $score    = 0;
            foreach ($keywords as $kw) {
                if (strpos($haystack, $kw) !== false) {
                    $score += (strpos(strtolower($faq['question'] . ' ' . ($faq['keywords'] ?? '')), $kw) !== false) ? 3 : 1;
                }
            }
            if ($score > 0) {
                $faq['_score'] = $score;
                $scored[]      = $faq;
            }
        }

        usort($scored, static fn($a, $b) => $b['_score'] <=> $a['_score']);
        return array_slice($scored, 0, $limit);
    }

    public function searchDocuments(string $query, int $limit = 2): array
    {
        $docModel = new ChatbotDocumentModel();
        $docs     = $docModel->where('is_active', 1)->findAll();
        if (empty($docs)) {
            return [];
        }

        $keywords = $this->extractKeywords($query);
        $matches  = [];

        foreach ($docs as $doc) {
            $text = (string) ($doc['extracted_text'] ?? '');
            if ($text === '') continue;

            $lower = strtolower($text);
            $score = 0;
            $firstPos = false;

            foreach ($keywords as $kw) {
                $pos = strpos($lower, $kw);
                if ($pos !== false) {
                    $score++;
                    if ($firstPos === false) {
                        $firstPos = $pos;
                    }
                }
            }

            if ($score > 0 || empty($keywords)) {
                $start   = ($firstPos !== false && $firstPos > 150) ? $firstPos - 150 : 0;
                $excerpt = substr($text, $start, 700);
                $matches[] = [
                    'title'   => $doc['title'],
                    'excerpt' => trim($excerpt),
                    'score'   => $score,
                ];
            }
        }

        usort($matches, static fn($a, $b) => $b['score'] <=> $a['score']);
        return array_slice($matches, 0, $limit);
    }

    /**
     * Build complete grounded context text for LLM prompt
     */
    public function buildContextSummary(string $userMessage, array $matchedProducts): string
    {
        $policies      = $this->getStorePolicies();
        $categories    = $this->getCategories();
        $coupons       = $this->getActiveCoupons();
        $customOpts    = $this->getCustomizationOptions();
        $faqs          = $this->searchFaqs($userMessage, 5);
        $docs          = $this->searchDocuments($userMessage, 2);

        $lines = [];
        $lines[] = "STORE: {$policies['company_name']}";
        if (!empty($policies['phone'])) $lines[] = "Phone/Support: {$policies['phone']}";
        if (!empty($policies['email'])) $lines[] = "Email: {$policies['email']}";
        if (!empty($policies['address'])) $lines[] = "Location: {$policies['address']}";
        $lines[] = "Useful URLs: Customize={$customOpts['customize_url']}, All Products=" . base_url('collections/all') . ", Business Logos={$policies['business_url']}, Track Order={$policies['tracking_url']}, Shipping Policy={$policies['shipping_url']}, Refund Policy={$policies['refund_url']}";

        if (!empty($categories)) {
            $catNames = array_map(static fn($c) => $c['category'] . ' (' . base_url('collections/category/' . $c['slug']) . ')', $categories);
            $lines[] = "CATEGORIES: " . implode(' | ', $catNames);
        }

        if (!empty($matchedProducts)) {
            $lines[] = "MATCHING PRODUCTS FROM DATABASE:";
            foreach ($matchedProducts as $p) {
                $disc = $p['has_discount'] ? " (Sale: {$p['sales_price_formatted']}, Original: {$p['price_formatted']}, {$p['discount_label']})" : " (Price: {$p['sales_price_formatted']})";
                $lines[] = "- {$p['title']} [{$p['category']}]{$disc} | URL: {$p['url']} | {$p['short_description']}";
            }
        }

        if (!empty($coupons)) {
            $cList = [];
            foreach ($coupons as $c) {
                $val = ((int) $c['discount_type'] === 1) ? money_format_custom($c['discount']) : ($c['discount'] . '%');
                $cList[] = "{$c['coupencode']} ({$val} OFF, min order " . money_format_custom($c['minimumShopping']) . ")";
            }
            $lines[] = "ACTIVE COUPONS: " . implode('; ', $cList);
        }

        $lines[] = "CUSTOMIZATION OPTIONS: Fonts=" . (!empty($customOpts['fonts']) ? implode(', ', $customOpts['fonts']) : 'Multiple stylish fonts on customizer')
            . " | Colors=" . (!empty($customOpts['colors']) ? implode(', ', $customOpts['colors']) : 'Multiple LED neon colors on customizer')
            . " | Sizes=" . (!empty($customOpts['sizes']) ? implode(', ', $customOpts['sizes']) : 'Multiple sizes available on customizer');

        if (!empty($policies['shipping_policy'])) {
            $lines[] = "SHIPPING POLICY: {$policies['shipping_policy']}";
        }
        if (!empty($policies['refund_policy'])) {
            $lines[] = "REFUND/RETURN POLICY: {$policies['refund_policy']}";
        }

        if (!empty($faqs)) {
            $lines[] = "RELEVANT FAQs:";
            foreach ($faqs as $f) {
                $lines[] = "Q: {$f['question']} => A: {$f['answer']}";
            }
        }

        if (!empty($docs)) {
            $lines[] = "KNOWLEDGE BASE DOCUMENTS:";
            foreach ($docs as $d) {
                $lines[] = "[{$d['title']}]: {$d['excerpt']}";
            }
        }

        return implode("\n", $lines);
    }
}
