<?php
// search.php - Site-wide Search Results Page
include './includes/header.php';

// Get search query
$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$query = htmlspecialchars($query, ENT_QUOTES, 'UTF-8');

// Search configuration
$minLength = 2;
$results = [];
$searchPerformed = !empty($query) && strlen($query) >= $minLength;

if ($searchPerformed) {
    // Define searchable pages with their content metadata
    $pages = [
        [
            'title' => 'Home',
            'url' => 'index.php',
            'description' => 'Candlelight Foundation - Empowering children with special needs through specialized therapies, education, and family support.',
            'keywords' => ['home', 'candlelight', 'foundation', 'special needs', 'children', 'autism', 'adhd', 'dyslexia', 'therapy', 'support'],
            'content' => 'We provide specialized therapies, education, and comprehensive support to help children with Autism, ADHD, and Dyslexia shine brightly.',
            'category' => 'Main'
        ],
        [
            'title' => 'About Us',
            'url' => 'about-us.php',
            'description' => 'Learn about Candlelight Foundation, our mission, vision, and the team behind our special needs support programs.',
            'keywords' => ['about', 'who we are', 'mission', 'vision', 'team', 'nonprofit', '501c3', 'cognitive specialist', 'special education'],
            'content' => 'A dedicated nonprofit committed to making a meaningful difference in the lives of children with special needs and their families.',
            'category' => 'About'
        ],
        [
            'title' => 'What is Autism?',
            'url' => 'autism.php',
            'description' => 'Understanding Autism Spectrum Disorder, symptoms, early signs, and how we support children with autism.',
            'keywords' => ['autism', 'asd', 'autism spectrum', 'spectrum disorder', 'social skills', 'communication', 'behavior', 'sensory'],
            'content' => 'Specialized programs using evidence-based ABA therapy to improve communication, social skills, and daily living activities.',
            'category' => 'Conditions'
        ],
        [
            'title' => 'What is ADHD?',
            'url' => 'adhd.php',
            'description' => 'Understanding Attention Deficit Hyperactivity Disorder and our specialized support programs.',
            'keywords' => ['adhd', 'attention', 'hyperactivity', 'focus', 'impulse', 'behavioral intervention', 'executive function'],
            'content' => 'Behavioral interventions and strategies to help children focus, manage impulses, and develop organizational skills.',
            'category' => 'Conditions'
        ],
        [
            'title' => 'What is Dyslexia?',
            'url' => 'dyslexia.php',
            'description' => 'Understanding dyslexia and our specialized reading programs for children with learning differences.',
            'keywords' => ['dyslexia', 'reading', 'learning difference', 'phonics', 'multisensory', 'reading comprehension', 'literacy'],
            'content' => 'Specialized reading programs and multisensory learning approaches to help children overcome reading challenges.',
            'category' => 'Conditions'
        ],
        [
            'title' => 'What We Offer',
            'url' => 'what-we-offer.php',
            'description' => 'Discover our comprehensive services including therapy, education, and family support programs.',
            'keywords' => ['services', 'what we do', 'therapy', 'education', 'family support', 'programs', 'help'],
            'content' => 'Comprehensive support services including specialized therapy, education programs, and family resources.',
            'category' => 'Services'
        ],
        [
            'title' => 'Therapy Services',
            'url' => 'therapy-services.php',
            'description' => 'Professional therapy services including ABA, speech therapy, occupational therapy, and counseling.',
            'keywords' => ['therapy', 'aba', 'applied behavior analysis', 'speech therapy', 'occupational therapy', 'counseling', 'intervention'],
            'content' => 'Evidence-based therapeutic interventions delivered by board-certified professionals.',
            'category' => 'Services'
        ],
        [
            'title' => 'Contact Us',
            'url' => 'contact.php',
            'description' => 'Get in touch with Candlelight Foundation. We are here to help you and your family.',
            'keywords' => ['contact', 'reach us', 'phone', 'email', 'address', 'location', 'lagos', 'nigeria', 'usa'],
            'content' => 'Contact our team for support, inquiries, or to learn more about our programs. Available via phone, email, or WhatsApp.',
            'category' => 'Support'
        ],
        [
            'title' => 'Volunteer',
            'url' => 'volunteer.php',
            'description' => 'Join our team of dedicated volunteers making a difference in the lives of children with special needs.',
            'keywords' => ['volunteer', 'help', 'join us', 'community service', 'give back', 'support'],
            'content' => 'Volunteer opportunities to support children with special needs and their families.',
            'category' => 'Get Involved'
        ],
        [
            'title' => 'Donate',
            'url' => 'donate.php',
            'description' => 'Support our mission with a donation. Every contribution helps us empower more children.',
            'keywords' => ['donate', 'give', 'contribution', 'support', 'fundraising', 'charity', '501c3'],
            'content' => 'Your donation helps provide therapy, education, and support to children with special needs.',
            'category' => 'Get Involved'
        ],
        [
            'title' => 'Blog',
            'url' => 'blog.php',
            'description' => 'Latest news, insights, and stories from the special needs community.',
            'keywords' => ['blog', 'news', 'articles', 'stories', 'insights', 'special needs community', 'resources'],
            'content' => 'Educational articles, success stories, and updates from Candlelight Foundation.',
            'category' => 'Resources'
        ],
        [
            'title' => 'FAQs',
            'url' => 'faqs.php',
            'description' => 'Frequently asked questions about our services, programs, and how we can help.',
            'keywords' => ['faq', 'questions', 'answers', 'help', 'information', 'common questions'],
            'content' => 'Find answers to common questions about our programs and services.',
            'category' => 'Support'
        ],
        [
            'title' => 'Help & Information',
            'url' => 'help-and-information.php',
            'description' => 'Resources and guidance for parents and caregivers of children with special needs.',
            'keywords' => ['help', 'information', 'resources', 'parents', 'caregivers', 'guide', 'support'],
            'content' => 'Comprehensive resources to help families navigate special needs support.',
            'category' => 'Resources'
        ],
        [
            'title' => 'Careers',
            'url' => 'careers.php',
            'description' => 'Join our professional team. View current job openings at Candlelight Foundation.',
            'keywords' => ['careers', 'jobs', 'employment', 'work with us', 'hiring', 'positions', 'therapist', 'teacher'],
            'content' => 'Career opportunities for passionate professionals in special needs education and therapy.',
            'category' => 'About'
        ],
        [
            'title' => 'Global Initiatives',
            'url' => 'global-initiatives.php',
            'description' => 'Our international programs extending support to underserved communities worldwide.',
            'keywords' => ['global', 'international', 'worldwide', 'initiatives', 'outreach', 'communities', 'underserved'],
            'content' => 'Extending our reach to support children with special needs across borders.',
            'category' => 'Programs'
        ],
        [
            'title' => 'Events',
            'url' => 'events.php',
            'description' => 'Upcoming events, workshops, and community gatherings.',
            'keywords' => ['events', 'workshops', 'training', 'community', 'gatherings', 'calendar', 'activities'],
            'content' => 'Join our events for training, community building, and awareness.',
            'category' => 'Programs'
        ],
        [
            'title' => 'Social Work Department',
            'url' => 'social-work.php',
            'description' => 'Our social work team providing family support and community resources.',
            'keywords' => ['social work', 'family support', 'community', 'resources', 'counseling', 'welfare'],
            'content' => 'Professional social work services for families of children with special needs.',
            'category' => 'Departments'
        ],
        [
            'title' => 'Digital Development Team',
            'url' => 'dd-team.php',
            'description' => 'Our technology team supporting digital innovation and accessibility.',
            'keywords' => ['digital', 'technology', 'development', 'it', 'innovation', 'accessibility', 'team'],
            'content' => 'Technology solutions to enhance our services and reach.',
            'category' => 'Departments'
        ],
        [
            'title' => 'Operations Team',
            'url' => 'operations-team.php',
            'description' => 'The team ensuring smooth delivery of all our programs and services.',
            'keywords' => ['operations', 'administration', 'management', 'logistics', 'coordination'],
            'content' => 'Operational excellence in delivering special needs support services.',
            'category' => 'Departments'
        ],
        [
            'title' => 'Programs Team',
            'url' => 'programs-team.php',
            'description' => 'Our programs team designing and implementing educational initiatives.',
            'keywords' => ['programs', 'education', 'curriculum', 'learning', 'initiatives', 'development'],
            'content' => 'Educational program development and implementation for special needs children.',
            'category' => 'Departments'
        ],
        [
            'title' => 'Therapy Team',
            'url' => 'therapy-team.php',
            'description' => 'Meet our certified therapists and intervention specialists.',
            'keywords' => ['therapy team', 'therapists', 'specialists', 'certified', 'intervention', 'experts'],
            'content' => 'Board-certified therapists dedicated to your child\'s development.',
            'category' => 'Departments'
        ]
    ];

    // Perform search
    $searchTerms = explode(' ', strtolower($query));
    $scoredResults = [];

    foreach ($pages as $page) {
        $score = 0;
        $matchedFields = [];
        
        foreach ($searchTerms as $term) {
            if (strlen($term) < 2) continue;
            
            // Title match (highest weight)
            if (stripos($page['title'], $term) !== false) {
                $score += 10;
                $matchedFields[] = 'title';
            }
            
            // Keywords match (high weight)
            foreach ($page['keywords'] as $keyword) {
                if (stripos($keyword, $term) !== false || stripos($term, $keyword) !== false) {
                    $score += 8;
                    $matchedFields[] = 'keywords';
                    break;
                }
            }
            
            // Description match (medium weight)
            if (stripos($page['description'], $term) !== false) {
                $score += 5;
                $matchedFields[] = 'description';
            }
            
            // Content match (lower weight)
            if (stripos($page['content'], $term) !== false) {
                $score += 3;
                $matchedFields[] = 'content';
            }
            
            // URL match
            if (stripos($page['url'], $term) !== false) {
                $score += 4;
                $matchedFields[] = 'url';
            }
        }
        
        if ($score > 0) {
            $page['score'] = $score;
            $page['matched'] = array_unique($matchedFields);
            $scoredResults[] = $page;
        }
    }

    // Sort by score (descending)
    usort($scoredResults, function($a, $b) {
        return $b['score'] - $a['score'];
    });

    $results = $scoredResults;
}

// Group results by category
$groupedResults = [];
foreach ($results as $result) {
    $cat = $result['category'];
    if (!isset($groupedResults[$cat])) {
        $groupedResults[$cat] = [];
    }
    $groupedResults[$cat][] = $result;
}
?>

<style>
    .search-highlight {
        background: linear-gradient(120deg, rgba(255, 167, 38, 0.3) 0%, rgba(255, 167, 38, 0.3) 100%);
        background-repeat: no-repeat;
        background-size: 100% 40%;
        background-position: 0 88%;
        font-weight: 600;
    }
    
    .search-card {
        transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }
    
    .search-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 40px -12px rgba(26, 35, 126, 0.15);
    }
    
    .category-badge {
        background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%);
    }
    
    .no-results-icon {
        animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .search-input:focus {
        box-shadow: 0 0 0 4px rgba(255, 167, 38, 0.15);
    }
</style>

<!-- Search Hero -->
<section class="relative pt-32 pb-16 bg-gradient-to-br from-navy-900 via-navy-800 to-navy-900 overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
    </div>
    
    <div class="relative max-w-4xl mx-auto px-6 text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-candlelight-500/20 border border-candlelight-500/30 text-candlelight-300 text-sm font-semibold mb-6">
            <i class="fas fa-search"></i>
            Search Results
        </div>
        
        <h1 class="font-display font-bold text-4xl md:text-5xl text-white mb-6">
            <?php if ($searchPerformed): ?>
                Search Results for<br>
                <span class="text-candlelight-400">"<?php echo $query; ?>"</span>
            <?php else: ?>
                Search Our Website
            <?php endif; ?>
        </h1>
        
        <!-- Search Form -->
        <form action="search.php" method="GET" class="relative max-w-2xl mx-auto">
            <div class="relative">
                <input 
                    type="search" 
                    name="q" 
                    value="<?php echo $query; ?>"
                    placeholder="Search for pages, services, information..." 
                    class="search-input w-full bg-white/10 border-2 border-white/20 rounded-2xl px-6 py-4 pl-14 text-white text-lg placeholder-white/50 focus:outline-none focus:border-candlelight-400 transition-all"
                    required
                    minlength="2"
                    autocomplete="off"
                >
                <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-white/50 text-xl"></i>
                <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 px-6 py-2 bg-candlelight-600 hover:bg-candlelight-500 text-white font-semibold rounded-xl transition-colors">
                    Search
                </button>
            </div>
        </form>
        
        <?php if ($searchPerformed): ?>
            <p class="text-white/60 mt-4">
                Found <strong class="text-candlelight-400"><?php echo count($results); ?></strong> result<?php echo count($results) !== 1 ? 's' : ''; ?> 
                across <strong class="text-candlelight-400"><?php echo count($groupedResults); ?></strong> categor<?php echo count($groupedResults) !== 1 ? 'ies' : 'y'; ?>
            </p>
        <?php endif; ?>
    </div>
</section>

<!-- Results Section -->
<section class="py-16 bg-gray-50 min-h-[50vh]">
    <div class="max-w-6xl mx-auto px-6">
        
        <?php if (!$searchPerformed): ?>
            <!-- Initial State / No Query -->
            <div class="text-center py-20">
                <div class="w-24 h-24 bg-candlelight-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-search text-3xl text-candlelight-600"></i>
                </div>
                <h2 class="font-display font-bold text-2xl text-navy-900 mb-3">What are you looking for?</h2>
                <p class="text-gray-600 max-w-md mx-auto mb-8">
                    Enter a search term above to find pages, services, and information across our website.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    <?php 
                    $suggestions = ['Autism', 'Therapy', 'Volunteer', 'Donate', 'Contact', 'About', 'ADHD', 'Events'];
                    foreach ($suggestions as $suggestion): 
                    ?>
                        <a href="search.php?q=<?php echo urlencode($suggestion); ?>" class="px-4 py-2 bg-white border border-gray-200 rounded-full text-navy-700 hover:border-candlelight-400 hover:text-candlelight-600 transition-colors text-sm">
                            <?php echo $suggestion; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            
        <?php elseif (empty($results)): ?>
            <!-- No Results -->
            <div class="text-center py-20">
                <div class="no-results-icon w-32 h-32 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-search text-4xl text-gray-400"></i>
                </div>
                <h2 class="font-display font-bold text-3xl text-navy-900 mb-3">No results found</h2>
                <p class="text-gray-600 max-w-md mx-auto mb-8">
                    We couldn't find any matches for <strong>"<?php echo $query; ?>"</strong>. 
                    Try different keywords or check your spelling.
                </p>
                <div class="flex flex-wrap justify-center gap-3 mb-8">
                    <p class="w-full text-sm text-gray-500 mb-2">Try searching for:</p>
                    <?php 
                    $alternatives = ['Autism support', 'Therapy services', 'How to help', 'Contact us', 'About us'];
                    foreach ($alternatives as $alt): 
                    ?>
                        <a href="search.php?q=<?php echo urlencode($alt); ?>" class="px-4 py-2 bg-candlelight-50 border border-candlelight-200 rounded-full text-candlelight-700 hover:bg-candlelight-100 transition-colors text-sm">
                            <?php echo $alt; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <a href="contact.php" class="inline-flex items-center gap-2 text-navy-600 hover:text-candlelight-600 font-semibold">
                    <i class="fas fa-envelope"></i>
                    Can't find what you need? Contact us
                </a>
            </div>
            
        <?php else: ?>
            <!-- Results Found -->
            <div class="space-y-12">
                
                <?php foreach ($groupedResults as $category => $items): ?>
                    <div class="search-category">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="category-badge px-4 py-1.5 rounded-full text-white text-sm font-bold">
                                <?php echo $category; ?>
                            </span>
                            <span class="text-gray-400 text-sm"><?php echo count($items); ?> result<?php echo count($items) !== 1 ? 's' : ''; ?></span>
                        </div>
                        
                        <div class="grid gap-4">
                            <?php foreach ($items as $result): ?>
                                <a href="<?php echo $result['url']; ?>" class="search-card block bg-white rounded-2xl p-6 border border-gray-100 hover:border-candlelight-300">
                                    <div class="flex items-start gap-4">
                                        <div class="w-12 h-12 rounded-xl bg-candlelight-100 flex items-center justify-center flex-shrink-0">
                                            <?php 
                                            $icon = 'fa-file-alt';
                                            if (strpos($result['url'], 'about') !== false) $icon = 'fa-info-circle';
                                            elseif (strpos($result['url'], 'contact') !== false) $icon = 'fa-envelope';
                                            elseif (strpos($result['url'], 'donate') !== false) $icon = 'fa-heart';
                                            elseif (strpos($result['url'], 'volunteer') !== false) $icon = 'fa-hand-sparkles';
                                            elseif (strpos($result['url'], 'therapy') !== false) $icon = 'fa-stethoscope';
                                            elseif (strpos($result['url'], 'autism') !== false) $icon = 'fa-puzzle-piece';
                                            elseif (strpos($result['url'], 'adhd') !== false) $icon = 'fa-bolt';
                                            elseif (strpos($result['url'], 'dyslexia') !== false) $icon = 'fa-book-open';
                                            elseif (strpos($result['url'], 'events') !== false) $icon = 'fa-calendar';
                                            elseif (strpos($result['url'], 'blog') !== false) $icon = 'fa-blog';
                                            ?>
                                            <i class="fas <?php echo $icon; ?> text-candlelight-600"></i>
                                        </div>
                                        
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 mb-1">
                                                <h3 class="font-display font-bold text-xl text-navy-900 hover:text-candlelight-600 transition-colors">
                                                    <?php 
                                                    // Highlight matching terms in title
                                                    $title = $result['title'];
                                                    foreach ($searchTerms as $term) {
                                                        if (strlen($term) > 1) {
                                                            $title = preg_replace('/(' . preg_quote($term, '/') . ')/i', '<span class="search-highlight">$1</span>', $title);
                                                        }
                                                    }
                                                    echo $title;
                                                    ?>
                                                </h3>
                                                <i class="fas fa-external-link-alt text-xs text-gray-400"></i>
                                            </div>
                                            
                                            <p class="text-gray-600 mb-3 line-clamp-2">
                                                <?php 
                                                // Highlight matching terms in description
                                                $desc = $result['description'];
                                                foreach ($searchTerms as $term) {
                                                    if (strlen($term) > 1) {
                                                        $desc = preg_replace('/(' . preg_quote($term, '/') . ')/i', '<span class="search-highlight">$1</span>', $desc);
                                                    }
                                                }
                                                echo $desc;
                                                ?>
                                            </p>
                                            
                                            <div class="flex items-center gap-4 text-sm">
                                                <span class="text-candlelight-600 font-medium">
                                                    <?php echo $result['url']; ?>
                                                </span>
                                                <span class="text-gray-400">•</span>
                                                <span class="text-gray-500">
                                                    Relevance: <?php echo $result['score']; ?>/50
                                                </span>
                                                <?php if (!empty($result['matched'])): ?>
                                                    <span class="text-gray-400">•</span>
                                                    <span class="text-gray-500">
                                                        Matched: <?php echo implode(', ', $result['matched']); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                
            </div>
            
            <!-- Bottom CTA -->
            <div class="mt-16 text-center">
                <div class="bg-gradient-to-r from-navy-900 to-navy-800 rounded-3xl p-8 md:p-12 text-white">
                    <h3 class="font-display font-bold text-2xl md:text-3xl mb-4">Can't find what you're looking for?</h3>
                    <p class="text-gray-300 mb-6 max-w-lg mx-auto">
                        Our team is here to help. Reach out to us directly and we'll guide you to the right resources.
                    </p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="contact.php" class="inline-flex items-center gap-2 px-6 py-3 bg-candlelight-600 hover:bg-candlelight-500 text-white rounded-xl font-semibold transition-colors">
                            <i class="fas fa-envelope"></i>
                            Contact Us
                        </a>
                        <a href="tel:+2347045320659" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-semibold transition-colors">
                            <i class="fas fa-phone"></i>
                            Call Now
                        </a>
                    </div>
                </div>
            </div>
            
        <?php endif; ?>
        
    </div>
</section>

<?php include './includes/footer.php'; ?>