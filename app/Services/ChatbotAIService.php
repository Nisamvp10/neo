<?php
namespace App\Services;

class ChatbotAIService
{
    protected ChatbotKnowledgeService $knowledge;
    protected ChatbotOrderService $orderService;

    public function __construct()
    {
        $this->knowledge    = new ChatbotKnowledgeService();
        $this->orderService = new ChatbotOrderService();
    }

    /**
     * Generate a grounded AI / sales assistant response
     */
    public function generateReply(string $userMessage, array $settings, array $history = [], ?int $loggedInUserId = null): array
    {
        $lower = strtolower(trim($userMessage));

        // 1. Check for direct Page Navigation / Redirect requests (e.g., "redirect to home", "go to cart")
        $navResult = $this->detectNavigationIntent($lower);
        if ($navResult !== null) {
            return $navResult;
        }

        // 2. Check for Order Tracking intent or Order Number pattern (e.g. ORD-20260403-000012)
        if ($this->isOrderIntent($lower, $history)) {
            return $this->handleOrderFlow($userMessage, $history, $loggedInUserId);
        }

        // 2. Check for direct WhatsApp / Talk to Support intent
        if ($this->isSupportIntent($lower)) {
            $policies = $this->knowledge->getStorePolicies();
            $phone    = $policies['phone'] ? " or call us at **{$policies['phone']}**" : '';
            return [
                'reply'         => "I'd be happy to connect you with our Neon Stories team! Click the WhatsApp button below for instant human assistance & free design mockups{$phone}.",
                'products'      => [],
                'quick_replies' => ['Explore Products', 'Customize My Neon Sign', 'Shipping & Delivery'],
                'intent'        => 'support_handoff',
                'show_whatsapp' => true,
                'is_unanswered' => 0,
            ];
        }

        // 3. Determine product search mode & retrieve real-time products
        $mode = 'search';
        if (strpos($lower, 'best seller') !== false || strpos($lower, 'bestseller') !== false || strpos($lower, 'popular') !== false || strpos($lower, 'trending') !== false) {
            $mode = 'featured';
        } elseif (strpos($lower, 'explore product') !== false || strpos($lower, 'all product') !== false || strpos($lower, 'show product') !== false) {
            $mode = 'latest';
        } elseif (strpos($lower, 'premium') !== false) {
            $mode = 'premium';
        }

        $products = $this->knowledge->searchProducts($userMessage, 4, $mode);

        // 4. Try external AI LLM if API key is configured
        $apiKey   = trim((string) ($settings['api_key'] ?: env('chatbot.apiKey', '')));
        $provider = strtolower(trim((string) ($settings['ai_provider'] ?: env('chatbot.provider', 'gemini'))));
        $model    = trim((string) ($settings['ai_model'] ?: env('chatbot.model', 'gemini-2.5-flash')));

        $shouldAttachProducts = $this->isProductOrBrowseIntent($lower, $mode) || (!empty($products) && $products[0]['exact_match']);

        if ($apiKey !== '' && $provider !== 'smart_fallback') {
            $contextText = $this->knowledge->buildContextSummary($userMessage, $products);
            $aiText      = $this->callExternalLLM($provider, $model, $apiKey, $settings, $contextText, $history, $userMessage);

            if ($aiText !== null && $aiText !== '') {
                $intent = $this->classifyIntent($lower, $mode);
                return [
                    'reply'         => $aiText,
                    'products'      => $shouldAttachProducts ? $products : [],
                    'quick_replies' => $this->suggestQuickReplies($intent),
                    'intent'        => $intent,
                    'show_whatsapp' => $intent === 'custom_neon' || $intent === 'business_logo',
                    'is_unanswered' => 0,
                ];
            }
        }

        // 5. Intelligent Built-In Sales Engine (Database-grounded fallback when no external key is set)
        return $this->buildSmartFallbackReply($userMessage, $lower, $mode, $products);
    }

    private function detectNavigationIntent(string $lower): ?array
    {
        $hasNavVerb = (bool) preg_match('/\b(redirect|take me|go to|go back|back to|navigate|open|send me to|move to|visit)\b/i', $lower);
        $isExplicitPagePhrase = (bool) preg_match('/^(home|homepage|home page|cart|checkout|login|register|my account|contact us|about us)$/i', trim($lower));

        if (!$hasNavVerb && !$isExplicitPagePhrase) {
            return null;
        }

        // Avoid hijacking "open custom neon studio" or "how to track" questions; only redirect when destination is clear
        $routes = [
            ['keywords' => ['home page', 'homepage', 'home', 'main page', 'start page'], 'label' => 'Home Page', 'url' => base_url()],
            ['keywords' => ['customiz', 'customiser', 'customizer'], 'label' => 'Customise Your Neon Light', 'url' => base_url('collections/customize')],
            ['keywords' => ['best seller', 'bestseller'], 'label' => 'Best Sellers', 'url' => base_url('collections/all')],
            ['keywords' => ['business logo', 'for business', 'business page'], 'label' => 'Business Logo', 'url' => base_url('for-business')],
            ['keywords' => ['all products', 'products page', 'shop page', 'products', 'shop'], 'label' => 'Products', 'url' => base_url('collections/all')],
            ['keywords' => ['checkout', 'check out'], 'label' => 'Checkout', 'url' => base_url('checkout')],
            ['keywords' => ['cart', 'bag', 'basket'], 'label' => 'Shopping Cart', 'url' => base_url('cart')],
            ['keywords' => ['track order', 'tracking', 'product tracking'], 'label' => 'Order Tracking', 'url' => base_url('product-tracking')],
            ['keywords' => ['my account', 'account', 'profile'], 'label' => 'My Account', 'url' => base_url('my-account')],
            ['keywords' => ['login', 'sign in', 'log in'], 'label' => 'Login Page', 'url' => base_url('login')],
            ['keywords' => ['register', 'sign up', 'create account'], 'label' => 'Register Page', 'url' => base_url('register')],
            ['keywords' => ['contact us', 'contact page', 'contact'], 'label' => 'Contact Us', 'url' => base_url('contact')],
            ['keywords' => ['about us', 'about page', 'about'], 'label' => 'About Us', 'url' => base_url('about-us')],
            ['keywords' => ['shipping policy', 'delivery policy'], 'label' => 'Shipping Policy', 'url' => base_url('shipping-policy')],
            ['keywords' => ['refund policy', 'return policy', 'cancellation'], 'label' => 'Refund & Cancellation Policy', 'url' => base_url('refund-and-cancellation')],
            ['keywords' => ['privacy policy'], 'label' => 'Privacy Policy', 'url' => base_url('privacy-policy')],
            ['keywords' => ['terms', 'terms and conditions'], 'label' => 'Terms & Conditions', 'url' => base_url('terms-conditions')],
            ['keywords' => ['offers'], 'label' => 'Offers', 'url' => base_url('offers')],
        ];

        foreach ($routes as $route) {
            foreach ($route['keywords'] as $kw) {
                if (preg_match('/\b' . preg_quote($kw, '/') . '/i', $lower)) {
                    return [
                        'reply'         => "Taking you to **{$route['label']}** now! ✨",
                        'products'      => [],
                        'quick_replies' => ['Explore Products', 'Customize My Neon Sign', 'Best Sellers'],
                        'action_link'   => ['label' => "Open {$route['label']}", 'url' => $route['url']],
                        'redirect_url'  => $route['url'],
                        'intent'        => 'page_navigation',
                        'show_whatsapp' => false,
                        'is_unanswered' => 0,
                    ];
                }
            }
        }

        return null;
    }

    private function isOrderIntent(string $lower, array $history): bool
    {
        if (preg_match('/\bord-[0-9]{4,}-[0-9]+\b/i', $lower)) {
            return true;
        }
        $orderWords = ['track my order', 'track order', 'order status', 'where is my order', 'my order', 'awb', 'shipment status'];
        foreach ($orderWords as $w) {
            if (strpos($lower, $w) !== false) {
                return true;
            }
        }

        // Check if previous bot message asked for order verification
        $lastBotMsg = '';
        for ($i = count($history) - 1; $i >= 0; $i--) {
            if (($history[$i]['sender'] ?? '') === 'bot') {
                $lastBotMsg = strtolower((string) $history[$i]['message']);
                break;
            }
        }
        if ($lastBotMsg !== '' && (strpos($lastBotMsg, 'order number') !== false || strpos($lastBotMsg, 'linked to order') !== false)) {
            if (filter_var(trim($lower), FILTER_VALIDATE_EMAIL) || preg_match('/\d{8,}/', $lower)) {
                return true;
            }
        }

        return false;
    }

    private function handleOrderFlow(string $userMessage, array $history, ?int $loggedInUserId): array
    {
        $orderNumber = '';
        if (preg_match('/\b(ORD-[A-Za-z0-9-]+)\b/i', $userMessage, $m)) {
            $orderNumber = $m[1];
        } else {
            // Look back in history for order number
            for ($i = count($history) - 1; $i >= 0; $i--) {
                if (preg_match('/\b(ORD-[A-Za-z0-9-]+)\b/i', (string) ($history[$i]['message'] ?? ''), $m)) {
                    $orderNumber = $m[1];
                    break;
                }
            }
        }

        $verification = '';
        if (preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $userMessage, $em)) {
            $verification = $em[0];
        } elseif (preg_match('/\+?\d[\d\s-]{7,14}\d/', $userMessage, $ph)) {
            $verification = $ph[0];
        }

        $lookup = $this->orderService->lookupOrder($orderNumber, $verification, $loggedInUserId);

        return [
            'reply'         => $lookup['message'],
            'products'      => [],
            'quick_replies' => ['Explore Products', 'Shipping & Delivery', 'Talk to Support'],
            'intent'        => 'order_tracking',
            'action_link'   => ['label' => 'Open Order Tracking Page', 'url' => base_url('product-tracking')],
            'show_whatsapp' => $lookup['status'] !== 'verified',
            'is_unanswered' => 0,
        ];
    }

    private function isSupportIntent(string $lower): bool
    {
        $words = ['talk to support', 'whatsapp', 'human', 'customer care', 'customer support', 'agent', 'contact support', 'call you', 'phone number'];
        foreach ($words as $w) {
            if (strpos($lower, $w) !== false) {
                return true;
            }
        }
        return false;
    }

    private function isProductOrBrowseIntent(string $lower, string $mode): bool
    {
        if ($mode !== 'search') return true;
        $words = ['product', 'explore', 'buy', 'shop', 'recommend', 'suggest', 'bedroom', 'room', 'wall', 'gift', 'cafe', 'bar', 'gaming', 'wedding', 'birthday', 'sign', 'light', 'price', 'cheap', 'under'];
        foreach ($words as $w) {
            if (strpos($lower, $w) !== false) {
                return true;
            }
        }
        return false;
    }

    private function classifyIntent(string $lower, string $mode): string
    {
        if ($mode === 'featured') return 'best_sellers';
        if (strpos($lower, 'business') !== false || strpos($lower, 'logo') !== false) return 'business_logo';
        if (strpos($lower, 'custom') !== false || strpos($lower, 'personal') !== false || strpos($lower, 'font') !== false) return 'custom_neon';
        if (strpos($lower, 'ship') !== false || strpos($lower, 'deliver') !== false) return 'shipping_policy';
        if (strpos($lower, 'refund') !== false || strpos($lower, 'return') !== false || strpos($lower, 'cancel') !== false) return 'refund_policy';
        if (strpos($lower, 'warranty') !== false) return 'warranty';
        if (strpos($lower, 'coupon') !== false || strpos($lower, 'offer') !== false || strpos($lower, 'discount') !== false) return 'offers';
        return 'product_inquiry';
    }

    private function suggestQuickReplies(string $intent): array
    {
        switch ($intent) {
            case 'custom_neon':
            case 'business_logo':
                return ['Explore Products', 'Shipping & Delivery', 'Talk to Support'];
            case 'shipping_policy':
            case 'refund_policy':
                return ['Track My Order', 'Customize My Neon Sign', 'Best Sellers'];
            default:
                return ['Customize My Neon Sign', 'Best Sellers', 'Track My Order', 'Talk to Support'];
        }
    }

    private function callExternalLLM(
        string $provider,
        string $model,
        string $apiKey,
        array $settings,
        string $contextText,
        array $history,
        string $userMessage
    ): ?string {
        $systemPrompt = trim((string) ($settings['system_instructions'] ?? ''));
        $fullSystem   = $systemPrompt . "\n\n--- LIVE NEON STORIES STORE DATA ---\n" . $contextText
            . "\n\nRULES: Answer strictly using the store data above. If a detail isn't in the store data, do not invent it—invite the customer to check the product page or connect on WhatsApp.";

        $temp = (float) ($settings['temperature'] ?? 0.4);

        try {
            if ($provider === 'openai') {
                $messages = [['role' => 'system', 'content' => $fullSystem]];
                foreach (array_slice($history, -8) as $h) {
                    $messages[] = [
                        'role'    => ($h['sender'] === 'user') ? 'user' : 'assistant',
                        'content' => (string) $h['message'],
                    ];
                }
                $messages[] = ['role' => 'user', 'content' => $userMessage];

                $ch = curl_init('https://api.openai.com/v1/chat/completions');
                curl_setopt_array($ch, [
                    CURLOPT_POST           => true,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT        => 20,
                    CURLOPT_HTTPHEADER     => [
                        'Content-Type: application/json',
                        'Authorization: Bearer ' . $apiKey,
                    ],
                    CURLOPT_POSTFIELDS => json_encode([
                        'model'       => $model ?: 'gpt-4o-mini',
                        'messages'    => $messages,
                        'temperature' => $temp,
                        'max_tokens'  => 350,
                    ]),
                ]);
                $raw  = curl_exec($ch);
                $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($raw && $code === 200) {
                    $json = json_decode($raw, true);
                    return trim((string) ($json['choices'][0]['message']['content'] ?? ''));
                }
                return null;
            }

            // Default: Google Gemini API
            $contents = [];
            foreach (array_slice($history, -8) as $h) {
                $contents[] = [
                    'role'  => ($h['sender'] === 'user') ? 'user' : 'model',
                    'parts' => [['text' => (string) $h['message']]],
                ];
            }
            $contents[] = [
                'role'  => 'user',
                'parts' => [['text' => $userMessage]],
            ];

            $geminiModel = $model ?: 'gemini-2.5-flash';
            $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . urlencode($geminiModel) . ':generateContent?key=' . urlencode($apiKey);

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 20,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_POSTFIELDS     => json_encode([
                    'system_instruction' => [
                        'parts' => [['text' => $fullSystem]],
                    ],
                    'contents'         => $contents,
                    'generationConfig' => [
                        'temperature'     => $temp,
                        'maxOutputTokens' => 350,
                    ],
                ]),
            ]);
            $raw  = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($raw && $code === 200) {
                $json = json_decode($raw, true);
                return trim((string) ($json['candidates'][0]['content']['parts'][0]['text'] ?? ''));
            }
        } catch (\Throwable $e) {
            log_message('error', 'ChatbotAIService LLM call failed: ' . $e->getMessage());
        }

        return null;
    }

    private function buildSmartFallbackReply(string $userMessage, string $lower, string $mode, array $products): array
    {
        $policies   = $this->knowledge->getStorePolicies();
        $customOpts = $this->knowledge->getCustomizationOptions();
        $coupons    = $this->knowledge->getActiveCoupons();
        $faqs       = $this->knowledge->searchFaqs($userMessage, 2);
        $docs       = $this->knowledge->searchDocuments($userMessage, 1);

        // Greeting
        if (preg_match('/^(hi|hello|hey|good morning|good evening|namaste)\b/i', $lower)) {
            return [
                'reply'         => "Hey there! ✨ Welcome to Neon Stories! Tell me what space you're lighting up (bedroom, gaming setup, café, wedding, or business logo) and I'll find the perfect neon sign for you.",
                'products'      => [],
                'quick_replies' => ['Explore Products', 'Customize My Neon Sign', 'Best Sellers', 'Track My Order'],
                'intent'        => 'greeting',
                'show_whatsapp' => false,
                'is_unanswered' => 0,
            ];
        }

        // Custom Neon Sign Assistant
        if (strpos($lower, 'custom') !== false || strpos($lower, 'personal') !== false || strpos($lower, 'make my own') !== false || strpos($lower, 'design my') !== false) {
            $fontHint  = !empty($customOpts['fonts']) ? implode(', ', array_slice($customOpts['fonts'], 0, 5)) : 'modern script & bold block fonts';
            $colorHint = !empty($customOpts['colors']) ? implode(', ', array_slice($customOpts['colors'], 0, 6)) : 'Cyan, Warm White, Pink, Purple, Ice Blue & more';
            $reply = "I'd love to help you design a custom LED neon sign! ✨ To get started, tell me or pick directly in our live Customizer:\n"
                   . "1. **Text or Name:** What words or quote would you like?\n"
                   . "2. **Font Style:** e.g. {$fontHint}\n"
                   . "3. **Neon Color:** e.g. {$colorHint}\n"
                   . "4. **Size & Location:** Where will you install it (indoor wall, bedroom, shop, or event)?";

            return [
                'reply'         => $reply,
                'products'      => [],
                'quick_replies' => ['Best Sellers', 'Shipping & Delivery', 'Talk to Support'],
                'action_link'   => ['label' => 'Open Custom Neon Studio', 'url' => $customOpts['customize_url']],
                'intent'        => 'custom_neon',
                'show_whatsapp' => true,
                'is_unanswered' => 0,
            ];
        }

        // Business Logo
        if (strpos($lower, 'business') !== false || strpos($lower, 'logo') !== false || strpos($lower, 'office') !== false || strpos($lower, 'shop') !== false || strpos($lower, 'cafe') !== false) {
            return [
                'reply'         => "We specialize in custom **Business Logo & Brand Neon Signs** for cafés, salons, offices, and studios! You can share your logo for a free mockup or explore our Business Logo page.",
                'products'      => !empty($products) && $products[0]['exact_match'] ? $products : [],
                'quick_replies' => ['Customize My Neon Sign', 'Talk to Support', 'Best Sellers'],
                'action_link'   => ['label' => 'Explore Business Logos', 'url' => $policies['business_url']],
                'intent'        => 'business_logo',
                'show_whatsapp' => true,
                'is_unanswered' => 0,
            ];
        }

        // Shipping & Delivery
        if (strpos($lower, 'ship') !== false || strpos($lower, 'deliver') !== false || strpos($lower, 'how long') !== false) {
            $summary = $policies['shipping_policy']
                ? $policies['shipping_policy']
                : 'We offer fast, tracked Pan-India shipping with protective packaging so your neon sign arrives safely.';
            return [
                'reply'         => "**Shipping & Delivery:** {$summary}",
                'products'      => [],
                'quick_replies' => ['Track My Order', 'Explore Products', 'Talk to Support'],
                'action_link'   => ['label' => 'Read Shipping Policy', 'url' => $policies['shipping_url']],
                'intent'        => 'shipping_policy',
                'show_whatsapp' => false,
                'is_unanswered' => 0,
            ];
        }

        // Refunds / Returns / Cancellations
        if (strpos($lower, 'refund') !== false || strpos($lower, 'return') !== false || strpos($lower, 'cancel') !== false || strpos($lower, 'exchange') !== false) {
            $summary = $policies['refund_policy']
                ? $policies['refund_policy']
                : 'Please review our Refund & Cancellation policy page for full eligibility details, or reach our support team with your order number.';
            return [
                'reply'         => "**Returns & Refunds:** {$summary}",
                'products'      => [],
                'quick_replies' => ['Track My Order', 'Talk to Support'],
                'action_link'   => ['label' => 'View Refund Policy', 'url' => $policies['refund_url']],
                'intent'        => 'refund_policy',
                'show_whatsapp' => true,
                'is_unanswered' => 0,
            ];
        }

        // Offers & Coupons
        if (strpos($lower, 'offer') !== false || strpos($lower, 'coupon') !== false || strpos($lower, 'discount') !== false || strpos($lower, 'promo') !== false) {
            if (!empty($coupons)) {
                $parts = [];
                foreach ($coupons as $c) {
                    $val     = ((int) $c['discount_type'] === 1) ? money_format_custom($c['discount']) : ($c['discount'] . '%');
                    $parts[] = "• Code **`{$c['coupencode']}`** — {$val} OFF (min order " . money_format_custom($c['minimumShopping']) . ")";
                }
                $reply = "Here are our active offers right now:\n" . implode("\n", $parts);
            } else {
                $reply = "Check out our featured discounted neon signs below, or customize your own sign to unlock seasonal savings!";
            }
            return [
                'reply'         => $reply,
                'products'      => $products,
                'quick_replies' => ['Explore Products', 'Customize My Neon Sign', 'Best Sellers'],
                'intent'        => 'offers',
                'show_whatsapp' => false,
                'is_unanswered' => 0,
            ];
        }

        // Best Sellers / Explore Products / Exact Product Match
        if ($mode === 'featured' || $mode === 'latest' || $mode === 'premium' || (!empty($products) && $products[0]['exact_match'])) {
            $intro = $mode === 'featured'
                ? "Here are our popular **Best Selling** neon signs loved by customers:"
                : ($mode === 'latest'
                    ? "Here are some of our **Latest Neon Signs** from the catalog:"
                    : "Great choice! Here are neon signs matching what you're looking for:");

            return [
                'reply'         => $intro . " Click any product to view sizes, colors & live pricing—or customize your own!",
                'products'      => $products,
                'quick_replies' => ['Customize My Neon Sign', 'Active Offers', 'Shipping & Delivery'],
                'intent'        => $mode === 'featured' ? 'best_sellers' : 'product_recommendation',
                'show_whatsapp' => false,
                'is_unanswered' => 0,
            ];
        }

        // Matching FAQ or Knowledge Base Document
        if (!empty($faqs)) {
            $topFaq = $faqs[0];
            return [
                'reply'         => $topFaq['answer'],
                'products'      => [],
                'quick_replies' => ['Explore Products', 'Customize My Neon Sign', 'Talk to Support'],
                'intent'        => 'faq_match',
                'show_whatsapp' => false,
                'is_unanswered' => 0,
            ];
        }

        if (!empty($docs)) {
            $topDoc = $docs[0];
            return [
                'reply'         => "Based on **{$topDoc['title']}**: " . $topDoc['excerpt'],
                'products'      => [],
                'quick_replies' => ['Explore Products', 'Customize My Neon Sign', 'Talk to Support'],
                'intent'        => 'kb_document_match',
                'show_whatsapp' => false,
                'is_unanswered' => 0,
            ];
        }

        // General browsing / fallback (flag as unanswered so Admin can review & add an FAQ)
        return [
            'reply'         => "Thanks for asking! While I don't have an exact answer to that specific question yet, here are some popular neon signs from our collection—or you can customize your own or chat with our team on WhatsApp.",
            'products'      => $products,
            'quick_replies' => ['Customize My Neon Sign', 'Best Sellers', 'Track My Order', 'Talk to Support'],
            'intent'        => 'unanswered_fallback',
            'show_whatsapp' => true,
            'is_unanswered' => 1,
        ];
    }
}
