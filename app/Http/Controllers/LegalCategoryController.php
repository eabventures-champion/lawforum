<?php

namespace App\Http\Controllers;

use App\CategoryDocumentMapping;
use App\LegalCategory;
use App\LibraryPdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class LegalCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Helper to sanitize and trim text/HTML for excerpt display.
     */
    private function cleanDescription($rawText, $default = '', $limit = 180)
    {
        if (empty($rawText)) {
            return $default;
        }

        // Decode HTML entities (e.g. &nbsp;, &#160;, &amp;)
        $decoded = html_entity_decode($rawText, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        // Replace non-breaking spaces and irregular whitespace
        $decoded = str_replace(["\xc2\xa0", '&nbsp;', '&NBSP;'], ' ', $decoded);
        $stripped = trim(preg_replace('/\s+/', ' ', strip_tags($decoded)));

        if (empty($stripped)) {
            return $default;
        }

        return mb_strlen($stripped) > $limit ? mb_substr($stripped, 0, $limit) . '...' : $stripped;
    }

    /**
     * Display categories listing on user dashboard with global cross-category search.
     */
    public function index(Request $request)
    {
        $categories = LegalCategory::active()->ordered()->get();
        $search = trim($request->input('search', ''));
        $categoryFilter = $request->input('category', 'all');

        $globalDocuments = collect();
        $categoryBreakdown = collect();
        $paginatedSearchResults = null;

        if (!empty($search)) {
            // 1. Explicitly Mapped Documents
            $mappedDocs = CategoryDocumentMapping::with('category')
                ->where(function ($q) use ($search) {
                    $q->where('title', 'LIKE', "%{$search}%")
                      ->orWhere('citation', 'LIKE', "%{$search}%")
                      ->orWhere('description', 'LIKE', "%{$search}%");
                })->get();

            foreach ($mappedDocs as $map) {
                $catName = $map->category ? $map->category->name : 'General';
                $catSlug = $map->category ? $map->category->slug : 'all';
                $catColor = $map->category ? ($map->category->color ?: '#3b82f6') : '#3b82f6';
                $catIcon = $map->category ? ($map->category->icon ?: 'fa-folder') : 'fa-folder';

                $globalDocuments->push((object)[
                    'id'              => $map->id,
                    'title'           => $map->title,
                    'subtitle'        => $map->subtitle,
                    'citation'        => $map->citation,
                    'year'            => $map->year,
                    'type_label'      => ucfirst(str_replace('_', ' ', $map->document_type)),
                    'category_name'   => $catName,
                    'category_slug'   => $catSlug,
                    'category_color'  => $catColor,
                    'category_icon'   => $catIcon,
                    'description'     => $this->cleanDescription($map->description, 'Explicitly linked legal resource.'),
                    'url'             => $map->url,
                    'is_downloadable' => (bool) $map->is_downloadable,
                ]);
            }

            // 2. Constitution Acts & Articles
            $ghActs = \App\GhanaAct::where('title', 'LIKE', "%{$search}%")->get();
            foreach ($ghActs as $act) {
                $globalDocuments->push((object)[
                    'id'              => $act->id,
                    'title'           => $act->title . ' (Full Constitution)',
                    'subtitle'        => '1992 Fourth Republican Constitution',
                    'citation'        => 'Constitution of the Republic of Ghana',
                    'year'            => '1992',
                    'type_label'      => 'Constitutional Law',
                    'category_name'   => 'The 1992 Constitution (The Supreme Law)',
                    'category_slug'   => 'the-1992-constitution',
                    'category_color'  => '#3b82f6',
                    'category_icon'   => 'fa-scale-balanced',
                    'description'     => 'The fundamental and supreme law of the Republic of Ghana established under Article 1(2).',
                    'url'             => url('/constitution/Republic/Ghana/' . $act->id),
                    'is_downloadable' => false,
                ]);
            }

            $ghArticles = \App\GhanaArticle::where(function ($q) use ($search) {
                $q->where('section', 'LIKE', "%{$search}%")
                  ->orWhere('chapter', 'LIKE', "%{$search}%")
                  ->orWhere('articles', 'LIKE', "%{$search}%");
            })->orderBy('priority', 'asc')->limit(40)->get();

            foreach ($ghArticles as $art) {
                $globalDocuments->push((object)[
                    'id'              => $art->id,
                    'title'           => $art->section ?: ('Article ' . $art->priority),
                    'subtitle'        => $art->chapter ?: '1992 Constitution',
                    'citation'        => '1992 Constitution • ' . ($art->chapter ?: 'Article ' . $art->priority),
                    'year'            => '1992',
                    'type_label'      => 'Constitutional Article',
                    'category_name'   => 'The 1992 Constitution (The Supreme Law)',
                    'category_slug'   => 'the-1992-constitution',
                    'category_color'  => '#3b82f6',
                    'category_icon'   => 'fa-scale-balanced',
                    'description'     => $this->cleanDescription($art->articles, 'Constitutional provision of the Republic of Ghana under the 1992 Constitution.'),
                    'url'             => url('/constitution/Republic/constitution_content/' . $art->id),
                    'is_downloadable' => false,
                ]);
            }

            // 3. Acts of Parliament (Post-1992 & Pre-1992)
            $postActs = \App\Post1992Act::where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('preamble', 'LIKE', "%{$search}%");
            })->latest()->limit(50)->get();

            foreach ($postActs as $pAct) {
                $globalDocuments->push((object)[
                    'id'              => $pAct->id,
                    'title'           => $pAct->title,
                    'subtitle'        => $pAct->post_group ?: 'Act of Parliament',
                    'citation'        => 'Act ' . $pAct->id . ' (' . $pAct->year . ')',
                    'year'            => $pAct->year,
                    'type_label'      => 'Act of Parliament',
                    'category_name'   => 'Acts of Parliament (Statutes)',
                    'category_slug'   => 'acts-of-parliament',
                    'category_color'  => '#10b981',
                    'category_icon'   => 'fa-landmark',
                    'description'     => $this->cleanDescription($pAct->preamble, 'Primary statutory enactment passed by the Parliament of Ghana.'),
                    'url'             => url('/new-laws/table-of-content/' . rawurlencode($pAct->post_group ?: 'Acts of Parliament') . '/' . rawurlencode($pAct->title) . '/' . $pAct->id),
                    'is_downloadable' => false,
                ]);
            }

            $preActs = \App\Pre1992LegislationAct::where('title', 'LIKE', "%{$search}%")->latest()->limit(40)->get();
            foreach ($preActs as $prAct) {
                $globalDocuments->push((object)[
                    'id'              => $prAct->id,
                    'title'           => $prAct->title,
                    'subtitle'        => $prAct->pre_1992_group ?: 'Statutory Act / Decree',
                    'citation'        => 'Statute (' . $prAct->year . ')',
                    'year'            => $prAct->year,
                    'type_label'      => 'Historical Statute',
                    'category_name'   => 'Acts of Parliament (Statutes)',
                    'category_slug'   => 'acts-of-parliament',
                    'category_color'  => '#10b981',
                    'category_icon'   => 'fa-landmark',
                    'description'     => $this->cleanDescription($prAct->preamble, 'Statutory enactment / decree in force in Ghana.'),
                    'url'             => url('/existing-laws/' . rawurlencode($prAct->pre_1992_group ?: 'Existing Laws') . '/' . rawurlencode($prAct->title) . '/' . $prAct->id),
                    'is_downloadable' => false,
                ]);
            }

            // 4. Subsidiary Legislation (L.I., C.I., E.I.)
            $regTitles = \App\RegulationTitle::where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('act_title', 'LIKE', "%{$search}%");
            })->latest()->limit(50)->get();

            foreach ($regTitles as $reg) {
                $globalDocuments->push((object)[
                    'id'              => $reg->id,
                    'title'           => $reg->title,
                    'subtitle'        => $reg->act_title ?: 'Subsidiary Instrument',
                    'citation'        => $reg->act_category ?: 'L.I. / C.I.',
                    'year'            => $reg->year,
                    'type_label'      => 'Subsidiary Legislation',
                    'category_name'   => 'Subsidiary Legislation (LI, CI, EI)',
                    'category_slug'   => 'subsidiary-legislation',
                    'category_color'  => '#8b5cf6',
                    'category_icon'   => 'fa-scroll',
                    'description'     => $this->cleanDescription($reg->preamble, 'Delegated statutory instrument setting rules and orders in Ghana.'),
                    'url'             => url('/new-laws/regulation_acts_table_of_content/' . rawurlencode($reg->group ?: 'Legislative Instruments') . '/' . rawurlencode($reg->title) . '/' . $reg->id),
                    'is_downloadable' => false,
                ]);
            }

            // 5. Case Laws (Common Law & Customary)
            $judgments = \App\GhLawJudgment::where(function ($q) use ($search) {
                $q->where('case_title', 'LIKE', "%{$search}%")
                  ->orWhere('court_name', 'LIKE', "%{$search}%")
                  ->orWhere('reference_number', 'LIKE', "%{$search}%");
            })->latest()->limit(50)->get();

            foreach ($judgments as $j) {
                $isCustomary = stripos($j->case_title, 'custom') !== false ||
                               stripos($j->case_title, 'chieftaincy') !== false ||
                               stripos($j->case_title, 'stool') !== false;

                $catName = $isCustomary ? 'Customary Law' : 'Common Law and Doctrines of Equity';
                $catSlug = $isCustomary ? 'customary-law' : 'common-law-and-doctrines-of-equity';
                $catColor = $isCustomary ? '#f59e0b' : '#ec4899';
                $catIcon = $isCustomary ? 'fa-crown' : 'fa-gavel';

                $globalDocuments->push((object)[
                    'id'              => $j->id,
                    'title'           => $j->case_title,
                    'subtitle'        => $j->court_name ?: 'Superior Court of Judicature',
                    'citation'        => $j->reference_number ?: ('[' . $j->year . '] Ruling'),
                    'year'            => $j->year,
                    'type_label'      => $isCustomary ? 'Customary Law Ruling' : 'Judicial Precedent',
                    'category_name'   => $catName,
                    'category_slug'   => $catSlug,
                    'category_color'  => $catColor,
                    'category_icon'   => $catIcon,
                    'description'     => $this->cleanDescription($j->content, 'Judicial ruling defining legal principles in Ghana.'),
                    'url'             => url('/judgement/Ghana/' . rawurlencode($j->gh_law_judgment_group_name ?: 'Court-of-Appeal') . '/' . $j->id),
                    'is_downloadable' => false,
                ]);
            }

            // 6. International Law
            $intl = \App\AllConstitution::where('title', 'LIKE', "%{$search}%")
                ->orWhere('country', 'LIKE', "%{$search}%")->limit(30)->get();

            foreach ($intl as $ic) {
                $globalDocuments->push((object)[
                    'id'              => $ic->id,
                    'title'           => $ic->title . ' (' . $ic->country . ')',
                    'subtitle'        => $ic->continent ?: 'International / Foreign Law',
                    'citation'        => $ic->country . ' Constitution',
                    'year'            => $ic->year,
                    'type_label'      => 'International Law',
                    'category_name'   => 'International Law (Treaties ratified by parliament)',
                    'category_slug'   => 'international-law',
                    'category_color'  => '#06b6d4',
                    'category_icon'   => 'fa-globe',
                    'description'     => $this->cleanDescription($ic->content, 'International legal text or foreign constitution.'),
                    'url'             => url('/constitution/1/' . rawurlencode($ic->continent) . '/' . rawurlencode($ic->country) . '/' . $ic->id),
                    'is_downloadable' => false,
                ]);
            }

            // 7. Library PDFs
            $pdfs = LibraryPdf::published()->search($search)->latest()->get();
            foreach ($pdfs as $lpdf) {
                $globalDocuments->push((object)[
                    'id'              => $lpdf->id,
                    'title'           => $lpdf->title,
                    'subtitle'        => $lpdf->category ?: 'PDF Library Document',
                    'citation'        => $lpdf->formatted_size . ' • ' . $lpdf->file_name,
                    'year'            => $lpdf->created_at->format('Y'),
                    'type_label'      => 'PDF Document',
                    'category_name'   => 'PDF Library',
                    'category_slug'   => 'library',
                    'category_color'  => '#f87171',
                    'category_icon'   => 'fa-file-pdf',
                    'description'     => $this->cleanDescription($lpdf->description, 'Digital PDF document available for reading.'),
                    'url'             => route('library.view', $lpdf->id),
                    'is_downloadable' => (bool) $lpdf->is_downloadable,
                    'download_url'    => $lpdf->is_downloadable ? route('library.download', $lpdf->id) : null,
                ]);
            }

            // Category Breakdown Stats
            $categoryBreakdown = $globalDocuments->groupBy('category_slug')->map(function ($items, $slug) {
                $first = $items->first();
                return (object)[
                    'slug'  => $slug,
                    'name'  => $first->category_name,
                    'color' => $first->category_color,
                    'icon'  => $first->category_icon,
                    'count' => $items->count(),
                ];
            });

            // Filter by specific category if selected
            $filteredDocs = $globalDocuments;
            if ($categoryFilter !== 'all') {
                $filteredDocs = $globalDocuments->where('category_slug', $categoryFilter)->values();
            }

            // Manual pagination of results
            $page = LengthAwarePaginator::resolveCurrentPage() ?: 1;
            $perPage = 15;
            $paginatedItems = $filteredDocs->slice(($page - 1) * $perPage, $perPage)->values();
            $paginatedSearchResults = new LengthAwarePaginator(
                $paginatedItems,
                $filteredDocs->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        }

        return view('user_dashboard.categories', compact(
            'categories',
            'search',
            'categoryFilter',
            'paginatedSearchResults',
            'categoryBreakdown'
        ));
    }

    /**
     * Display category details and all related legal documents.
     */
    public function show($slug, Request $request)
    {
        $category = LegalCategory::where('slug', $slug)->firstOrFail();
        $search = trim($request->input('search', ''));
        $typeFilter = $request->input('type', 'all');

        $sources = $category->sources ?: [];
        $documents = collect();

        // 1. Fetch explicitly mapped documents from category_document_mappings
        $mappingsQuery = $category->documentMappings();
        if (!empty($search)) {
            $mappingsQuery->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('citation', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }
        if ($typeFilter !== 'all') {
            $mappingsQuery->where('document_type', $typeFilter);
        }

        foreach ($mappingsQuery->get() as $map) {
            $documents->push((object)[
                'id'              => $map->id,
                'title'           => $map->title,
                'subtitle'        => $map->subtitle,
                'citation'        => $map->citation,
                'year'            => $map->year,
                'type_label'      => ucfirst(str_replace('_', ' ', $map->document_type)),
                'type_slug'       => $map->document_type,
                'description'     => $this->cleanDescription($map->description, 'Explicitly linked legal resource.'),
                'url'             => $map->url,
                'is_downloadable' => (bool) $map->is_downloadable,
                'is_library_pdf'  => false,
            ]);
        }

        // 2. Fetch Native Platform Documents based on Category Sources:

        // A) CONSTITUTION (Master Document + All Constitutional Articles)
        if (in_array('constitution', $sources) && ($typeFilter === 'all' || $typeFilter === 'constitution')) {
            $ghActs = \App\GhanaAct::query();
            if (!empty($search)) {
                $ghActs->where('title', 'LIKE', "%{$search}%");
            }
            foreach ($ghActs->limit(5)->get() as $act) {
                $documents->push((object)[
                    'id'              => $act->id,
                    'title'           => $act->title . ' (Full Constitution)',
                    'subtitle'        => '1992 Fourth Republican Constitution',
                    'citation'        => 'Constitution of the Republic of Ghana',
                    'year'            => '1992',
                    'type_label'      => 'Constitutional Law',
                    'type_slug'       => 'constitution',
                    'description'     => 'The fundamental and supreme law of the Republic of Ghana established under Article 1(2). Contains Table of Contents, 26 Chapters, Articles 1 to 299, and Schedules.',
                    'url'             => url('/constitution/Republic/Ghana/' . $act->id),
                    'is_downloadable' => false,
                    'is_library_pdf'  => false,
                ]);
            }

            // Constitutional Articles
            $artQuery = \App\GhanaArticle::query();
            if (!empty($search)) {
                $artQuery->where(function ($q) use ($search) {
                    $q->where('section', 'LIKE', "%{$search}%")
                      ->orWhere('chapter', 'LIKE', "%{$search}%")
                      ->orWhere('articles', 'LIKE', "%{$search}%");
                });
            }
            $artQuery->orderBy('priority', 'asc');

            foreach ($artQuery->limit(200)->get() as $art) {
                $documents->push((object)[
                    'id'              => $art->id,
                    'title'           => $art->section ?: ('Article ' . $art->priority),
                    'subtitle'        => $art->chapter ?: '1992 Constitution',
                    'citation'        => '1992 Constitution • ' . ($art->chapter ?: 'Article ' . $art->priority),
                    'year'            => '1992',
                    'type_label'      => 'Constitutional Article',
                    'type_slug'       => 'constitution',
                    'description'     => $this->cleanDescription($art->articles, 'Constitutional provision of the Republic of Ghana under the 1992 Fourth Republican Constitution.'),
                    'url'             => url('/constitution/Republic/constitution_content/' . $art->id),
                    'is_downloadable' => false,
                    'is_library_pdf'  => false,
                ]);
            }
        }

        // B) ACTS OF PARLIAMENT (Post-1992 & Pre-1992)
        if (in_array('post1992_acts', $sources) && ($typeFilter === 'all' || $typeFilter === 'acts')) {
            $postActs = \App\Post1992Act::query();
            if (!empty($search)) {
                $postActs->where(function ($q) use ($search) {
                    $q->where('title', 'LIKE', "%{$search}%")
                      ->orWhere('preamble', 'LIKE', "%{$search}%");
                });
            }
            foreach ($postActs->latest()->limit(50)->get() as $pAct) {
                $documents->push((object)[
                    'id'              => $pAct->id,
                    'title'           => $pAct->title,
                    'subtitle'        => $pAct->post_group ?: 'Act of Parliament',
                    'citation'        => 'Act ' . $pAct->id . ' (' . $pAct->year . ')',
                    'year'            => $pAct->year,
                    'type_label'      => 'Act of Parliament',
                    'type_slug'       => 'acts',
                    'description'     => $this->cleanDescription($pAct->preamble, 'Primary statutory enactment passed by the Parliament of Ghana.'),
                    'url'             => url('/new-laws/table-of-content/' . rawurlencode($pAct->post_group ?: 'Acts of Parliament') . '/' . rawurlencode($pAct->title) . '/' . $pAct->id),
                    'is_downloadable' => false,
                    'is_library_pdf'  => false,
                ]);
            }
        }

        if (in_array('pre1992_acts', $sources) && ($typeFilter === 'all' || $typeFilter === 'acts')) {
            $preActs = \App\Pre1992LegislationAct::query();
            if (!empty($search)) {
                $preActs->where('title', 'LIKE', "%{$search}%");
            }
            foreach ($preActs->latest()->limit(40)->get() as $prAct) {
                $documents->push((object)[
                    'id'              => $prAct->id,
                    'title'           => $prAct->title,
                    'subtitle'        => $prAct->pre_1992_group ?: 'Statutory Act / Decree',
                    'citation'        => 'Statute (' . $prAct->year . ')',
                    'year'            => $prAct->year,
                    'type_label'      => 'Historical Statute',
                    'type_slug'       => 'acts',
                    'description'     => $this->cleanDescription($prAct->preamble, 'Statutory act / decree enacted under prior Republican and military regimes in Ghana.'),
                    'url'             => url('/existing-laws/' . rawurlencode($prAct->pre_1992_group ?: 'Existing Laws') . '/' . rawurlencode($prAct->title) . '/' . $prAct->id),
                    'is_downloadable' => false,
                    'is_library_pdf'  => false,
                ]);
            }
        }

        // C) SUBSIDIARY LEGISLATION (LI, CI, EI)
        if (in_array('regulations', $sources) && ($typeFilter === 'all' || $typeFilter === 'regulations')) {
            $regTitles = \App\RegulationTitle::query();
            if (!empty($search)) {
                $regTitles->where(function ($q) use ($search) {
                    $q->where('title', 'LIKE', "%{$search}%")
                      ->orWhere('act_title', 'LIKE', "%{$search}%");
                });
            }
            foreach ($regTitles->latest()->limit(50)->get() as $reg) {
                $documents->push((object)[
                    'id'              => $reg->id,
                    'title'           => $reg->title,
                    'subtitle'        => $reg->act_title ?: 'Subsidiary Instrument',
                    'citation'        => $reg->act_category ?: 'L.I. / C.I.',
                    'year'            => $reg->year,
                    'type_label'      => 'Subsidiary Legislation',
                    'type_slug'       => 'regulations',
                    'description'     => $this->cleanDescription($reg->preamble, 'Delegated statutory instrument setting rules, guidelines, and statutory orders under authority of an Act of Parliament.'),
                    'url'             => url('/new-laws/regulation_acts_table_of_content/' . rawurlencode($reg->group ?: 'Legislative Instruments') . '/' . rawurlencode($reg->title) . '/' . $reg->id),
                    'is_downloadable' => false,
                    'is_library_pdf'  => false,
                ]);
            }
        }

        // D) COMMON LAW & CASES
        if (in_array('cases', $sources) && ($typeFilter === 'all' || $typeFilter === 'cases')) {
            $judgments = \App\GhLawJudgment::query();
            if (!empty($search)) {
                $judgments->where(function ($q) use ($search) {
                    $q->where('case_title', 'LIKE', "%{$search}%")
                      ->orWhere('court_name', 'LIKE', "%{$search}%");
                });
            }
            foreach ($judgments->latest()->limit(50)->get() as $j) {
                $documents->push((object)[
                    'id'              => $j->id,
                    'title'           => $j->case_title,
                    'subtitle'        => $j->court_name ?: 'Superior Court of Judicature',
                    'citation'        => $j->reference_number ?: ('[' . $j->year . '] GHASC / GHACA'),
                    'year'            => $j->year,
                    'type_label'      => 'Judicial Precedent',
                    'type_slug'       => 'cases',
                    'description'     => $this->cleanDescription($j->content, 'Judicial ruling defining principles of common law, statutory interpretation, and doctrines of equity in Ghana.'),
                    'url'             => url('/judgement/Ghana/' . rawurlencode($j->gh_law_judgment_group_name ?: 'Court-of-Appeal') . '/' . $j->id),
                    'is_downloadable' => false,
                    'is_library_pdf'  => false,
                ]);
            }
        }

        // E) CUSTOMARY LAW
        if (in_array('customary', $sources) && ($typeFilter === 'all' || $typeFilter === 'customary')) {
            $custJudgments = \App\GhLawJudgment::where(function ($q) {
                $q->where('case_title', 'LIKE', '%custom%')
                  ->orWhere('case_title', 'LIKE', '%chieftaincy%')
                  ->orWhere('case_title', 'LIKE', '%stool%')
                  ->orWhere('content', 'LIKE', '%customary law%');
            });
            if (!empty($search)) {
                $custJudgments->where('case_title', 'LIKE', "%{$search}%");
            }
            foreach ($custJudgments->latest()->limit(40)->get() as $cj) {
                $documents->push((object)[
                    'id'              => $cj->id,
                    'title'           => $cj->case_title,
                    'subtitle'        => 'Customary Law Jurisprudence',
                    'citation'        => $cj->reference_number ?: ('[' . $cj->year . '] Ruling on Custom'),
                    'year'            => $cj->year,
                    'type_label'      => 'Customary Law Case',
                    'type_slug'       => 'customary',
                    'description'     => $this->cleanDescription($cj->content, 'Judicial findings and application of customary law rules, chieftaincy matters, or stool property.'),
                    'url'             => url('/judgement/Ghana/' . rawurlencode($cj->gh_law_judgment_group_name ?: 'Court-of-Appeal') . '/' . $cj->id),
                    'is_downloadable' => false,
                    'is_library_pdf'  => false,
                ]);
            }
        }

        // F) INTERNATIONAL LAW
        if (in_array('international', $sources) && ($typeFilter === 'all' || $typeFilter === 'international')) {
            $intl = \App\AllConstitution::query();
            if (!empty($search)) {
                $intl->where('title', 'LIKE', "%{$search}%");
            }
            foreach ($intl->limit(40)->get() as $ic) {
                $documents->push((object)[
                    'id'              => $ic->id,
                    'title'           => $ic->title . ' (' . $ic->country . ')',
                    'subtitle'        => $ic->continent ?: 'International / Foreign Law',
                    'citation'        => $ic->country . ' Constitution',
                    'year'            => $ic->year,
                    'type_label'      => 'International Law',
                    'type_slug'       => 'international',
                    'description'     => $this->cleanDescription($ic->content, 'International text, treaty, or foreign constitutional comparison.'),
                    'url'             => url('/constitution/1/' . rawurlencode($ic->continent) . '/' . rawurlencode($ic->country) . '/' . $ic->id),
                    'is_downloadable' => false,
                    'is_library_pdf'  => false,
                ]);
            }
        }

        // G) LIBRARY PDFS
        if (in_array('library_pdfs', $sources) && ($typeFilter === 'all' || $typeFilter === 'library_pdfs')) {
            $pdfsQuery = LibraryPdf::published();
            if (!empty($search)) {
                $pdfsQuery->search($search);
            }
            foreach ($pdfsQuery->latest()->get() as $lpdf) {
                $documents->push((object)[
                    'id'              => $lpdf->id,
                    'title'           => $lpdf->title,
                    'subtitle'        => $lpdf->category ?: 'PDF Library Document',
                    'citation'        => $lpdf->formatted_size . ' • ' . $lpdf->file_name,
                    'year'            => $lpdf->created_at->format('Y'),
                    'type_label'      => 'PDF Document',
                    'type_slug'       => 'library_pdfs',
                    'description'     => $this->cleanDescription($lpdf->description, 'Digital PDF publication available for reading in dashboard.'),
                    'url'             => route('library.view', $lpdf->id),
                    'is_downloadable' => (bool) $lpdf->is_downloadable,
                    'download_url'    => $lpdf->is_downloadable ? route('library.download', $lpdf->id) : null,
                    'is_library_pdf'  => true,
                ]);
            }
        }

        // Manual Pagination of the unified collection
        $page = LengthAwarePaginator::resolveCurrentPage() ?: 1;
        $perPage = 15;
        $paginatedItems = $documents->slice(($page - 1) * $perPage, $perPage)->values();
        $paginatedDocuments = new LengthAwarePaginator(
            $paginatedItems,
            $documents->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $allCategories = LegalCategory::active()->ordered()->get();

        return view('user_dashboard.category_show', compact(
            'category',
            'paginatedDocuments',
            'allCategories',
            'typeFilter',
            'search'
        ));
    }
}
