<?php

use Illuminate\Support\Facades\URL;

//Route::get('/customer/print-pdf', [ 'as' => 'customer.printpdf, 'uses' => 'CustomerController@printPDF']);
//<a href="{{route('customer.printpdf')}}">Print PDF</a>

if (env('APP_ENV') === 'production') {
    URL::forceScheme('https');
}

//WELCOME PAGE
Route::get('/','WelcomePageController@index');

// PUBLIC PRICING PAGE
Route::get('/pricing', 'PricingController@index')->name('pricing');

// Alexpay Webhook (server-to-server, no auth required)
Route::post('/alexpay/webhook', 'AlexpayPaymentController@handleWebhook')->name('alexpay.webhook');

// GATEWAY PAGE (Get Started / Role Selection)
Route::get('/get-started', function (\Illuminate\Http\Request $request) {
    if (function_exists('is_researcher_event_mode') && is_researcher_event_mode()) {
        return redirect()->route('register', ['role' => 'researcher']);
    }

    $redirectTo = $request->query('redirect_to')
        ?: $request->query('redirect')
        ?: session('url.intended');

    if (!$redirectTo && url()->previous() && url()->previous() !== url()->current()) {
        $prev = url()->previous();
        if (!\Illuminate\Support\Str::contains($prev, ['get-started', 'set-guest-access', 'login', 'register'])) {
            $redirectTo = $prev;
        }
    }

    // If user is already authenticated, redirect to intended or home
    if (auth()->check()) {
        return redirect($redirectTo ?: '/');
    }
    // If guest already has access cookie, redirect to intended or home
    if ($request->cookie('guest_access')) {
        return redirect($redirectTo ?: '/');
    }

    if ($redirectTo && !session()->has('url.intended')) {
        session(['url.intended' => $redirectTo]);
    }

    return view('get-started', ['redirectTo' => $redirectTo]);
})->name('get-started');

Route::post('/set-guest-access', function (\Illuminate\Http\Request $request) {
    $redirectTo = $request->input('redirect_to')
        ?: session()->pull('url.intended')
        ?: $request->query('redirect_to')
        ?: $request->query('redirect');

    if (!$redirectTo && url()->previous() && url()->previous() !== url()->current()) {
        $prev = url()->previous();
        if (!\Illuminate\Support\Str::contains($prev, ['get-started', 'set-guest-access', 'login', 'register'])) {
            $redirectTo = $prev;
        }
    }

    if (!$redirectTo || \Illuminate\Support\Str::contains($redirectTo, ['get-started', 'set-guest-access', 'login', 'register'])) {
        $redirectTo = '/';
    }

    try {
        \App\GuestAccessClick::recordFromRequest($request, $redirectTo);
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::warning('Failed to record guest access click: ' . $e->getMessage());
    }

    return redirect($redirectTo)->withCookie(cookie('guest_access', '1', 60 * 24 * 30)); // 30 days
})->name('set-guest-access');

//----------------------------------------------------------------------------DASHBOARD------------------------------------------------------------------------------------------------------------
Route::get('/accounts/dashboard','UserDashBoardController@dashboard');

//testing
Route::get('/accounts/dashboardsss','UserDashBoardController@dashboard');

//-------------------------------------------------------PROFILE-------------------------------------
Route::get('/accounts/profile/{user_id}',  ['as' => 'users.edit', 'uses' => 'ProfileController@edit']);
// Route::get('/accounts/profile/{user_id}','UserDashBoardController@show_user_profile'); //Bookmarks page.........shows all list of bookmarks
Route::patch('profile/{user}/update',  ['as' => 'users.update', 'uses' => 'ProfileController@update']);

//------------------------------------------------------MANAGE ACCOUNTS-------------------------------------
Route::get('/accounts/manage-password', 'ChangePasswordController@index');
Route::post('/accounts/manage-password', 'ChangePasswordController@store')->name('change.password');

// -----------------------------------------------------BOOKMARKS-------------------------------------
Route::post('/bookmarks/toggle', 'UserDashBoardController@toggle_bookmark')->name('bookmarks.toggle');
Route::get('/bookmarks/check', 'UserDashBoardController@check_bookmarks')->name('bookmarks.check');
Route::get('/bookmarks/content/{id}', 'UserDashBoardController@get_bookmark_content')->name('bookmarks.content');
Route::delete('/bookmarks/{id}', 'UserDashBoardController@destroy_bookmark')->name('bookmarks.destroy');
Route::get('/accounts/bookmarks/{user_id}', 'UserDashBoardController@show_user_bookmarks')->name('accounts.bookmarks');

// -----------------------------------------------------DOWNLOADS-------------------------------------
Route::get('/section_downloads/{act}/{sections}/{section_id}/{user_name}/{user_id}/{user_section}/{group}/{act_id}','DownloadsController@save_download_section'); //To Download from section
Route::get('/acts-downloads/{act_title}/{user_name}/{user_id}/{act_group}/{act_id}/{user_title}','DownloadsController@save_download_act'); //To Download from section
Route::get('/accounts/downloads/{user_id}','DownloadsController@show_user_downloads'); //Download page.........shows all list of downloads
Route::resource('/downloads', 'DownloadsController'); //To delete a record of bookmark

// -----------------------------------------------------NOTES-------------------------------------
Route::post('/notes/save','UserDashBoardController@save_note'); //AJAX save note
Route::post('/notes','UserDashBoardController@save_note'); //AJAX save note alias
Route::get('/notes/document','UserDashBoardController@get_document_notes'); //AJAX get notes for current document
Route::get('/notes/content/{id}','UserDashBoardController@get_note_content')->name('notes.content');
Route::get('/accounts/notes/{user_id}','UserDashBoardController@show_user_notes'); //Dashboard notes page
Route::patch('/notes/{id}','UserDashBoardController@update_note'); //AJAX update note
Route::delete('/notes/{id}','UserDashBoardController@delete_note'); //AJAX delete note
Route::get('/notes/download-all/pdf','UserDashBoardController@download_all_notes_pdf')->name('notes.download_all.pdf');
Route::get('/notes/download-all/word','UserDashBoardController@download_all_notes_word')->name('notes.download_all.word');
Route::get('/notes/{id}/download/pdf','UserDashBoardController@download_note_pdf')->name('notes.download.pdf');
Route::get('/notes/{id}/download/word','UserDashBoardController@download_note_word')->name('notes.download.word');

// -----------------------------------------------------SEARCH HISTORY-------------------------------------
Route::middleware(['auth'])->group(function () {
    Route::get('/accounts/search-history', 'SearchHistoryController@index')->name('accounts.search_history');
    Route::get('/accounts/search-history/export', 'SearchHistoryController@exportCsv')->name('accounts.search_history.export');
    Route::delete('/accounts/search-history/bulk', 'SearchHistoryController@bulkDestroy')->name('accounts.search_history.bulk_delete');
    Route::delete('/accounts/search-history/clear', 'SearchHistoryController@clearAll')->name('accounts.search_history.clear');
    Route::post('/accounts/search-history/{id}/pin', 'SearchHistoryController@togglePin')->name('accounts.search_history.pin');
    Route::delete('/accounts/search-history/{id}', 'SearchHistoryController@destroy')->name('accounts.search_history.destroy');
    Route::post('/accounts/report-concern', 'PlatformConcernController@store')->name('accounts.report_concern');
});

//-------------------------------------------------------SUBSCRIPTION-------------------------------------
Route::get('/subscription','UserDashBoardController@subscription_index')->name('subscription.index');
// Route::get('/process/subscription/{subscription}/check/{user_id}', 'UserDashBoardController@process')->name('process');
Route::get('/process/{subscription}', 'UserDashBoardController@process')->name('process');
Route::get('/accounts/subscription/{subscription}','UserDashBoardController@show_user_subscriptions');

// Alexpay Payment Routes
Route::post('/alexpay/pay/{subscription}', 'AlexpayPaymentController@initiatePayment')->name('alexpay.pay');
Route::get('/alexpay/callback/{subscription}', 'AlexpayPaymentController@handleCallback')->name('alexpay.callback');

//-------------------------------------------------------TEAM COLLABORATION & SHARED WORKSPACE------------
Route::get('/team', 'TeamController@index')->name('team.index');
Route::get('/team/invite', 'TeamController@invitePage')->name('team.invite.index');
Route::post('/team/invite', 'TeamController@invite')->name('team.invite');
Route::post('/team/invites/{id}/resend', 'TeamController@resendInvite')->name('team.invite.resend');
Route::delete('/team/members/{id}', 'TeamController@removeMember')->name('team.member.remove');
Route::get('/team/join/{token}', 'TeamController@acceptInvite')->name('team.join');
Route::post('/team/billing/request', 'TeamController@requestBillingPlan')->name('team.billing.request');
Route::post('/team/members/{id}/toggle-billing', 'TeamController@toggleBillingPermission')->name('team.member.toggle_billing');
Route::post('/team/members/{id}/respond-billing-request', 'TeamController@respondBillingRequest')->name('team.member.respond_billing_request');

// Note Collaborative Comments
Route::post('/notes/{id}/comments', 'UserDashBoardController@add_note_comment')->name('notes.comment.add');

//---------------------------------------------------------------------------END OF DASHBOARD---------------------------------------------------------------------------------------------------

//---------------------------------------------------------------------------SEARCH ENGINE------------------------------------------------------------------------------------------------------
//Search for Main Home Page
Route::get('main_home_search','HomeSearchController@main_home_search');
Route::get('search-history','HomeSearchController@searchHistory');
Route::get('search-autocomplete','HomeSearchController@autocomplete');
Route::delete('search-history/{id}','HomeSearchController@deleteSearchHistory');
Route::delete('search-history','HomeSearchController@clearSearchHistory');

//Search for Constitution
Route::get('search_ghana_constitution','ConstitutionGhanaSearchController@index_search');//for ghana
Route::get('search_ghana_amended_constitution','ConstitutionGhanaAmendedSearchController@index_search_amendment');//for ghana_amended
Route::get('all_constitution_index_search','ConstitutionCountriesSearchController@countries_index_search');//for countries
Route::get('africa_constitution_index_search','ConstitutionCountriesSearchController@africa_index_search');//for ghana
Route::get('asia_constitution_index_search','ConstitutionCountriesSearchController@asia_index_search');//for ghana
Route::get('europe_constitution_index_search','ConstitutionCountriesSearchController@europe_index_search');//for ghana
Route::get('north_america_constitution_index_search','ConstitutionCountriesSearchController@north_america_index_search');//for ghana
Route::get('south_america_constitution_index_search','ConstitutionCountriesSearchController@south_america_index_search');//for ghana

//Search for the Pre 4th Republic
Route::get('pre_4th_index_search','PreSearchController@pre_index_search');
Route::get('first_republic_index_search','PreSearchController@first_rep_index_search');
Route::get('second_republic_index_search','PreSearchController@second_rep_index_search');
Route::get('third_republic_index_search','PreSearchController@third_rep_index_search');
Route::get('nlc_decree_index_search','PreSearchController@nlc_decree_index_search');
Route::get('nrc_decree_index_search','PreSearchController@nrc_decree_index_search');
Route::get('smc_decree_index_search','PreSearchController@smc_decree_index_search');
Route::get('afrc_decree_index_search','PreSearchController@afrc_decree_index_search');
Route::get('pndc_law_index_search','PreSearchController@pndc_law_index_search');


//Search for 4th Republic
Route::get('post_index_search','PostSearchController@all_posts_search');//main search at the top
Route::get('acts_of_parliament_index_search','PostSearchController@only_acts_of_parliament_search');//main search at the top
Route::get('only_regulations_index_search','PostSearchController@only_regulations_index_search');//main search at the top
Route::get('constitutional_instruments_index_search','PostSearchController@only_constitutional_intruments_search');//main search at the top
Route::get('executive_instruments_index_search','PostSearchController@only_executive_intruments_search');//main search at the top

Route::get('only_amendments_index_search','PostSearchController@only_amendments_index_search');//main search at the top

Route::get('/acts-of-parliament-act-search/{title}/{id}','PostSearchController@acts_of_parliament_act_search');//search within an act
Route::get('/constitutional-instrument-act-search/{title}/{id}','PostSearchController@constitutional_instruments_act_search');//search within an act
Route::get('/executive-instrument-act-search/{title}/{id}','PostSearchController@executive_instruments_act_search');//search within an act

Route::get('/Search/Next/{query}/fetch_data','PostSearchController@acts_ajax_display');//pagination

//Search for Case Laws
Route::get('cases_index_search','CasesSearchController@cases_index_search');
Route::get('supreme_court_index_search','CasesSearchController@supreme_court_index_search');
Route::get('court_of_appeal_index_search','CasesSearchController@court_of_appeal_index_search');
Route::get('high_court_index_search','CasesSearchController@high_court_index_search');

//-------------------------------------------------------------------------------END OF SEARCH ENGINE-----------------------------------------------------------------------------------------------

// Route::get('/acts/search/{key}','SearchController@keyword_search');
Route::view('/scan', 'scan');


//-------------------------------------------------------------------------------CONSTITUTION-----------------------------------------------------------------------------------------------
    //All Countries Constitution
    Route::get('/constitution/all_countries','ConstitutionController@all_countries_constitution');//display all countries constitution
    Route::get('/constitution/ajax-data','ConstitutionController@constitution_ajax_data'); //AJAX JSON data for tab switching
        Route::get('/constitution/filter/{year}/{country}','ConstitutionController@all_countries_constitution_filter'); //all constitution filtering
        Route::get('/constitution/1/{continent}/{country}/{id}','ConstitutionController@display_country_constitution');
        Route::get('/constitution/print/content/{id}','ConstitutionController@print_constitution_content');//display plain act content
        Route::get('/constitution/plain/content/{id}','ConstitutionController@plain_constitution_content');//display plain act content
        Route::get('/constitution/pdf/content/{title}/{id}','ConstitutionController@pdf_constitution_content');//display plain act content


        //AFRICA
        Route::get('/constitution/all-countries/1/{continent}','ConstitutionController@africa_constitution');
            Route::get('/constitution/1/africa/filter/{year}/{country}','ConstitutionController@africa_constitution_filter'); //africa filtering

        //ASIA
        Route::get('/constitution/all-countries/2/{continent}','ConstitutionController@asia_constitution');
            Route::get('/constitution/2/asia/filter/{year}/{country}','ConstitutionController@asia_constitution_filter'); //asia filtering

        //EUROPE
        Route::get('/constitution/all-countries/3/{continent}','ConstitutionController@europe_constitution');
            Route::get('/constitution/3/europe/filter/{year}/{country}','ConstitutionController@europe_constitution_filter'); //europe filtering

        //NORTH AMERICA
        Route::get('/constitution/all-countries/4/{continent}','ConstitutionController@north_america_constitution');
            Route::get('/constitution/4/north_america/filter/{year}/{country}','ConstitutionController@north_america_constitution_filter'); //north-america filtering

        //SOUTH AMERICA
        Route::get('/constitution/all-countries/5/{continent}','ConstitutionController@south_america_constitution');
            Route::get('/constitution/5/south_america/filter/{year}/{country}','ConstitutionController@south_america_constitution_filter'); //south-america filtering

    // Ghana Constitution
    Route::get('/constitution/Republic/Ghana/{id}', 'ConstitutionController@ghana_constitution_table');
        Route::get('/constitution/Republic/constitution_preamble/{id}','ConstitutionController@ghana_constitution_preamble');
        Route::get('/constitution/Republic/constitution_content/{id}','ConstitutionController@ghana_constitution_content');
        Route::get('/constitution/Republic/plain_content/{id}','ConstitutionController@ghana_constitution_content_plain_view');
        Route::get('/constitution/Republic/expanded_view/{id}','ConstitutionController@ghana_expanded_view');
        Route::get('/constitution/Republic/plain_view/{id}','ConstitutionController@ghana_plain_view');

        Route::get('/constitution/Republic/print_preamble_content/{id}','ConstitutionController@print_preamble_content');//display plain act content
        Route::get('/constitution/Republic/print_article_content/{id}','ConstitutionController@print_article_content');//display plain act content
        Route::get('/constitution/Republic/{group}/{title}/print_view/{id}','ConstitutionController@print_expanded_article_content');//display in print view

        Route::get('/constitution/Republic/plain_preamble_content/{id}','ConstitutionController@plain_preamble_content');//display plain act content
        Route::get('/constitution/Republic/plain_article_content/{id}','ConstitutionController@plain_article_content');//display plain act content
        Route::get('/constitution/Republic/{group}/{title}/plain_view/{id}','ConstitutionController@plain_expanded_article_content');//display in print view

        Route::get('/constitution/Republic/pdf_preamble_content/{title}/{id}','ConstitutionController@pdf_preamble_content');//display plain act content
        Route::get('/constitution/Republic/pdf_article_content/{title}/{id}','ConstitutionController@pdf_article_content');//display plain act content
        Route::get('/constitution/Republic/{group}/{title}/pdf_view/{id}','ConstitutionController@pdf_expanded_article_content');//display in print view


    // Ghana Constitution(Amended)
    Route::get('/constitution_amended/Republic/Ghana/{id}', 'ConstitutionController@ghana_constitution_table_amended');
    Route::get('/constitution_amended/Republic/constitution_preamble/{id}','ConstitutionController@ghana_constitution_preamble_amended');
    Route::get('/constitution_amended/Republic/constitution_content/{id}','ConstitutionController@ghana_constitution_content_amended');
    Route::get('/constitution_amended/Republic/expanded_view/{id}','ConstitutionController@ghana_expanded_view_amended');

        Route::get('/constitution_amended/Republic/print_preamble_content/{id}','ConstitutionController@print_preamble_content_amended');//display plain act content
        Route::get('/constitution_amended/Republic/print_article_content/{id}','ConstitutionController@print_article_content_amended');//display plain act content
        Route::get('/constitution_amended/Republic/print/expanded_content/{group}/{title}/{id}','ConstitutionController@print_expanded_article_content_amended');//display in print view


        Route::get('/constitution_amended/Republic/plain_preamble_content/{id}','ConstitutionController@plain_preamble_content_amended');//display plain act content
        Route::get('/constitution_amended/Republic/plain_article_content/{id}','ConstitutionController@plain_article_content_amended');//display plain act content
        Route::get('/constitution_amended/Republic/plain/expanded_content/{group}/{title}/{id}','ConstitutionController@plain_expanded_article_content_amended');//display in print view

        Route::get('/constitution_amended/Republic/pdf_preamble_content/{title}/{id}','ConstitutionController@pdf_preamble_content_amended');//display plain act content
        Route::get('/constitution_amended/Republic/pdf_article_content/{title}/{id}','ConstitutionController@pdf_article_content_amended');//display plain act content
        Route::get('/constitution_amended/Republic/pdf/expanded_content/{group}/{title}/{id}','ConstitutionController@pdf_expanded_article_content_amended');//display in print view

//------------------------------------------------------------------------------------END OF CONSTITUTION------------------------------------------------------------------------------------

//------------------------------------------------------------------------------------PRE_1992_LEGISLATION------------------------------------------------------------------------------------

Route::get('/existing-laws','Pre1992Controller@index');//display all acts
Route::get('/pre-1992-legislation', function() { return redirect('/existing-laws', 301); });
Route::get('/pre_1992_legislation/all_pre_1992_acts/{id}', function($id) {
    if ($id && $id > 0) {
        $act = \App\Pre1992LegislationAct::find($id);
        if ($act) {
            return redirect('/existing-laws/' . rawurlencode($act->pre_1992_group) . '/' . rawurlencode($act->title) . '/' . $act->id);
        }
    }
    return redirect('/existing-laws');
});

foreach (['existing-laws', 'existing-law', 'existing_laws', 'pre_1992_legislation'] as $prefix) {
    Route::get('/'.$prefix.'/ajax-data','Pre1992Controller@pre1992_ajax_data');
    Route::get('/'.$prefix.'/filter/{year}/{category}','Pre1992Controller@all_pre_1992_legislation_filter');
    Route::get('/'.$prefix.'/{group}/{title}/{id}','Pre1992Controller@pre_1992_legislation_table_of_content');
    Route::get('/'.$prefix.'/preamble/{id}','Pre1992Controller@pre_1992_legislation_preamble');
    Route::get('/'.$prefix.'/content/{id}','Pre1992Controller@pre_1992_legislation_content');
    Route::get('/'.$prefix.'/1/{group}/{title}/expanded-view/{id}','Pre1992Controller@expanded_view');

    Route::get('/'.$prefix.'/print_preamble_content/{id}','Pre1992Controller@pre_1992_legislation_print_preamble_content');
    Route::get('/'.$prefix.'/print_section_content/{id}','Pre1992Controller@pre_1992_legislation_print_content');
    Route::get('/'.$prefix.'/1/{group}/{title}/print_view/{id}','Pre1992Controller@pre_1992_legislation_print_expanded_content');

    Route::get('/'.$prefix.'/plain_preamble_content/{id}','Pre1992Controller@pre_1992_legislation_plain_preamble_content');
    Route::get('/'.$prefix.'/plain/content/{title}/{id}','Pre1992Controller@pre_1992_legislation_plain_content');
    Route::get('/'.$prefix.'/1/{group}/{title}/plain_view/{id}','Pre1992Controller@pre_1992_legislation_plain_expanded_content');

    Route::get('/'.$prefix.'/pdf/preamble_content/{title}/{id}','Pre1992Controller@pre_1992_legislation_pdf_preamble_content');
    Route::get('/'.$prefix.'/pdf/content/{title}/{id}','Pre1992Controller@pre_1992_legislation_pdf_content');
    Route::get('/'.$prefix.'/1/{group}/{title}/pdf_view/{id}','Pre1992Controller@pre_1992_legislation_pdf_expanded_content');

    Route::get('/'.$prefix.'/1/{group}','Pre1992Controller@first_republic');
    Route::get('/'.$prefix.'/1/filter/{year}/{category}','Pre1992Controller@first_republic_filter');

    Route::get('/'.$prefix.'/2/{group}','Pre1992Controller@second_republic');
    Route::get('/'.$prefix.'/2/filter/{year}/{category}','Pre1992Controller@second_republic_filter');

    Route::get('/'.$prefix.'/3/{group}','Pre1992Controller@third_republic');
    Route::get('/'.$prefix.'/3/filter/{year}/{category}','Pre1992Controller@third_republic_filter');

    Route::get('/'.$prefix.'/4/{group}','Pre1992Controller@pndc_law');
    Route::get('/'.$prefix.'/4/filter/{year}/{category}','Pre1992Controller@pndc_law_filter');

    Route::get('/'.$prefix.'/5/{group}','Pre1992Controller@nlc_decree');
    Route::get('/'.$prefix.'/5/filter/{year}/{category}','Pre1992Controller@nlc_decree_filter');

    Route::get('/'.$prefix.'/6/{group}','Pre1992Controller@nrc_decree');
    Route::get('/'.$prefix.'/6/filter/{year}/{category}','Pre1992Controller@nrc_decree_filter');

    Route::get('/'.$prefix.'/7/{group}','Pre1992Controller@smc_decree');
    Route::get('/'.$prefix.'/7/filter/{year}/{category}','Pre1992Controller@smc_decree_filter');

    Route::get('/'.$prefix.'/8/{group}','Pre1992Controller@afrc_decree');
}
        // Route::get('/pre_1992_legislation/7/filter/{year}/{category}','Pre1992Controller@smc_decree_filter'); //smc filtering

//----------------------------------------------------------------------------END OF PRE-1992-LEGISLATION------------------------------------------------------------------------------------

//-----------------------------------------------------------------------------CONSTITUTIONAL INSTRUMENTS-------------------------------------------------------------------------------------
//-----------------------------------------------------------------------------NEW LAWS (POST 1992)-------------------------------------------------------------------------------------
Route::get('/new-laws','Post1992Controller@index');//display all acts
Route::get('/post-1992-legislation', function() { return redirect('/new-laws', 301); });
Route::get('/post_1992_legislation', function() { return redirect('/new-laws', 301); });

foreach (['new-laws', 'new_laws', 'new-law', 'post-1992-legislation', 'post_1992_legislation'] as $prefix) {
    // CONSTITUTIONAL INSTRUMENTS
    Route::get('/'.$prefix.'/Constitutional-Intruments','ConstitutionalActController@only_constitutional_acts');
    Route::get('/'.$prefix.'/constitutional-acts-table-of-content/{group}/{title}/{id}','ConstitutionalActController@table_of_content');
    Route::get('/'.$prefix.'/constitutional-acts/preamble/{id}','ConstitutionalActController@preamble_content');
    Route::get('/'.$prefix.'/constitutional-acts/content/{id}','ConstitutionalActController@section_content');
    Route::get('/'.$prefix.'/constitutional-acts/expanded-view/{group}/{title}/{id}','ConstitutionalActController@expanded_view');
    Route::get('/'.$prefix.'/constitutional-acts/plain-view-full-act-content/{group}/{title}/{id}','ConstitutionalActController@plain_view');
    Route::get('/'.$prefix.'/constitutional-acts/print_preamble_content/{id}','ConstitutionalActController@print_preamble_content');
    Route::get('/'.$prefix.'/constitutional-acts/print_section_content/{id}','ConstitutionalActController@print_content');
    Route::get('/'.$prefix.'/constitutional-acts/print_view/{group}/{title}/{id}','ConstitutionalActController@print_full_act');
    Route::get('/'.$prefix.'/constitutional-acts/pdf_preamble_content/{title}/{id}','ConstitutionalActController@pdf_preamble_content');
    Route::get('/'.$prefix.'/constitutional-acts/pdf-section-content/{title}/{id}','ConstitutionalActController@pdf_section_content');
    Route::get('/'.$prefix.'/constitutional-acts/pdf-full-act-content/{group}/{title}/{id}','ConstitutionalActController@pdf_full_act_content');

    // EXECUTIVE INSTRUMENTS
    Route::get('/'.$prefix.'/Executive-Intruments','ExecutiveActController@only_executive_acts');
    Route::get('/'.$prefix.'/executive-acts-table-of-content/{group}/{title}/{id}','ExecutiveActController@table_of_content');
    Route::get('/'.$prefix.'/executive-acts/preamble/{id}','ExecutiveActController@preamble_content');
    Route::get('/'.$prefix.'/executive-acts/content/{id}','ExecutiveActController@section_content');
    Route::get('/'.$prefix.'/executive-acts/expanded-view/{group}/{title}/{id}','ExecutiveActController@expanded_view');
    Route::get('/'.$prefix.'/executive-acts/plain-view-full-act-content/{group}/{title}/{id}','ExecutiveActController@plain_view');
    Route::get('/'.$prefix.'/executive-acts/print_preamble_content/{id}','ExecutiveActController@print_preamble_content');
    Route::get('/'.$prefix.'/executive-acts/print_section_content/{id}','ExecutiveActController@print_content');
    Route::get('/'.$prefix.'/executive-acts/print_view/{group}/{title}/{id}','ExecutiveActController@print_full_act');
    Route::get('/'.$prefix.'/executive-acts/pdf_preamble_content/{title}/{id}','ExecutiveActController@pdf_preamble_content');
    Route::get('/'.$prefix.'/executive-acts/pdf-section-content/{title}/{id}','ExecutiveActController@pdf_section_content');
    Route::get('/'.$prefix.'/executive-acts/pdf-full-act-content/{group}/{title}/{id}','ExecutiveActController@pdf_full_act_content');

Route::get('/post_1992_legislation/all_post_1992_acts/{id}', function($id) {
    if ($id && $id > 0) {
        $act = \App\Post1992Act::find($id);
        if ($act) {
            $group = !empty($act->post_group) ? $act->post_group : 'Acts of Parliament';
            return redirect('/new-laws/table-of-content/' . rawurlencode($group) . '/' . rawurlencode($act->title) . '/' . $act->id);
        }
    }
    return redirect('/all-new-laws/acts-of-parliament');
});

    // POST 1992 CORE
    Route::get('/'.$prefix.'/ajax-data','Post1992Controller@post1992_ajax_data');
    Route::get('/'.$prefix.'/filter/{year}/{category}','Post1992Controller@all_post_1992_legislation_filter');
    Route::get('/'.$prefix.'/preamble/{id}','Post1992Controller@post_1992_legislation_preamble');
    Route::get('/'.$prefix.'/content/{id}','Post1992Controller@post_1992_legislation_content');
    Route::get('/'.$prefix.'/plain-content/{id}','Post1992Controller@post_1992_legislation_p_pre_next_content');
    Route::get('/'.$prefix.'/plain-content/{title}/{content_id}','Post1992Controller@post_1992_legislation_plain_content');
    Route::get('/'.$prefix.'/plain_preamble_content/{id}','Post1992Controller@post_1992_legislation_plain_preamble_content');
    Route::get('/'.$prefix.'/1/{group}/{title}/expanded-view/{id}','Post1992Controller@expanded_view');
    Route::get('/'.$prefix.'/pdf-content/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_content');
    Route::get('/'.$prefix.'/pdf_preamble_content/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_preamble_content');
    Route::get('/'.$prefix.'/print_section_content/{id}','Post1992Controller@post_1992_legislation_print_content');
    Route::get('/'.$prefix.'/print_preamble_content/{id}','Post1992Controller@post_1992_legislation_print_preamble_content');
    Route::get('/'.$prefix.'/1/{group}/{title}/plain_view/{id}','Post1992Controller@plain_view');
    Route::get('/'.$prefix.'/1/{group}/{title}/pdf-view/{id}','Post1992Controller@pdf_view');
    Route::get('/'.$prefix.'/1/{group}/{title}/print_view/{id}','Post1992Controller@print_view');
    Route::get('/'.$prefix.'/table-of-content/{act_group}/{title}/{id}','Post1992Controller@post_1992_legislation_table_of_content');

    // ACTS OF PARLIAMENT
    Route::get('/'.$prefix.'/1/{group}','Post1992Controller@acts_of_parliament_tab');
    Route::get('/'.$prefix.'/1/filter/{year}/{category}','Post1992Controller@acts_of_parliament_filter');

    // AMENDMENTS
    Route::get('/'.$prefix.'/amended_acts_table_of_content/{category}/{title}/{id}','Post1992Controller@amended_acts_display_table_of_content');
    Route::get('/'.$prefix.'/amended_acts/preamble/{id}','Post1992Controller@amended_acts_preamble');
    Route::get('/'.$prefix.'/amended_acts/content/{id}','Post1992Controller@amended_acts_content');
    Route::get('/'.$prefix.'/amended_acts/expanded_view/{category}/{title}/{id}','Post1992Controller@amended_act_expanded_view');
    Route::get('/'.$prefix.'/only-amendments','Post1992Controller@only_amendments_acts_tab');

    Route::get('/'.$prefix.'/print_regulation_amends_act/preamble_content/{id}','Post1992Controller@post_1992_legislation_print_regulation_amends_act_preamble_content');
    Route::get('/'.$prefix.'/print_regulation_amends_act/content_section/{id}','Post1992Controller@post_1992_legislation_print_regulation_amends_act_content_section');
    Route::get('/'.$prefix.'/print_expanded_regulation_amended_act/content/{category}/{title}/{id}','Post1992Controller@post_1992_legislation_print_expanded_regulation_amended_act_content');

    Route::get('/'.$prefix.'/plain_regulation_amends_act/preamble_content/{id}','Post1992Controller@post_1992_legislation_plain_regulation_amends_act_preamble_content');
    Route::get('/'.$prefix.'/plain_regulation_amends_act/content_section/{id}','Post1992Controller@post_1992_legislation_plain_regulation_amends_act_content_section');
    Route::get('/'.$prefix.'/plain_expanded_regulation_amended_act/content/{category}/{title}/{id}','Post1992Controller@post_1992_legislation_plain_expanded_regulation_amended_act_content');

    Route::get('/'.$prefix.'/pdf/regulation_amends_act/preamble_content/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_regulation_amends_act_preamble_content');
    Route::get('/'.$prefix.'/pdf/regulation_amends_act/content_section/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_regulation_amends_act_content_section');
    Route::get('/'.$prefix.'/pdf_expanded_regulation_amended_act/content/{category}/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_expanded_regulation_amended_act_content');

    Route::get('/'.$prefix.'/print_amended_act/preamble_content/{id}','Post1992Controller@post_1992_legislation_print_amended_act_preamble_content');
    Route::get('/'.$prefix.'/print_amended_act/content_section/{id}','Post1992Controller@post_1992_legislation_print_amended_act_content_section');
    Route::get('/'.$prefix.'/print_expanded_amended_act/content/{category}/{title}/{id}','Post1992Controller@post_1992_legislation_print_expanded_amended_act_content');

    Route::get('/'.$prefix.'/plain_amended_act/preamble_content/{id}','Post1992Controller@post_1992_legislation_plain_amended_act_preamble_content');
    Route::get('/'.$prefix.'/plain_amended_act/content_section/{id}','Post1992Controller@post_1992_legislation_plain_amended_act_content_section');
    Route::get('/'.$prefix.'/plain_expanded_amended_act/content/{category}/{title}/{id}','Post1992Controller@post_1992_legislation_plain_expanded_amended_act_content');

    Route::get('/'.$prefix.'/pdf/amended_act/preamble_content/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_amended_act_preamble_content');
    Route::get('/'.$prefix.'/pdf/amended_act/content_section/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_amended_act_content_section');
    Route::get('/'.$prefix.'/pdf_expanded_amended_act/content/{category}/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_expanded_amended_act_content');

    // REGULATIONS
    Route::get('/'.$prefix.'/regulation_acts_table_of_content/{group}/{title}/{id}','Post1992Controller@regulation_acts_display_table_of_content');
    Route::get('/'.$prefix.'/regulation/preamble/{id}','Post1992Controller@regulation_acts_preamble');
    Route::get('/'.$prefix.'/regulation_act/content/{id}','Post1992Controller@regulation_acts_content');
    Route::get('/'.$prefix.'/regulation/expanded_view/{category}/{title}/{id}','Post1992Controller@regulation_act_expanded_view');
    Route::get('/'.$prefix.'/only-regulations','Post1992Controller@only_regulations_acts_tab');

    Route::get('/'.$prefix.'/print/regulation/preamble/{id}','Post1992Controller@post_1992_legislation_print_regulation_preamble');
    Route::get('/'.$prefix.'/print/regulation/content_section/{id}','Post1992Controller@post_1992_legislation_print_regulation_content_section');
    Route::get('/'.$prefix.'/print/regulation/expanded/{category}/{title}/{id}','Post1992Controller@post_1992_legislation_print_regulation_expanded');

    Route::get('/'.$prefix.'/plain/regulation/preamble/{id}','Post1992Controller@post_1992_legislation_plain_regulation_preamble');
    Route::get('/'.$prefix.'/plain/regulation/content_section/{id}','Post1992Controller@post_1992_legislation_plain_regulation_content_section');
    Route::get('/'.$prefix.'/plain/regulation/expanded/{category}/{title}/{id}','Post1992Controller@post_1992_legislation_plain_regulation_expanded');

    Route::get('/'.$prefix.'/pdf/regulation/preamble/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_regulation_preamble');
    Route::get('/'.$prefix.'/pdf/regulation/content_section/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_regulation_content_section');
    Route::get('/'.$prefix.'/pdf/regulation/expanded/{group}/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_regulation_expanded');

    // AMENDMENTS UNDER AN ACT
    Route::get('/'.$prefix.'/{group}/all_amended_acts/{title}/{id}','Post1992Controller@all_amendedments_for_an_acts');
    Route::get('/'.$prefix.'/amended_act_table_of_content/{category}/{title}/{id}','Post1992Controller@amended_act_table_of_content');
    Route::get('/'.$prefix.'/amended_preamble/{id}','Post1992Controller@amended_act_preamble');
    Route::get('/'.$prefix.'/amended_act_content/{id}','Post1992Controller@amended_act_content');
    Route::get('/'.$prefix.'/display_amended_sections/{title}','Post1992Controller@display_amended_sections_container');
    Route::get('/'.$prefix.'/print_amended/preamble_content/{id}','Post1992Controller@post_1992_legislation_print_amended_preamble_content');
    Route::get('/'.$prefix.'/print_amended/content_section/{id}','Post1992Controller@post_1992_legislation_print_amended_content_section');
    Route::get('/'.$prefix.'/plain_amended/preamble_content/{id}','Post1992Controller@post_1992_legislation_plain_amended_preamble_content');
    Route::get('/'.$prefix.'/plain_amended/content_section/{id}','Post1992Controller@post_1992_legislation_plain_amended_content_section');
    Route::get('/'.$prefix.'/pdf/amended_preamble_content/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_amended_preamble_content');
    Route::get('/'.$prefix.'/pdf/amended_content_section/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_amended_content_section');

    // AMENDMENTS UNDER A REGULATION
    Route::get('/'.$prefix.'/{category}/all_amended_regulation_acts/{title}/{id}','Post1992Controller@all_amendedments_for_a_regulation');
    Route::get('/'.$prefix.'/amended_regulation_act_table_of_content/{category}/{title}/{id}','Post1992Controller@amended_regulation_act_table_of_content');
    Route::get('/'.$prefix.'/amended_regulation_preamble/{id}','Post1992Controller@amended_regulation_act_preamble');
    Route::get('/'.$prefix.'/amended_act_regulation_content/{id}','Post1992Controller@amended_act_regulation_content');
    Route::get('/'.$prefix.'/display_amended_regulation_sections/{title}','Post1992Controller@display_amended_regulation_sections_container');
    Route::get('/'.$prefix.'/print_amended_regulation_act/preamble_content/{id}','Post1992Controller@post_1992_legislation_print_amended_regulation_act_preamble_content');
    Route::get('/'.$prefix.'/print_amended_regulation_act/content_section/{id}','Post1992Controller@post_1992_legislation_print_amended_regulation_act_content_section');
    Route::get('/'.$prefix.'/plain_amended_regulation_act/preamble_content/{id}','Post1992Controller@post_1992_legislation_plain_amended_regulation_act_preamble_content');
    Route::get('/'.$prefix.'/plain_amended_regulation_act/content_section/{id}','Post1992Controller@post_1992_legislation_plain_amended_regulation_act_content_section');
    Route::get('/'.$prefix.'/pdf/amended_regulation_preamble_content/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_amended_regulation_act_preamble_content');
    Route::get('/'.$prefix.'/pdf/amended_regulation_act/content_section/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_amended_regulation_act_content_section');

    // REGULATIONS UNDER AN ACT
    Route::get('/'.$prefix.'/{group}/all_regulations_acts/{title}/{id}','Post1992Controller@all_regulations_for_an_act');
    Route::get('/'.$prefix.'/regulations_table_of_content/{category}/{title}/{id}','Post1992Controller@regulations_table_of_content');
    Route::get('/'.$prefix.'/regulations_preamble/{id}','Post1992Controller@regulations_preamble');
    Route::get('/'.$prefix.'/regulations_content/{id}','Post1992Controller@regulations_content');
    Route::get('/'.$prefix.'/display_regulations_sections/{title}','Post1992Controller@display_regulations_sections_container');
    Route::get('/'.$prefix.'/print_regulation_act/preamble_content/{id}','Post1992Controller@post_1992_legislation_print_regulation_act_preamble_content');
    Route::get('/'.$prefix.'/print_regulation_act/content_section/{id}','Post1992Controller@post_1992_legislation_print_regulation_act_content_section');
    Route::get('/'.$prefix.'/plain_regulation_act/preamble_content/{id}','Post1992Controller@post_1992_legislation_plain_regulation_act_preamble_content');
    Route::get('/'.$prefix.'/plain_regulation_act/content_section/{id}','Post1992Controller@post_1992_legislation_plain_regulation_act_content_section');
    Route::get('/'.$prefix.'/pdf_regulation_act/preamble_content/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_regulation_act_preamble_content');
    Route::get('/'.$prefix.'/pdf_regulation_act/content_section/{title}/{id}','Post1992Controller@post_1992_legislation_pdf_regulation_act_content_section');

    // PDF
    Route::get('/'.$prefix.'/act_pdf/{id}', 'PDFController@post_act_pdf');
}

//-----------------------------------------------------------------------------------END OF POST-1992-LEGISLATION-------------------------------------------------------------------------------

//------------------------------------------------------------------------------------LAW JUDGMENTS--------------------------------------------------------------------------------------------
//Ghana Law Judgement routes
Route::get('/judgement/Ghana','JudgementController@index');
    Route::get('/judgement/ajax-data','JudgementController@judgement_ajax_data'); //AJAX JSON data for tab switching
    Route::get('/judgement/Ghana/filter/{year}/{category}','JudgementController@all_judgment_filter'); //all judgment filtering
    Route::get('/judgement/Ghana/{name}/{id}','JudgementController@all_ghana_court_cases');
    // Route::get('/judgement/Ghana/Case-view/{name}/{id}','JudgementController@all_ghana_court_cases_view');
    Route::get('/judgement/print/simple-preview/{id}','JudgementController@Ghana_all_print_preview');
    Route::get('/judgement/plain/simple-preview/{id}','JudgementController@Ghana_all_plain_view');
    Route::get('/judgement/1/case_law/pdf_view/{title}/{id}','JudgementController@Ghana_all_pdf_view');
    // Route::get('/judgement/pdf_view/{name}/{id}','JudgementController@Ghana_all_pdf_view');

    // Route::get('/judgement/all-cases/{id}','JudgementController@all_ghana_court_cases_view'); //former

    //Supreme Court
    Route::get('/judgement/1/{name}','JudgementController@supreme_court');
    Route::get('/judgement/1/supreme-court/filter/{year}/{category}','JudgementController@supreme_court_filter'); //supreme court filtering
    // Route::get('/judgement/view/1/{name}/{id}','JudgementController@supreme_court_cases');
    // Route::get('/judgement/supreme-court/case/{id}','JudgementController@supreme_court_cases_view'); //do same for the others

    //High Court
    Route::get('/judgement/2/{name}','JudgementController@high_court');
    Route::get('/judgement/2/high-court/filter/{year}/{category}','JudgementController@high_court_filter'); //high court filtering
    // Route::get('/judgement/view/2/{name}/{id}','JudgementController@high_court_cases');
    // Route::get('/judgement/high-court/case/{id}','JudgementController@high_court_cases_view');

    //Court of Appeal
    Route::get('/judgement/3/{name}','JudgementController@court_of_appeal');
    Route::get('/judgement/3/court-of-appeal/filter/{year}/{category}','JudgementController@court_of_appeal_filter'); //court of appeal filtering
    // Route::get('/judgement/view/3/{name}/{id}','JudgementController@court_of_appeal_cases');
    // Route::get('/judgement/court-of-appeal/case/{id}','JudgementController@court_of_appeal_cases_view');

    //Circuit Court
    Route::get('/judgement/4/{name}','JudgementController@circuit_court');
    Route::get('/judgement/4/circuit-court/filter/{year}/{category}','JudgementController@circuit_court_filter'); //circuit court filtering
    // Route::get('/judgement/view/4/{name}/{id}','JudgementController@circuit_court_cases');
    // Route::get('/judgement/circuit-court/case/{id}','JudgementController@circuit_court_cases_view');

    //District Court
    Route::get('/judgement/5/{name}','JudgementController@district_court');
    Route::get('/judgement/5/district-court/filter/{year}/{category}','JudgementController@district_court_filter'); //circuit court filtering
    // Route::get('/judgement/view/5/{name}/{id}','JudgementController@district_court_cases');
    // Route::get('/judgement/district-court/case/{id}','JudgementController@district_court_cases_view');

    //High Court (Tema)
    Route::get('/judgement/6/{name}','JudgementController@high_court_tema');
    // Route::get('/judgement/6/district-court/filter/{year}/{category}','JudgementController@district_court_filter'); //circuit court filtering
    // Route::get('/judgement/view/6/{name}/{id}','JudgementController@high_court_tema_cases');




// All Foreign Law Judgement routes
Route::get('/judgement/all-countries','JudgementController@all_countries_laws');
    Route::get('/judgement/Foreign/filter/{year}/{country}','JudgementController@all_foreign_judgment_filter'); //all judgment filtering
    Route::get('/judgement/{country}/{id}','JudgementController@all_countries_court_case');
    Route::get('/judgement/Case-view/{country}/{id}','JudgementController@all_countries_court_cases_view');
    Route::get('/judgement/print_preview/foreign/{id}','JudgementController@Foreign_all_print_preview');
    Route::get('/judgement/plain_view/foreign/{id}','JudgementController@Foreign_all_plain_preview');
    Route::get('/judgement/pdf_view/foreign/{country}/{id}','JudgementController@Foreign_all_pdf_preview');

    //Africa Law Judgements
    Route::get('/judgement/all-countries/1/{name}','JudgementController@africa_court');
    Route::get('/judgement/1/africa-court/filter/{year}/{country}','JudgementController@africa_court_filter'); //africa court filtering
    Route::get('/judgement/all-countries/1/{name}/{id}','JudgementController@africa_court_cases');

    //Asia Law Judgements
    Route::get('/judgement/all-countries/2/{name}','JudgementController@asia_court');
    Route::get('/judgement/2/asia-court/filter/{year}/{country}','JudgementController@asia_court_filter'); //asia court filtering
    Route::get('/judgement/all-countries/2/{name}/{id}','JudgementController@asia_court_cases');

    //Europe Law Judgements
    Route::get('/judgement/all-countries/3/{name}','JudgementController@europe_court');
    Route::get('/judgement/3/europe-court/filter/{year}/{country}','JudgementController@europe_court_filter'); //europe court filtering
    Route::get('/judgement/all-countries/3/{name}/{id}','JudgementController@europe_court_cases');

    //North America Law Judgements
    Route::get('/judgement/all-countries/4/{name}','JudgementController@north_america_court');
    Route::get('/judgement/4/north-america-court/filter/{year}/{country}','JudgementController@north_america_court_filter'); //north-america court filtering
    Route::get('/judgement/all-countries/4/{name}/{id}','JudgementController@north_america_court_cases');

    //South America Law Judgements
    Route::get('/judgement/all-countries/5/{name}','JudgementController@south_america_court');
    Route::get('/judgement/5/south-america-court/filter/{year}/{country}','JudgementController@south_america_court_filter'); //south-america court filtering
    Route::get('/judgement/all-countries/5/{name}/{id}','JudgementController@south_america_court_cases');


//---------------------------------------------------------------------------------END OF LAW JUDGEMENT-----------------------------------------------------------------------------------------

//----------------------------------------------------------------------------------NEWS--------------------------------------------------------------------------------------------------------
Route::get('/News/{category}/{id}','NewsController@news_index');//display homepage of Ghana News
Route::get('/News/Next/{category}/fetch_data','NewsController@news_ajax_display');//display homepage of Ghana News
Route::get('/News/{category}/{title}/{id}','NewsController@news_content');//display homepage of Ghana News
Route::post('/news/launch-invitation', 'NewsController@storeLaunchInvitation')->name('news.launch-invitation');
Route::post('/news/subscribe-digest', 'NewsController@subscribeDigest')->name('news.subscribe-digest');

//------------------------------------------------------------------------------------END OF NEWS----------------------------------------------------------------------------------------------


//FOOTER
Route::get('/caption/{caption_name}/{id}','Post1992Controller@footer_content');




Route::get('register/check-duplicate', 'Auth\RegisterController@checkDuplicate')
    ->middleware('throttle:check-duplicate')
    ->name('register.check-duplicate');
Route::post('complaints/submit', 'ComplaintController@store')->name('complaints.store');
Auth::routes(['verify' => true, 'register' => false]);
Route::get('register', 'Auth\RegisterController@showRegistrationForm')->name('register');
Route::post('register', 'Auth\RegisterController@register')->middleware('throttle:register');

Route::get('/home', 'HomeController@index')->name('home');

// Demo mode routes (authenticated, not yet verified)
Route::middleware('auth')->group(function () {
    Route::get('/register/choose-plan', 'DemoController@choosePlan')->name('register.choose-plan');
    Route::match(['get', 'post'], '/register/activate-demo', 'DemoController@activateDemo')->name('register.activate-demo');
});

// CUSTOM ADMIN DASHBOARD ROUTES
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'admin']], function () {
    Route::get('/', 'Admin\DashboardController@index')->name('admin.dashboard');
    
    // Notifications Dashboard & Replies
    Route::get('notifications', 'Admin\NotificationController@index')->name('admin.notifications.index');
    Route::post('notifications/{id}/read', 'Admin\NotificationController@markRead')->name('admin.notifications.read');
    Route::post('notifications/read-all', 'Admin\NotificationController@markAllRead')->name('admin.notifications.read-all');
    Route::delete('notifications/{id}', 'Admin\NotificationController@destroy')->name('admin.notifications.destroy');
    Route::delete('notifications', 'Admin\NotificationController@destroyAll')->name('admin.notifications.destroy-all');
    Route::post('complaints/{id}/reply', 'Admin\NotificationController@reply')->name('admin.complaints.reply');
    Route::post('notifications/{id}/reply', 'Admin\NotificationController@replyNotification')->name('admin.notifications.reply');

    Route::get('users/continents-preview', 'Admin\UserController@continentsPreview')->name('admin.users.continents-preview');
    Route::get('users/export', 'Admin\UserController@export')->name('admin.users.export');
    Route::delete('users/bulk-destroy', 'Admin\UserController@bulkDestroy')->name('admin.users.bulk-destroy');
    Route::post('users/{id}/impersonate', 'Admin\UserController@impersonate')->name('admin.users.impersonate');
    Route::post('users/{id}/demo-duration', 'Admin\UserController@updateDemoDuration')->name('admin.users.demo-duration');
    Route::post('users/{id}/resend-verification', 'Admin\UserController@resendVerification')->name('admin.users.resend-verification');
    Route::resource('users', 'Admin\UserController', ['as' => 'admin']);

    // Super Admin RBAC: Admin Accounts, Roles, Privileges & Status Control
    Route::get('admins', 'Admin\AdminManagementController@index')->name('admin.admins.index');
    Route::post('admins', 'Admin\AdminManagementController@store')->name('admin.admins.store');
    Route::post('admins/invite', 'Admin\AdminManagementController@sendInvite')->name('admin.admins.invite');
    Route::post('admins/invitations/{id}/resend', 'Admin\AdminManagementController@resendInvite')->name('admin.admins.invitations.resend');
    Route::delete('admins/invitations/{id}', 'Admin\AdminManagementController@revokeInvite')->name('admin.admins.invitations.revoke');
    Route::get('admins/{id}/edit', 'Admin\AdminManagementController@edit')->name('admin.admins.edit');
    Route::put('admins/{id}', 'Admin\AdminManagementController@update')->name('admin.admins.update');
    Route::post('admins/{id}/suspend', 'Admin\AdminManagementController@suspend')->name('admin.admins.suspend');
    Route::post('admins/{id}/block', 'Admin\AdminManagementController@block')->name('admin.admins.block');
    Route::post('admins/{id}/activate', 'Admin\AdminManagementController@activate')->name('admin.admins.activate');
    Route::delete('admins/{id}', 'Admin\AdminManagementController@destroy')->name('admin.admins.destroy');

    // Bulk Email Campaigns & Delivery Reporting
    Route::get('bulk-emails', 'Admin\BulkEmailController@index')->name('admin.bulk-emails.index');
    Route::get('bulk-emails/create', 'Admin\BulkEmailController@create')->name('admin.bulk-emails.create');
    Route::post('bulk-emails', 'Admin\BulkEmailController@store')->name('admin.bulk-emails.store');
    Route::post('bulk-emails/upload-image', 'Admin\BulkEmailController@uploadImage')->name('admin.bulk-emails.upload-image');
    Route::post('bulk-emails/delete-image', 'Admin\BulkEmailController@deleteImage')->name('admin.bulk-emails.delete-image');
    Route::post('bulk-emails/preview-audience', 'Admin\BulkEmailController@previewAudience')->name('admin.bulk-emails.preview-audience');
    Route::get('bulk-emails/search-users', 'Admin\BulkEmailController@searchUsers')->name('admin.bulk-emails.search-users');
    Route::post('bulk-emails/preview-email', 'Admin\BulkEmailController@previewEmail')->name('admin.bulk-emails.preview-email');
    Route::post('bulk-emails/send-test', 'Admin\BulkEmailController@sendTest')->name('admin.bulk-emails.send-test');
    Route::get('bulk-emails/{id}', 'Admin\BulkEmailController@show')->name('admin.bulk-emails.show');
    Route::get('bulk-emails/{id}/edit', 'Admin\BulkEmailController@edit')->name('admin.bulk-emails.edit');
    Route::put('bulk-emails/{id}', 'Admin\BulkEmailController@update')->name('admin.bulk-emails.update');
    Route::delete('bulk-emails/{id}', 'Admin\BulkEmailController@destroy')->name('admin.bulk-emails.destroy');
    Route::post('bulk-emails/{id}/process-batch', 'Admin\BulkEmailController@processBatch')->name('admin.bulk-emails.process-batch');
    Route::post('bulk-emails/{id}/pause', 'Admin\BulkEmailController@pause')->name('admin.bulk-emails.pause');
    Route::post('bulk-emails/{id}/resume', 'Admin\BulkEmailController@resume')->name('admin.bulk-emails.resume');
    Route::post('bulk-emails/{id}/retry-rejected', 'Admin\BulkEmailController@retryRejected')->name('admin.bulk-emails.retry-rejected');
    Route::post('bulk-emails/{id}/daily-limit', 'Admin\BulkEmailController@updateDailyLimit')->name('admin.bulk-emails.daily-limit');
    Route::get('bulk-emails/{id}/export', 'Admin\BulkEmailController@exportReport')->name('admin.bulk-emails.export');
    Route::post('bulk-emails/{id}/duplicate', 'Admin\BulkEmailController@duplicate')->name('admin.bulk-emails.duplicate');
    Route::get('sent-emails', 'Admin\SentEmailController@index')->name('admin.sent-emails.index');
    Route::get('sent-emails/{id}', 'Admin\SentEmailController@show')->name('admin.sent-emails.show');
    Route::delete('sent-emails/{id}', 'Admin\SentEmailController@destroy')->name('admin.sent-emails.destroy');
    Route::delete('news/destroy-all', 'Admin\NewsController@destroyAll')->name('admin.news.destroy-all');
    Route::delete('news/bulk-destroy', 'Admin\NewsController@bulkDestroy')->name('admin.news.bulk-destroy');
    Route::delete('news/launch-invitations/{id}', 'Admin\NewsController@destroyLaunchInvitation')->name('admin.news.launch-invitations.destroy');
    Route::post('news/toggle-coming-soon', 'Admin\NewsController@toggleComingSoon')->name('admin.news.toggle-coming-soon');
    Route::post('news/toggle-header-menu', 'Admin\NewsController@toggleHeaderMenu')->name('admin.news.toggle-header-menu');
    Route::post('news/update-countdown', 'Admin\NewsController@updateCountdownTarget')->name('admin.news.update-countdown');
    Route::post('news/categories/{id}/toggle', 'Admin\NewsController@toggleCategoryStatus')->name('admin.news.categories.toggle');
    Route::resource('news', 'Admin\NewsController', ['as' => 'admin']);
    Route::get('laws', 'Admin\LawController@index')->name('admin.laws.index');
    Route::get('laws/taxonomies', 'Admin\LawController@taxonomies')->name('admin.laws.taxonomies');
    Route::post('laws/groups/store', 'Admin\LawController@storeGroup')->name('admin.laws.groups.store');
    Route::put('laws/groups/{id}/update', 'Admin\LawController@updateGroup')->name('admin.laws.groups.update');
    Route::delete('laws/groups/{id}/delete', 'Admin\LawController@destroyGroup')->name('admin.laws.groups.destroy');
    Route::post('laws/categories/store', 'Admin\LawController@storeCategory')->name('admin.laws.categories.store');
    Route::put('laws/categories/{id}/update', 'Admin\LawController@updateCategory')->name('admin.laws.categories.update');
    Route::delete('laws/categories/{id}/delete', 'Admin\LawController@destroyCategory')->name('admin.laws.categories.destroy');
    Route::get('laws/create/{type}', 'Admin\LawController@create')->name('admin.laws.create');
    Route::post('laws/store/{type}', 'Admin\LawController@store')->name('admin.laws.store');
    Route::get('laws/{id}/edit/{type}', 'Admin\LawController@edit')->name('admin.laws.edit');
    Route::put('laws/{id}/update/{type}', 'Admin\LawController@update')->name('admin.laws.update');
    Route::delete('laws/{id}/delete/{type}', 'Admin\LawController@destroy')->name('admin.laws.destroy');
    Route::get('laws/{id}/preview/{type}', 'Admin\LawController@previewAct')->name('admin.laws.preview');
    Route::get('laws/{id}/sections/{type}', 'Admin\LawController@sections')->name('admin.laws.sections');
    Route::post('laws/{id}/sections/{type}/store', 'Admin\LawController@storeSection')->name('admin.laws.sections.store');
    Route::put('laws/{id}/sections/{sectionId}/{type}/update', 'Admin\LawController@updateSection')->name('admin.laws.sections.update');
    Route::delete('laws/{id}/sections/{sectionId}/{type}/delete', 'Admin\LawController@destroySection')->name('admin.laws.sections.destroy');

    // The Constitution Management
    Route::get('constitutions', 'Admin\ConstitutionController@index')->name('admin.constitutions.index');
    Route::put('constitutions/act/{target}/update', 'Admin\ConstitutionController@updateAct')->name('admin.constitutions.act.update');
    Route::get('constitutions/articles/{target}', 'Admin\ConstitutionController@articles')->name('admin.constitutions.articles');
    Route::post('constitutions/articles/{target}/store', 'Admin\ConstitutionController@storeArticle')->name('admin.constitutions.articles.store');
    Route::put('constitutions/articles/{target}/{articleId}/update', 'Admin\ConstitutionController@updateArticle')->name('admin.constitutions.articles.update');
    Route::delete('constitutions/articles/{target}/{articleId}/delete', 'Admin\ConstitutionController@destroyArticle')->name('admin.constitutions.articles.destroy');
    Route::get('constitutions/foreign/create', 'Admin\ConstitutionController@createForeign')->name('admin.constitutions.foreign.create');
    Route::post('constitutions/foreign/store', 'Admin\ConstitutionController@storeForeign')->name('admin.constitutions.foreign.store');
    Route::get('constitutions/foreign/{id}/edit', 'Admin\ConstitutionController@editForeign')->name('admin.constitutions.foreign.edit');
    Route::put('constitutions/foreign/{id}/update', 'Admin\ConstitutionController@updateForeign')->name('admin.constitutions.foreign.update');
    Route::delete('constitutions/foreign/{id}/delete', 'Admin\ConstitutionController@destroyForeign')->name('admin.constitutions.foreign.destroy');
    Route::get('constitutions/foreign/{id}/preview', 'Admin\ConstitutionController@previewForeign')->name('admin.constitutions.foreign.preview');

    // Case Laws (Judgments) Management
    Route::get('case-laws', 'Admin\CaseLawController@index')->name('admin.case-laws.index');
    Route::get('case-laws/create', 'Admin\CaseLawController@create')->name('admin.case-laws.create');
    Route::post('case-laws/store', 'Admin\CaseLawController@store')->name('admin.case-laws.store');
    Route::get('case-laws/{id}/edit', 'Admin\CaseLawController@edit')->name('admin.case-laws.edit');
    Route::put('case-laws/{id}/update', 'Admin\CaseLawController@update')->name('admin.case-laws.update');
    Route::delete('case-laws/{id}/delete', 'Admin\CaseLawController@destroy')->name('admin.case-laws.destroy');
    Route::get('case-laws/{id}/preview', 'Admin\CaseLawController@preview')->name('admin.case-laws.preview');

    // Homepage Settings Management
    Route::get('homepage-settings', 'Admin\HomepageSettingController@index')->name('admin.homepage-settings.index');
    Route::post('homepage-settings/update', 'Admin\HomepageSettingController@update')->name('admin.homepage-settings.update');

    // Homepage Custom Slides Management (Dynamic Panels)
    Route::resource('homepage-custom-slides', 'Admin\HomepageCustomSlideController', ['as' => 'admin']);

    // Maintenance Mode Settings
    Route::get('maintenance-settings', 'Admin\MaintenanceSettingController@index')->name('admin.maintenance-settings.index');
    Route::post('maintenance-settings/update', 'Admin\MaintenanceSettingController@update')->name('admin.maintenance-settings.update');

    // Header Navigation Menus CRUD Management
    Route::post('navigation-menus/{id}/toggle', 'Admin\NavigationMenuController@toggleStatus')->name('navigation-menus.toggle');
    Route::resource('navigation-menus', 'Admin\NavigationMenuController');

    // Additional Menus Management (Chatroom, Marketplace, Jobs)
    Route::get('additional-menus', 'Admin\AdditionalMenuController@index')->name('admin.additional-menus.index');
    Route::post('additional-menus/update', 'Admin\AdditionalMenuController@updateSettings')->name('admin.additional-menus.update');
    Route::post('additional-menus/chatroom/{id}/pin', 'Admin\AdditionalMenuController@toggleRoomPin')->name('admin.additional-menus.chatroom.pin');
    Route::post('additional-menus/chatroom/{id}/premium', 'Admin\AdditionalMenuController@toggleRoomPremium')->name('admin.additional-menus.chatroom.premium');
    Route::post('additional-menus/chatroom/{id}/lock', 'Admin\AdditionalMenuController@toggleRoomLock')->name('admin.additional-menus.chatroom.lock');
    Route::delete('additional-menus/chatroom/{id}', 'Admin\AdditionalMenuController@deleteRoom')->name('admin.additional-menus.chatroom.destroy');

    // Job Category Cards Management (Jobs Board)
    Route::resource('job-category-cards', 'Admin\JobCategoryCardController', ['as' => 'admin']);
    Route::post('job-category-cards/{id}/toggle-status', 'Admin\JobCategoryCardController@toggleStatus')->name('admin.job-category-cards.toggle');

    // Blog Management (posts by admins, researchers, lawyers & students)
    Route::get('blog-categories', 'Admin\BlogCategoryController@index')->name('admin.blog-categories.index');
    Route::post('blog-categories', 'Admin\BlogCategoryController@store')->name('admin.blog-categories.store');
    Route::put('blog-categories/{id}', 'Admin\BlogCategoryController@update')->name('admin.blog-categories.update');
    Route::post('blog-categories/{id}/toggle', 'Admin\BlogCategoryController@toggle')->name('admin.blog-categories.toggle');
    Route::delete('blog-categories/{id}', 'Admin\BlogCategoryController@destroy')->name('admin.blog-categories.destroy');
    Route::post('blog/upload-image', 'Admin\BlogController@uploadImage')->name('admin.blog.upload-image');
    Route::post('blog/{id}/toggle-featured', 'Admin\BlogController@toggleFeatured')->name('admin.blog.toggle-featured');
    Route::post('blog/{id}/toggle-visibility', 'Admin\BlogController@toggleVisibility')->name('admin.blog.toggle-visibility');
    Route::resource('blog', 'Admin\BlogController', ['as' => 'admin'])->except(['show']);

    // Sidebar Ads Management
    Route::resource('sidebar-ads', 'Admin\SidebarAdController', ['as' => 'admin'])->only(['index', 'edit', 'update']);
    Route::get('ads/campaigns', 'Admin\AdCampaignController@campaigns')->name('admin.ads.campaigns');
    Route::post('ads/campaigns/{id}/approve', 'Admin\AdCampaignController@approve')->name('admin.ads.campaigns.approve');
    Route::post('ads/campaigns/{id}/reject', 'Admin\AdCampaignController@reject')->name('admin.ads.campaigns.reject');
    Route::post('ads/campaigns/{id}/pause', 'Admin\AdCampaignController@togglePause')->name('admin.ads.campaigns.pause');
    Route::delete('ads/campaigns/{id}', 'Admin\AdCampaignController@delete')->name('admin.ads.campaigns.delete');
    Route::get('ads/settings', 'Admin\AdCampaignController@settings')->name('admin.ads.settings');
    Route::post('ads/settings/update', 'Admin\AdCampaignController@updateSettings')->name('admin.ads.settings.update');
    Route::post('ads/durations', 'Admin\AdCampaignController@storeDuration')->name('admin.ads.durations.store');
    Route::put('ads/durations/{id}', 'Admin\AdCampaignController@updateDuration')->name('admin.ads.durations.update');
    Route::delete('ads/durations/{id}', 'Admin\AdCampaignController@deleteDuration')->name('admin.ads.durations.delete');

    // Researcher Types Management
    Route::resource('researcher-types', 'Admin\ResearcherTypeController', ['as' => 'admin']);

    // Demo Settings Management
    Route::get('demo-settings', 'Admin\DemoSettingController@index')->name('admin.demo-settings.index');
    Route::post('demo-settings/update', 'Admin\DemoSettingController@update')->name('admin.demo-settings.update');

    // Registration Gates (Coming Soon) Management
    Route::get('registration-settings', 'Admin\RegistrationSettingController@index')->name('admin.registration-settings.index');
    Route::post('registration-settings/update', 'Admin\RegistrationSettingController@update')->name('admin.registration-settings.update');

    // Adwoa AI Legal Chatbot Settings (Super Admin Only)
    Route::get('adwoa-settings', 'Admin\AdwoaSettingController@index')->name('admin.adwoa-settings.index');
    Route::get('adwoa-settings/export', 'Admin\AdwoaSettingController@export')->name('admin.adwoa-settings.export');
    Route::post('adwoa-settings/update', 'Admin\AdwoaSettingController@update')->name('admin.adwoa-settings.update');
    Route::post('adwoa-settings/playbooks', 'Admin\AdwoaSettingController@storePlaybook')->name('admin.adwoa-settings.playbooks.store');
    Route::post('adwoa-settings/playbooks/{playbook}/toggle', 'Admin\AdwoaSettingController@togglePlaybook')->name('admin.adwoa-settings.playbooks.toggle');
    Route::delete('adwoa-settings/playbooks/{playbook}', 'Admin\AdwoaSettingController@destroyPlaybook')->name('admin.adwoa-settings.playbooks.destroy');

    // Footer Contact Settings (Super Admin Only)
    Route::get('footer-contact', 'Admin\FooterContactSettingController@index')->name('admin.footer-contact.index');
    Route::post('footer-contact/update', 'Admin\FooterContactSettingController@update')->name('admin.footer-contact.update');

    // Tawk.to Weekly Visits Analytics & Reports (Super Admin Only)
    Route::get('tawk-visits', 'Admin\TawkVisitController@index')->name('admin.tawk-visits.index');
    Route::get('tawk-visits/export', 'Admin\TawkVisitController@export')->name('admin.tawk-visits.export');
    Route::post('tawk-visits', 'Admin\TawkVisitController@store')->name('admin.tawk-visits.store');
    Route::post('tawk-visits/batch', 'Admin\TawkVisitController@storeBatch')->name('admin.tawk-visits.batch');
    Route::put('tawk-visits/{visit}', 'Admin\TawkVisitController@update')->name('admin.tawk-visits.update');
    Route::delete('tawk-visits/{visit}', 'Admin\TawkVisitController@destroy')->name('admin.tawk-visits.destroy');

    // Homepage Events & Seasonal Gift Packages (Super Admin Only)
    Route::get('homepage-events', 'Admin\HomepageEventController@index')->name('admin.homepage-events.index');
    Route::post('homepage-events/upload-chunk', 'Admin\HomepageEventController@uploadChunk')->name('admin.homepage-events.upload-chunk');
    Route::post('homepage-events', 'Admin\HomepageEventController@store')->name('admin.homepage-events.store');
    Route::put('homepage-events/{event}', 'Admin\HomepageEventController@update')->name('admin.homepage-events.update');
    Route::post('homepage-events/{event}/toggle', 'Admin\HomepageEventController@toggleActive')->name('admin.homepage-events.toggle');
    Route::get('homepage-events/{event}/preview', 'Admin\HomepageEventController@preview')->name('admin.homepage-events.preview');
    Route::delete('homepage-events/{event}', 'Admin\HomepageEventController@destroy')->name('admin.homepage-events.destroy');

    // SEO & Growth Center (Super Admin Only)
    Route::get('seo-settings', 'Admin\SeoSettingController@index')->name('admin.seo-settings.index');
    Route::post('seo-settings/update', 'Admin\SeoSettingController@update')->name('admin.seo-settings.update');
    Route::post('seo-settings/regenerate-sitemaps', 'Admin\SeoSettingController@regenerateSitemaps')->name('admin.seo-settings.regenerate-sitemaps');
    Route::post('seo-settings/ping-indexnow', 'Admin\SeoSettingController@pingIndexNow')->name('admin.seo-settings.ping-indexnow');

    // System Operating Mode (Standard Mode vs Researcher Event Mode)
    Route::post('system-mode/update', 'Admin\DashboardController@updateSystemMode')->name('admin.system-mode.update');

    // Guest Reading Limits & Scroll Gate Management
    Route::get('reading-limits', 'Admin\ReadingLimitSettingController@index')->name('admin.reading-limits.index');
    Route::post('reading-limits/update', 'Admin\ReadingLimitSettingController@update')->name('admin.reading-limits.update');

    // Guest Access Click Monitoring
    Route::get('guest-clicks', 'Admin\GuestClickMonitorController@index')->name('admin.guest-clicks.index');
    Route::get('guest-clicks/export', 'Admin\GuestClickMonitorController@export')->name('admin.guest-clicks.export');

    // Subscription Plans Management
    Route::resource('subscriptions', 'Admin\SubscriptionController', ['as' => 'admin']);
    Route::post('subscriptions/{subscription}/toggle-status', 'Admin\SubscriptionController@toggleStatus')->name('admin.subscriptions.toggle');
    Route::post('subscriptions/{subscription}/toggle-button', 'Admin\SubscriptionController@toggleButton')->name('admin.subscriptions.toggle-button');
    Route::post('subscriptions/toggle-all-buttons', 'Admin\SubscriptionController@toggleAllButtons')->name('admin.subscriptions.toggle-all-buttons');

    // Payment Gateway Settings Management
    Route::get('payment-settings', 'Admin\PaymentSettingController@index')->name('admin.payment-settings.index');
    Route::post('payment-settings/update', 'Admin\PaymentSettingController@update')->name('admin.payment-settings.update');
    Route::match(['get', 'post'], 'payment-settings/toggle-mode', 'Admin\PaymentSettingController@toggleMode')->name('admin.payment-settings.toggle-mode');
    Route::post('payment-settings/switch-gateway', 'Admin\PaymentSettingController@switchGateway')->name('admin.payment-settings.switch-gateway');

    // Payment Gateway (Alexpay) Settings Management
    Route::get('payment-settings/alexpay', 'Admin\PaymentSettingController@alexpayIndex')->name('admin.payment-settings.alexpay');
    Route::post('payment-settings/alexpay/update', 'Admin\PaymentSettingController@alexpayUpdate')->name('admin.payment-settings.alexpay.update');
    Route::match(['get', 'post'], 'payment-settings/alexpay/toggle-mode', 'Admin\PaymentSettingController@alexpayToggleMode')->name('admin.payment-settings.alexpay.toggle-mode');

    // Platform Feature Updates & Tours Management
    Route::resource('platform-updates', 'Admin\PlatformUpdateController', ['as' => 'admin']);
    Route::post('platform-updates/{id}/toggle-status', 'Admin\PlatformUpdateController@toggleStatus')->name('admin.platform-updates.toggle');

    // Onboarding Guided Tour Management
    Route::get('onboarding-tour', 'Admin\OnboardingTourController@index')->name('admin.onboarding-tour.index');
    Route::post('onboarding-tour/settings', 'Admin\OnboardingTourController@updateSettings')->name('admin.onboarding-tour.settings');
    Route::post('onboarding-tour/step', 'Admin\OnboardingTourController@storeStep')->name('admin.onboarding-tour.store_step');
    Route::put('onboarding-tour/step/{id}', 'Admin\OnboardingTourController@updateStep')->name('admin.onboarding-tour.update_step');
    Route::delete('onboarding-tour/step/{id}', 'Admin\OnboardingTourController@destroyStep')->name('admin.onboarding-tour.destroy_step');
    Route::post('onboarding-tour/reset-defaults', 'Admin\OnboardingTourController@resetDefaults')->name('admin.onboarding-tour.reset_defaults');

    // Admin Profile Management
    Route::get('profile', 'Admin\ProfileController@index')->name('admin.profile.index');
    Route::put('profile', 'Admin\ProfileController@updateProfile')->name('admin.profile.update');
    Route::put('profile/password', 'Admin\ProfileController@updatePassword')->name('admin.profile.password');
    Route::put('profile/two-factor', 'Admin\ProfileController@updateTwoFactor')->name('admin.profile.two-factor');

    // Library PDF Management
    Route::resource('library', 'Admin\LibraryController', ['as' => 'admin']);
    Route::post('library/{id}/toggle-download', 'Admin\LibraryController@toggleDownload')->name('admin.library.toggle-download');
    Route::post('library/{id}/toggle-status', 'Admin\LibraryController@toggleStatus')->name('admin.library.toggle-status');
    Route::get('library/{id}/preview', 'Admin\LibraryController@preview')->name('admin.library.preview');

    // Legal Categories Management
    Route::resource('legal-categories', 'Admin\LegalCategoryController', ['as' => 'admin']);
    Route::post('legal-categories/{id}/toggle-status', 'Admin\LegalCategoryController@toggleStatus')->name('admin.legal-categories.toggle-status');
    Route::get('legal-categories/{id}/documents', 'Admin\LegalCategoryController@manageDocuments')->name('admin.legal-categories.documents');
    Route::post('legal-categories/{id}/documents', 'Admin\LegalCategoryController@storeDocumentMapping')->name('admin.legal-categories.documents.store');
    Route::delete('legal-categories/{id}/documents/{mappingId}', 'Admin\LegalCategoryController@destroyDocumentMapping')->name('admin.legal-categories.documents.destroy');
});

// Legacy User Role Upgrade Route
Route::group(['middleware' => ['auth']], function () {
    Route::get('/account/upgrade-role', 'AccountUpgradeController@show')->name('account.upgrade.role');
    Route::post('/account/upgrade-role', 'AccountUpgradeController@store')->name('account.upgrade.role.store');
});

// User Library Routes
Route::group(['middleware' => ['auth', 'verified']], function () {
    Route::get('/library', 'LibraryController@index')->name('library.index');
    Route::get('/accounts/library', 'LibraryController@index')->name('accounts.library');
    Route::get('/accounts/library/{id}/view', 'LibraryController@viewPdf')->name('library.view');
    Route::get('/accounts/library/{id}/download', 'LibraryController@downloadPdf')->name('library.download');

    // User Legal Categories Routes
    Route::get('/categories', 'LegalCategoryController@index')->name('categories.index');
    Route::get('/accounts/categories', 'LegalCategoryController@index')->name('accounts.categories');
    Route::get('/accounts/categories/{slug}', 'LegalCategoryController@show')->name('accounts.categories.show');
});

// User Platform Updates & Tour API routes
Route::group(['prefix' => 'accounts', 'middleware' => ['auth']], function () {
    Route::get('platform-updates', 'UserPlatformUpdateController@getUpdates')->name('accounts.updates.list');
    Route::post('platform-updates/{id}/read', 'UserPlatformUpdateController@markAsRead')->name('accounts.updates.read');
    Route::post('platform-updates/read-all', 'UserPlatformUpdateController@markAllAsRead')->name('accounts.updates.read_all');
    Route::post('onboarding-tour/complete', 'UserPlatformUpdateController@completeOnboardingTour')->name('accounts.tour.complete');
});

// Leave Impersonation route
Route::post('/impersonate/leave', 'Admin\UserController@leaveImpersonation')->name('impersonate.leave');
Route::get('/impersonate/leave', 'Admin\UserController@leaveImpersonation')->name('impersonate.leave.get');
Route::post('/impersonate/update-demo', 'Admin\UserController@updateImpersonatedDemoDuration')->middleware('auth')->name('impersonate.update-demo');

// Dedicated Admin Login & 2FA Routes
Route::get('/admin/forum/login', 'Admin\LoginController@showLoginForm')->name('admin.login');
Route::post('/admin/forum/login', 'Admin\LoginController@login')->name('admin.login.submit');
Route::get('/admin/forum/login/verify-2fa', 'Admin\LoginController@show2faForm')->name('admin.login.2fa');
Route::post('/admin/forum/login/verify-2fa', 'Admin\LoginController@verify2fa')->name('admin.login.2fa.verify');
Route::post('/admin/forum/login/resend-2fa', 'Admin\LoginController@resend2fa')->name('admin.login.2fa.resend');
Route::get('/admin/forum/login/cancel-2fa', 'Admin\LoginController@cancel2fa')->name('admin.login.cancel');

// Admin Email Invitation Setup Routes (Public token-verified)
Route::get('/admin/invite/{token}', 'Admin\AdminInviteController@show')->name('admin.invite.accept');
Route::post('/admin/invite/{token}', 'Admin\AdminInviteController@complete')->name('admin.invite.complete');

// Dynamic Page Routing
Route::get('page/{slug}', 'PageController@show')->name('dynamic.page');

// Maintenance Mode Public Routes
Route::get('maintenance', 'MaintenanceController@show')->name('maintenance.show');
Route::post('maintenance/verify', 'MaintenanceController@verify')->name('maintenance.verify');

// Adwoa Legal Assistant Chatbot Endpoints
Route::post('/adwoa/ask', 'AdwoaChatController@ask')->middleware('throttle:adwoa-chat')->name('adwoa.ask');
Route::post('/adwoa/feedback', 'AdwoaChatController@feedback')->middleware('throttle:adwoa-events')->name('adwoa.feedback');
Route::post('/adwoa/event', 'AdwoaChatController@trackEvent')->middleware('throttle:adwoa-events')->name('adwoa.event');

// Public Homepage Seasonal Events PDF Download (No login/guest-gate required)
Route::get('/events/{slug}/download', 'HomepageEventPublicController@download')->name('homepage-events.download');

// Public HTML Sitemap (uses standard web middleware for SEO meta/canonical/JSON-LD)
Route::get('/sitemap', 'SeoDiscoveryController@htmlSitemap')->name('seo.sitemap.html');

// ============================================
// SEO DISCOVERY ENDPOINTS (Sitemaps, Robots, RSS, llms.txt, IndexNow)
// ============================================
$seoBypassMiddleware = [
    \App\Http\Middleware\GuestAccessMiddleware::class,
    \App\Http\Middleware\MaintenanceMode::class,
    \App\Http\Middleware\CheckDemoExpiry::class,
    \App\Http\Middleware\InjectPagePreloader::class,
    \App\Http\Middleware\InjectSeoMetaMiddleware::class,
    \App\Http\Middleware\CanonicalUrlRedirectMiddleware::class,
];
Route::get('/sitemap.xml', 'SeoDiscoveryController@sitemapIndex')->name('seo.sitemap.index')->withoutMiddleware($seoBypassMiddleware);
Route::get('/sitemap-static.xml', 'SeoDiscoveryController@sitemapStatic')->name('seo.sitemap.static')->withoutMiddleware($seoBypassMiddleware);
Route::get('/sitemap-constitutions.xml', 'SeoDiscoveryController@sitemapConstitutions')->name('seo.sitemap.constitutions')->withoutMiddleware($seoBypassMiddleware);
Route::get('/sitemap-new-laws-{page}.xml', 'SeoDiscoveryController@sitemapNewLaws')->where('page', '[1-9][0-9]*')->name('seo.sitemap.new-laws')->withoutMiddleware($seoBypassMiddleware);
Route::get('/sitemap-existing-laws-{page}.xml', 'SeoDiscoveryController@sitemapExistingLaws')->where('page', '[1-9][0-9]*')->name('seo.sitemap.existing-laws')->withoutMiddleware($seoBypassMiddleware);
Route::get('/sitemap-case-laws-{page}.xml', 'SeoDiscoveryController@sitemapCaseLaws')->where('page', '[1-9][0-9]*')->name('seo.sitemap.case-laws')->withoutMiddleware($seoBypassMiddleware);
Route::get('/sitemap-editorial.xml', 'SeoDiscoveryController@sitemapEditorial')->name('seo.sitemap.editorial')->withoutMiddleware($seoBypassMiddleware);
Route::get('/robots.txt', 'SeoDiscoveryController@robots')->name('seo.robots')->withoutMiddleware($seoBypassMiddleware);
Route::get('/llms.txt', 'SeoDiscoveryController@llms')->name('seo.llms')->withoutMiddleware($seoBypassMiddleware);
Route::get('/feed.xml', 'SeoDiscoveryController@feed')->name('seo.feed')->withoutMiddleware($seoBypassMiddleware);
Route::get('/rss.xml', function () {
    return redirect('/feed.xml', 301);
})->withoutMiddleware($seoBypassMiddleware);
Route::get('/seo-indexnow/{key}.txt', 'SeoDiscoveryController@indexNowKey')
    ->where('key', '[A-Za-z0-9\-]{8,128}')
    ->name('seo.indexnow.key')
    ->withoutMiddleware($seoBypassMiddleware);
Route::get('/{key}.txt', 'SeoDiscoveryController@indexNowKey')
    ->where('key', '[A-Za-z0-9\-]{8,128}')
    ->withoutMiddleware($seoBypassMiddleware);

// Fallback route to serve gavel favicon assets if missing from webroot (e.g. Hostinger public_html)
Route::get('/logo/favicon/{file}', function (string $file) {
    $mimeMap = [
        'favicon.svg' => 'image/svg+xml',
        'favicon.ico' => 'image/x-icon',
        'favicon-16x16.png' => 'image/png',
        'favicon-32x32.png' => 'image/png',
        'apple-touch-icon.png' => 'image/png',
        'android-chrome-192x192.png' => 'image/png',
        'android-chrome-512x512.png' => 'image/png',
        'site.webmanifest' => 'application/manifest+json',
    ];

    if (!array_key_exists($file, $mimeMap)) {
        abort(404);
    }

    $path = base_path('public/logo/favicon/' . $file);
    if (!is_file($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Content-Type' => $mimeMap[$file],
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('file', '[a-zA-Z0-9\-\.]+')
  ->withoutMiddleware([
      \App\Http\Middleware\GuestAccessMiddleware::class,
      \App\Http\Middleware\MaintenanceMode::class,
      \App\Http\Middleware\CheckDemoExpiry::class,
      \App\Http\Middleware\InjectPagePreloader::class,
  ]);


/*
|--------------------------------------------------------------------------
| Adjustment and others to work on
|--------------------------------------------------------------------------
|1
|Remove Foreign Case Laws from the main tab
|->Africa /judgement/all-countries/1/Africa
|->Asia /judgement/all-countries/2/Asia
|->Europe /judgement/all-countries/3/Europe
|->North America /judgement/all-countries/4/North America
|->South America /judgement/all-countries/5/South America
|https://madewithlove.be/how-to-integrate-elasticsearch-in-your-laravel-app-2019-edition/
|https://www.pair.com/support/kb/how-to-use-jquery-to-generate-modal-pop-up-when-clicked/
|https://scotch.io/tutorials/build-search-functionality-with-laravel-scout-and-vue-js
https://www.expertsphp.com/highlight-keywords-in-search-results-with-laravel/
https://www.youtube.com/watch?v=JvFNpddspMM......sitemap

https://www.itsolutionstuff.com/post/jquery-highlight-search-text-in-div-using-highlight-js-with-exampleexample.html
|2.

https://www.jqueryscript.net/tags.php?/search/
|->High Court (Commerical) route: /judgement/2/High-Court
|->High Court (Fast Track) route: /judgement/4/Circuit-Court
|->High Court (Human Right) route: /judgement/5/District-Court
|->High Court (Tema) route: /judgement/6/High-Court-Tema
|
|<div class="row">
|           <div class="col-md-12">
|             <label>Downloads</label>
|             <div class="row">
|
|                <a class="col-md-6" href=""><img alt="Brand" src="{{ asset('/logo/pdf.png') }}" class="img-responsive" style="width:2em;">PDF</a>
|                <a class="col-md-6" href=""><img alt="Brand" src="{{ asset('/logo/word.png') }}" class="img-responsive" style="width:2em;">WORD</a>
|
|              </div>
|              <br>
|              <div class="row">
|                <div class="col-md-12">
|                  <!-- <label>Print</label> -->
|                  <button class="btn btn-primary btn-sm printLink"><span class="glyphicon glyphicon-print" aria-hidden="true"></span>&nbsp;&nbsp;Print</button>
|                </div>
|              </div>
|            </div>
|</div>

|<label style="color: black;">View Options</label>
          <a class="expanded_link" id="expanded_link_toggle_all_pre1992_preview_1" href="/post_1992_legislation/1/{{$allPost1992Act['post_group']}}/{{$allPost1992Act['title']}}/expanded-view/{{ $allPost1992Act['id'] }}">
            <li style="list-style:none;">Expanded View</li>
          </a>
          <a href="/post_1992_legislation/1/{{$allPost1992Act['post_group']}}/{{$allPost1992Act['title']}}/plain_view/{{ $allPost1992Act['id'] }}" target="_blank"><li style="list-style:none;">Plain View</li></a>
|
|http://jsfiddle.net/tU8R5/4/ : It is an important note
*/

Route::get('/update-live-navigation-menu-secret', function() {
    try {
        // 1. Update Existing Laws URLs to /existing-laws/
        \Illuminate\Support\Facades\DB::statement("UPDATE navigation_menus SET url = '/existing-laws' WHERE title LIKE '%Existing%' OR title LIKE '%Pre-4th%' OR id = 2");
        \Illuminate\Support\Facades\DB::statement("UPDATE navigation_menus SET url = REPLACE(url, '/pre_1992_legislation', '/existing-laws') WHERE url LIKE '%pre_1992_legislation%'");
        \Illuminate\Support\Facades\DB::statement("UPDATE navigation_menus SET url = REPLACE(url, '/pre-1992-legislation', '/existing-laws') WHERE url LIKE '%pre-1992-legislation%'");

        // 2. Update New Laws URLs to /new-laws/
        \Illuminate\Support\Facades\DB::statement("UPDATE navigation_menus SET url = '/new-laws' WHERE title LIKE '%New Laws%' OR title LIKE '%4th Republic%' OR id = 3");
        \Illuminate\Support\Facades\DB::statement("UPDATE navigation_menus SET url = REPLACE(url, '/post_1992_legislation', '/new-laws') WHERE url LIKE '%post_1992_legislation%'");
        \Illuminate\Support\Facades\DB::statement("UPDATE navigation_menus SET url = REPLACE(url, '/post-1992-legislation', '/new-laws') WHERE url LIKE '%post-1992-legislation%'");

        // 2. Update sidebar_ads slots so slot_1 is ALWAYS advertise (top) and slot_2 is ALWAYS news_feed (bottom)
        \Illuminate\Support\Facades\DB::statement("UPDATE sidebar_ads SET placeholder_type = 'advertise' WHERE slot_name = 'slot_1'");
        \Illuminate\Support\Facades\DB::statement("UPDATE sidebar_ads SET placeholder_type = 'news_feed' WHERE slot_name = 'slot_2'");

        // 3. Clear caches
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');

        return "<h1>Success! Database updated & caches cleared.</h1><p>Existing Laws link is now /existing-laws!</p>";
    } catch (\Exception $e) {
        return "<h1>Error: " . $e->getMessage() . "</h1>";
    }
});

// ============================================
// ADDITIONAL MENUS: CHATROOM, MARKETPLACE, JOBS
// ============================================
Route::get('/chatroom', 'ChatroomController@index')->name('chatroom.index');
Route::get('/chatroom/{category}', 'ChatroomController@index')->name('chatroom.category');
Route::get('/chatroom/{category}/{slug}', 'ChatroomController@show')->name('chatroom.show');
Route::post('/chatroom/store', 'ChatroomController@store')->name('chatroom.store');
Route::post('/chatroom/{id}/reply', 'ChatroomController@postMessage')->name('chatroom.postMessage');
Route::post('/chatroom/{id}/unlock-pass', 'ChatroomController@unlockWithPass')->name('chatroom.unlockPass');
Route::post('/chatroom/{id}/request-pass', 'ChatroomController@requestPass')->name('chatroom.requestPass');
Route::post('/chatroom/{id}/approve-request/{requestId}', 'ChatroomController@approveRequest')->name('chatroom.approveRequest');
Route::post('/chatroom/heartbeat/{category}', 'ChatroomController@heartbeat')->name('chatroom.heartbeat');

Route::get('/marketplace', 'MarketplaceController@index')->name('marketplace.index');
Route::get('/jobs', 'JobBoardController@index')->name('jobs.index');

// ============================================
// BLOG: public reading + author dashboard (admin, researchers, lawyers, students)
// ============================================
Route::group(['prefix' => 'accounts/blog', 'middleware' => ['auth', 'verified']], function () {
    Route::get('/', 'UserBlogController@index')->name('accounts.blog.index');
    Route::get('/create', 'UserBlogController@create')->name('accounts.blog.create');
    Route::post('/', 'UserBlogController@store')->name('accounts.blog.store');
    Route::post('/upload-image', 'UserBlogController@uploadImage')->name('accounts.blog.upload-image');
    Route::get('/{id}/edit', 'UserBlogController@edit')->name('accounts.blog.edit');
    Route::put('/{id}', 'UserBlogController@update')->name('accounts.blog.update');
    Route::post('/{id}/unpublish', 'UserBlogController@unpublish')->name('accounts.blog.unpublish');
    Route::delete('/{id}', 'UserBlogController@destroy')->name('accounts.blog.destroy');
});
Route::get('/blog', 'BlogController@index')->name('blog.index');
Route::get('/blog/{slug}', 'BlogController@show')->name('blog.show');

// ============================================
// ADVERTISEMENT: user / guest submission, payment & tracking
// ============================================
Route::get('/ads/pricing', 'AdCampaignController@getPricing')->name('ads.pricing');
Route::post('/ads/submit', 'AdCampaignController@submit')->name('ads.submit');
Route::post('/ads/verify-payment/{id}', 'AdCampaignController@verifyPayment')->name('ads.verify-payment');
Route::get('/ads/click/{id}', 'AdCampaignController@trackClick')->name('ads.click');

// ============================================
// HERO SLIDE IMAGES (fallback when webroot is separate from public/, e.g. Hostinger public_html)
// ============================================
Route::get('/images/hero/{filename}', 'Admin\HomepageSettingController@serveHeroImage')
    ->where('filename', '[A-Za-z0-9._-]+')
    ->name('hero.image');

// ============================================
// BULK EMAIL CAMPAIGN IMAGES (fallback when webroot is separate from public/)
// ============================================
Route::get('/uploads/bulk-emails/{filename}', 'Admin\BulkEmailController@serveImage')
    ->where('filename', '[A-Za-z0-9._-]+')
    ->name('bulk-emails.image');

Route::get('/images/gavel-logo.png', function () {
    $path = public_path('images/gavel-logo.png');
    abort_unless(is_file($path) && is_readable($path), 404);
    return response()->file($path, ['Cache-Control' => 'public, max-age=31536000']);
})->name('brand.gavel-logo');
