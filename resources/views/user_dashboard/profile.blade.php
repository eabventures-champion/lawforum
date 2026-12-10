@extends('layouts.user')

@section('title', 'Profile & Settings')

@section('styles')
<style>
    .pf-stack {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .pf-profile-head,
    .pf-security-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .pf-identity {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .pf-avatar {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: 0.04em;
        flex-shrink: 0;
        box-shadow: 0 6px 16px rgba(13, 148, 136, 0.22);
    }

    .pf-identity .card-title {
        margin-bottom: 2px;
    }

    .pf-identity .card-subtitle {
        margin-bottom: 0;
    }

    .pf-plan-btn,
    .pf-reset-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 15px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid var(--lf-border, #e2e8f0);
        background: var(--lf-bg, #f8fafc);
        color: var(--text-primary, #0f172a);
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .pf-plan-btn:hover,
    .pf-reset-link:hover {
        border-color: #0d9488;
        color: #0d9488;
        background: rgba(13, 148, 136, 0.07);
    }

    .pf-overview-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .pf-overview-card {
        background: var(--lf-bg, #f8fafc);
        border: 1px solid var(--lf-border, #e2e8f0);
        border-radius: 12px;
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .pf-overview-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-secondary, #64748b);
    }

    .pf-overview-value {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        font-size: 14px;
        font-weight: 700;
        color: var(--text-primary, #0f172a);
    }

    .pf-overview-sub {
        font-size: 12px;
        color: var(--text-secondary, #64748b);
        line-height: 1.4;
    }

    .pf-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1.2;
    }

    .pf-badge-teal {
        background: rgba(13, 148, 136, 0.12);
        color: #0f766e;
    }

    .pf-badge-indigo {
        background: rgba(79, 70, 229, 0.11);
        color: #4338ca;
    }

    .pf-badge-emerald {
        background: rgba(16, 185, 129, 0.12);
        color: #047857;
    }

    .pf-badge-amber {
        background: rgba(245, 158, 11, 0.14);
        color: #b45309;
    }

    .pf-badge-slate {
        background: rgba(100, 116, 139, 0.12);
        color: #475569;
    }

    .pf-divider {
        height: 1px;
        background: var(--lf-border, #e2e8f0);
        margin: 4px 0 20px;
    }

    .pf-section-heading {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--text-secondary, #64748b);
        margin-bottom: 14px;
    }

    .pf-row-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 18px;
    }

    .pf-row-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .pf-row-3 .form-group,
    .pf-row-2 .form-group {
        margin-bottom: 0;
    }

    .pf-actions {
        margin-top: 22px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .pf-pw-input {
        padding-right: 42px !important;
    }

    .pf-toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #64748b;
        cursor: pointer;
        padding: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }

    .pf-toggle-password:hover {
        color: #0d9488;
    }

    html[data-theme="dark"] .pf-overview-card,
    html[data-theme="dark"] .pf-plan-btn,
    html[data-theme="dark"] .pf-reset-link {
        background: rgba(15, 23, 42, 0.55);
        border-color: rgba(148, 163, 184, 0.22);
        color: #e2e8f0;
    }

    html[data-theme="dark"] .pf-plan-btn:hover,
    html[data-theme="dark"] .pf-reset-link:hover {
        border-color: #2dd4bf;
        color: #2dd4bf;
        background: rgba(45, 212, 191, 0.12);
    }

    html[data-theme="dark"] .pf-overview-value {
        color: #f8fafc;
    }

    html[data-theme="dark"] .pf-overview-label,
    html[data-theme="dark"] .pf-overview-sub,
    html[data-theme="dark"] .pf-section-heading {
        color: #94a3b8;
    }

    html[data-theme="dark"] .pf-divider {
        background: rgba(148, 163, 184, 0.2);
    }

    html[data-theme="dark"] .pf-badge-teal {
        background: rgba(45, 212, 191, 0.16);
        color: #5eead4;
    }

    html[data-theme="dark"] .pf-badge-indigo {
        background: rgba(129, 140, 248, 0.18);
        color: #a5b4fc;
    }

    html[data-theme="dark"] .pf-badge-emerald {
        background: rgba(52, 211, 153, 0.16);
        color: #6ee7b7;
    }

    html[data-theme="dark"] .pf-badge-amber {
        background: rgba(251, 191, 36, 0.16);
        color: #fcd34d;
    }

    html[data-theme="dark"] .pf-badge-slate {
        background: rgba(148, 163, 184, 0.18);
        color: #cbd5e1;
    }

    @media (max-width: 992px) {
        .pf-overview-grid,
        .pf-row-3 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .pf-overview-grid,
        .pf-row-3,
        .pf-row-2 {
            grid-template-columns: 1fr;
        }

        .pf-actions {
            justify-content: stretch;
        }

        .pf-actions .btn-primary {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
@php
    $initials = strtoupper(substr($user->name ?? '', 0, 1) . substr($user->lname ?? '', 0, 1)) ?: 'LF';
    $professionDisplay = $researcherTypeLabel
        ?: ($userType === 'Lawyer' ? 'Legal Practitioner' : ($userType === 'Student' ? 'Law Student' : 'Not specified'));
@endphp

<div class="pf-stack">
    <!-- Card 1: Account Overview & Personal Information -->
    <div class="content-card">
        <div class="pf-profile-head">
            <div class="pf-identity">
                <div class="pf-avatar">{{ $initials }}</div>
                <div>
                    <h1 class="card-title">Profile &amp; Account</h1>
                    <p class="card-subtitle">{{ $user->name }} {{ $user->lname }} &middot; {{ $user->email }}</p>
                </div>
            </div>
            <a href="/subscription" class="pf-plan-btn">
                <i class="fa-solid fa-crown"></i>
                <span>{{ $hasSubscription ? 'Manage Plan' : 'View Plans' }}</span>
            </a>
        </div>

        <!-- Account Overview Strip -->
        <div class="pf-overview-grid">
            <div class="pf-overview-card">
                <span class="pf-overview-label">Account Type</span>
                <div class="pf-overview-value">
                    <span class="pf-badge pf-badge-teal">
                        <i class="fa-solid fa-id-badge"></i>
                        {{ $userType ? ucfirst($userType) : 'Standard Member' }}
                    </span>
                    @if($user->isAdmin())
                        <span class="pf-badge pf-badge-indigo">
                            <i class="fa-solid fa-shield-halved"></i>
                            Admin
                        </span>
                    @endif
                </div>
                <span class="pf-overview-sub">Registered member role on Legals Forum</span>
            </div>

            <div class="pf-overview-card">
                <span class="pf-overview-label">Profession</span>
                <div class="pf-overview-value">
                    <span class="pf-badge pf-badge-indigo">
                        <i class="fa-solid fa-briefcase"></i>
                        {{ $professionDisplay }}
                    </span>
                </div>
                <span class="pf-overview-sub">Practice &amp; research specialization</span>
            </div>

            <div class="pf-overview-card">
                <span class="pf-overview-label">Subscription</span>
                <div class="pf-overview-value">
                    @if($hasSubscription)
                        <span class="pf-badge pf-badge-emerald">
                            <i class="fa-solid fa-circle-check"></i>
                            {{ $planName }}
                        </span>
                    @elseif($extensionActive || $demoActive)
                        <span class="pf-badge pf-badge-amber">
                            <i class="fa-solid fa-hourglass-half"></i>
                            {{ $extensionActive ? 'Trial Extended' : 'Demo Trial' }}
                        </span>
                    @else
                        <span class="pf-badge pf-badge-slate">
                            <i class="fa-solid fa-layer-group"></i>
                            {{ $isDemo ? 'Demo Expired' : 'Free Tier' }}
                        </span>
                    @endif
                </div>
                <span class="pf-overview-sub">
                    @if($hasSubscription)
                        @if($subExpiryDate)
                            Active &middot; {{ $subDaysRemaining }}d left (until {{ $subExpiryDate->format('M j, Y') }})
                        @else
                            Active subscription access
                        @endif
                    @elseif($extensionActive || $demoActive)
                        {{ $demoRemaining }} day{{ $demoRemaining === 1 ? '' : 's' }} remaining in trial
                    @else
                        Upgrade anytime to unlock all subscriber tools
                    @endif
                </span>
            </div>
        </div>

        <div class="pf-divider"></div>

        <!-- Alert Messages for Profile -->
        @if(session('updated'))
            <div class="alert-banner alert-banner-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('updated') }}</span>
            </div>
        @endif

        @if ($errors->default->any())
            <div class="alert-banner alert-banner-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div style="display: flex; flex-direction: column; gap: 4px;">
                    @foreach ($errors->default->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="pf-section-heading">Personal Details</div>

        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PATCH')

            <!-- Row 1: First Name, Last Name, Email Address -->
            <div class="pf-row-3">
                <div class="form-group">
                    <label for="name" class="form-label">First Name</label>
                    <div class="input-wrapper">
                        <input id="name" type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                        <i class="fa-solid fa-user input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="lname" class="form-label">Last Name</label>
                    <div class="input-wrapper">
                        <input id="lname" type="text" class="form-control" name="lname" value="{{ old('lname', $user->lname) }}" required>
                        <i class="fa-solid fa-user-tag input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-wrapper">
                        <input id="email" type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                        <i class="fa-solid fa-envelope input-icon"></i>
                    </div>
                </div>
            </div>

            <!-- Row 2: Phone Number, Country -->
            <div class="pf-row-2">
                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number</label>
                    <div class="input-wrapper">
                        <input id="phone" type="text" class="form-control" name="phone" value="{{ old('phone', $user->phone) }}">
                        <i class="fa-solid fa-phone input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="country" class="form-label">Country</label>
                    <div class="input-wrapper">
                        <select class="form-control" id="country" name="country">
                            <option value="{{ $user->country }}" selected>{{ $user->country ?: 'Select Country...' }}</option>
                        <option value="Afganistan">Afghanistan</option>
                        <option value="Albania">Albania</option>
                        <option value="Algeria">Algeria</option>
                        <option value="American Samoa">American Samoa</option>
                        <option value="Andorra">Andorra</option>
                        <option value="Angola">Angola</option>
                        <option value="Anguilla">Anguilla</option>
                        <option value="Antigua & Barbuda">Antigua & Barbuda</option>
                        <option value="Argentina">Argentina</option>
                        <option value="Armenia">Armenia</option>
                        <option value="Aruba">Aruba</option>
                        <option value="Australia">Australia</option>
                        <option value="Austria">Austria</option>
                        <option value="Azerbaijan">Azerbaijan</option>
                        <option value="Bahamas">Bahamas</option>
                        <option value="Bahrain">Bahrain</option>
                        <option value="Bangladesh">Bangladesh</option>
                        <option value="Barbados">Barbados</option>
                        <option value="Belarus">Belarus</option>
                        <option value="Belgium">Belgium</option>
                        <option value="Belize">Belize</option>
                        <option value="Benin">Benin</option>
                        <option value="Bermuda">Bermuda</option>
                        <option value="Bhutan">Bhutan</option>
                        <option value="Bolivia">Bolivia</option>
                        <option value="Bonaire">Bonaire</option>
                        <option value="Bosnia & Herzegovina">Bosnia & Herzegovina</option>
                        <option value="Botswana">Botswana</option>
                        <option value="Brazil">Brazil</option>
                        <option value="British Indian Ocean Ter">British Indian Ocean Ter</option>
                        <option value="Brunei">Brunei</option>
                        <option value="Bulgaria">Bulgaria</option>
                        <option value="Burkina Faso">Burkina Faso</option>
                        <option value="Burundi">Burundi</option>
                        <option value="Cambodia">Cambodia</option>
                        <option value="Cameroon">Cameroon</option>
                        <option value="Canada">Canada</option>
                        <option value="Canary Islands">Canary Islands</option>
                        <option value="Cape Verde">Cape Verde</option>
                        <option value="Cayman Islands">Cayman Islands</option>
                        <option value="Central African Republic">Central African Republic</option>
                        <option value="Chad">Chad</option>
                        <option value="Channel Islands">Channel Islands</option>
                        <option value="Chile">Chile</option>
                        <option value="China">China</option>
                        <option value="Christmas Island">Christmas Island</option>
                        <option value="Cocos Island">Cocos Island</option>
                        <option value="Colombia">Colombia</option>
                        <option value="Comoros">Comoros</option>
                        <option value="Congo">Congo</option>
                        <option value="Cook Islands">Cook Islands</option>
                        <option value="Costa Rica">Costa Rica</option>
                        <option value="Cote DIvoire">Cote DIvoire</option>
                        <option value="Croatia">Croatia</option>
                        <option value="Cuba">Cuba</option>
                        <option value="Curaco">Curacao</option>
                        <option value="Cyprus">Cyprus</option>
                        <option value="Czech Republic">Czech Republic</option>
                        <option value="Denmark">Denmark</option>
                        <option value="Djibouti">Djibouti</option>
                        <option value="Dominica">Dominica</option>
                        <option value="Dominican Republic">Dominican Republic</option>
                        <option value="East Timor">East Timor</option>
                        <option value="Ecuador">Ecuador</option>
                        <option value="Egypt">Egypt</option>
                        <option value="El Salvador">El Salvador</option>
                        <option value="Equatorial Guinea">Equatorial Guinea</option>
                        <option value="Eritrea">Eritrea</option>
                        <option value="Estonia">Estonia</option>
                        <option value="Ethiopia">Ethiopia</option>
                        <option value="Falkland Islands">Falkland Islands</option>
                        <option value="Faroe Islands">Faroe Islands</option>
                        <option value="Fiji">Fiji</option>
                        <option value="Finland">Finland</option>
                        <option value="France">France</option>
                        <option value="French Guiana">French Guiana</option>
                        <option value="French Polynesia">French Polynesia</option>
                        <option value="French Southern Ter">French Southern Ter</option>
                        <option value="Gabon">Gabon</option>
                        <option value="Gambia">Gambia</option>
                        <option value="Georgia">Georgia</option>
                        <option value="Germany">Germany</option>
                        <option value="Ghana">Ghana</option>
                        <option value="Gibraltar">Gibraltar</option>
                        <option value="Great Britain">Great Britain</option>
                        <option value="Greece">Greece</option>
                        <option value="Greenland">Greenland</option>
                        <option value="Grenada">Grenada</option>
                        <option value="Guadeloupe">Guadeloupe</option>
                        <option value="Guam">Guam</option>
                        <option value="Guatemala">Guatemala</option>
                        <option value="Guinea">Guinea</option>
                        <option value="Guyana">Guyana</option>
                        <option value="Haiti">Haiti</option>
                        <option value="Hawaii">Hawaii</option>
                        <option value="Honduras">Honduras</option>
                        <option value="Hong Kong">Hong Kong</option>
                        <option value="Hungary">Hungary</option>
                        <option value="Iceland">Iceland</option>
                        <option value="Indonesia">Indonesia</option>
                        <option value="India">India</option>
                        <option value="Iran">Iran</option>
                        <option value="Iraq">Iraq</option>
                        <option value="Ireland">Ireland</option>
                        <option value="Isle of Man">Isle of Man</option>
                        <option value="Israel">Israel</option>
                        <option value="Italy">Italy</option>
                        <option value="Jamaica">Jamaica</option>
                        <option value="Japan">Japan</option>
                        <option value="Jordan">Jordan</option>
                        <option value="Kazakhstan">Kazakhstan</option>
                        <option value="Kenya">Kenya</option>
                        <option value="Kiribati">Kiribati</option>
                        <option value="Korea North">Korea North</option>
                        <option value="Korea Sout">Korea South</option>
                        <option value="Kuwait">Kuwait</option>
                        <option value="Kyrgyzstan">Kyrgyzstan</option>
                        <option value="Laos">Laos</option>
                        <option value="Latvia">Latvia</option>
                        <option value="Lebanon">Lebanon</option>
                        <option value="Lesotho">Lesotho</option>
                        <option value="Liberia">Liberia</option>
                        <option value="Libya">Libya</option>
                        <option value="Liechtenstein">Liechtenstein</option>
                        <option value="Lithuania">Lithuania</option>
                        <option value="Luxembourg">Luxembourg</option>
                        <option value="Macau">Macau</option>
                        <option value="Macedonia">Macedonia</option>
                        <option value="Madagascar">Madagascar</option>
                        <option value="Malaysia">Malaysia</option>
                        <option value="Malawi">Malawi</option>
                        <option value="Maldives">Maldives</option>
                        <option value="Mali">Mali</option>
                        <option value="Malta">Malta</option>
                        <option value="Marshall Islands">Marshall Islands</option>
                        <option value="Martinique">Martinique</option>
                        <option value="Mauritania">Mauritania</option>
                        <option value="Mauritius">Mauritius</option>
                        <option value="Mayotte">Mayotte</option>
                        <option value="Mexico">Mexico</option>
                        <option value="Midway Islands">Midway Islands</option>
                        <option value="Moldova">Moldova</option>
                        <option value="Monaco">Monaco</option>
                        <option value="Mongolia">Mongolia</option>
                        <option value="Montserrat">Montserrat</option>
                        <option value="Morocco">Morocco</option>
                        <option value="Mozambique">Mozambique</option>
                        <option value="Myanmar">Myanmar</option>
                        <option value="Nambia">Nambia</option>
                        <option value="Nauru">Nauru</option>
                        <option value="Nepal">Nepal</option>
                        <option value="Netherland Antilles">Netherland Antilles</option>
                        <option value="Netherlands">Netherlands (Holland, Europe)</option>
                        <option value="Nevis">Nevis</option>
                        <option value="New Caledonia">New Caledonia</option>
                        <option value="New Zealand">New Zealand</option>
                        <option value="Nicaragua">Nicaragua</option>
                        <option value="Niger">Niger</option>
                        <option value="Nigeria">Nigeria</option>
                        <option value="Niue">Niue</option>
                        <option value="Norfolk Island">Norfolk Island</option>
                        <option value="Norway">Norway</option>
                        <option value="Oman">Oman</option>
                        <option value="Pakistan">Pakistan</option>
                        <option value="Palau Island">Palau Island</option>
                        <option value="Palestine">Palestine</option>
                        <option value="Panama">Panama</option>
                        <option value="Papua New Guinea">Papua New Guinea</option>
                        <option value="Paraguay">Paraguay</option>
                        <option value="Peru">Peru</option>
                        <option value="Phillipines">Philippines</option>
                        <option value="Pitcairn Island">Pitcairn Island</option>
                        <option value="Poland">Poland</option>
                        <option value="Portugal">Portugal</option>
                        <option value="Puerto Rico">Puerto Rico</option>
                        <option value="Qatar">Qatar</option>
                        <option value="Republic of Montenegro">Republic of Montenegro</option>
                        <option value="Republic of Serbia">Republic of Serbia</option>
                        <option value="Reunion">Reunion</option>
                        <option value="Romania">Romania</option>
                        <option value="Russia">Russia</option>
                        <option value="Rwanda">Rwanda</option>
                        <option value="St Barthelemy">St Barthelemy</option>
                        <option value="St Eustatius">St Eustatius</option>
                        <option value="St Helena">St Helena</option>
                        <option value="St Kitts-Nevis">St Kitts-Nevis</option>
                        <option value="St Lucia">St Lucia</option>
                        <option value="St Maarten">St Maarten</option>
                        <option value="St Pierre & Miquelon">St Pierre & Miquelon</option>
                        <option value="St Vincent & Grenadines">St Vincent & Grenadines</option>
                        <option value="Saipan">Saipan</option>
                        <option value="Samoa">Samoa</option>
                        <option value="Samoa American">Samoa American</option>
                        <option value="San Marino">San Marino</option>
                        <option value="Sao Tome & Principe">Sao Tome & Principe</option>
                        <option value="Saudi Arabia">Saudi Arabia</option>
                        <option value="Senegal">Senegal</option>
                        <option value="Seychelles">Seychelles</option>
                        <option value="Sierra Leone">Sierra Leone</option>
                        <option value="Singapore">Singapore</option>
                        <option value="Slovakia">Slovakia</option>
                        <option value="Slovenia">Slovenia</option>
                        <option value="Solomon Islands">Solomon Islands</option>
                        <option value="Somalia">Somalia</option>
                        <option value="South Africa">South Africa</option>
                        <option value="Spain">Spain</option>
                        <option value="Sri Lanka">Sri Lanka</option>
                        <option value="Sudan">Sudan</option>
                        <option value="Suriname">Suriname</option>
                        <option value="Swaziland">Swaziland</option>
                        <option value="Sweden">Sweden</option>
                        <option value="Switzerland">Switzerland</option>
                        <option value="Syria">Syria</option>
                        <option value="Tahiti">Tahiti</option>
                        <option value="Taiwan">Taiwan</option>
                        <option value="Tajikistan">Tajikistan</option>
                        <option value="Tanzania">Tanzania</option>
                        <option value="Thailand">Thailand</option>
                        <option value="Togo">Togo</option>
                        <option value="Tokelau">Tokelau</option>
                        <option value="Tonga">Tonga</option>
                        <option value="Trinidad & Tobago">Trinidad & Tobago</option>
                        <option value="Tunisia">Tunisia</option>
                        <option value="Turkey">Turkey</option>
                        <option value="Turkmenistan">Turkmenistan</option>
                        <option value="Turks & Caicos Is">Turks & Caicos Is</option>
                        <option value="Tuvalu">Tuvalu</option>
                        <option value="Uganda">Uganda</option>
                        <option value="United Kingdom">United Kingdom</option>
                        <option value="Ukraine">Ukraine</option>
                        <option value="United Arab Erimates">United Arab Emirates</option>
                        <option value="United States of America">United States of America</option>
                        <option value="Uraguay">Uruguay</option>
                        <option value="Uzbekistan">Uzbekistan</option>
                        <option value="Vanuatu">Vanuatu</option>
                        <option value="Vatican City State">Vatican City State</option>
                        <option value="Venezuela">Venezuela</option>
                        <option value="Vietnam">Vietnam</option>
                        <option value="Virgin Islands (Brit)">Virgin Islands (Brit)</option>
                        <option value="Virgin Islands (USA)">Virgin Islands (USA)</option>
                        <option value="Wake Island">Wake Island</option>
                        <option value="Wallis & Futana Is">Wallis & Futana Is</option>
                        <option value="Yemen">Yemen</option>
                        <option value="Zaire">Zaire</option>
                        <option value="Zambia">Zambia</option>
                        <option value="Zimbabwe">Zimbabwe</option>
                        </select>
                        <i class="fa-solid fa-earth-americas input-icon"></i>
                    </div>
                </div>
            </div>

            <div class="pf-actions">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Save Profile Changes</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Card 2: Security & Password Reset Settings -->
    <div class="content-card" id="security-settings">
        <div class="pf-security-head">
            <div>
                <h2 class="card-title">Security &amp; Password</h2>
                <p class="card-subtitle" style="margin-bottom: 0;">Update your account password or request a password reset link by email.</p>
            </div>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="pf-reset-link">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Reset via Email</span>
                </a>
            @endif
        </div>

        @if(session('password_success') || session('success'))
            <div class="alert-banner alert-banner-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('password_success') ?? session('success') }}</span>
            </div>
        @endif

        @if ($errors->password->any())
            <div class="alert-banner alert-banner-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div style="display: flex; flex-direction: column; gap: 4px;">
                    @foreach ($errors->password->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('change.password') }}">
            @csrf

            <div class="pf-row-3" style="margin-bottom: 0;">
                <div class="form-group">
                    <label for="current_password" class="form-label">Current Password</label>
                    <div class="input-wrapper">
                        <input id="current_password" type="password" class="form-control pf-pw-input" name="current_password" autocomplete="current-password" placeholder="Enter current password" required>
                        <i class="fa-solid fa-lock input-icon"></i>
                        <button type="button" class="pf-toggle-password" onclick="togglePasswordVisibility('current_password', this)" aria-label="Toggle current password visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="new_password" class="form-label">New Password</label>
                    <div class="input-wrapper">
                        <input id="new_password" type="password" class="form-control pf-pw-input" name="new_password" autocomplete="new-password" placeholder="Minimum 6 characters" required>
                        <i class="fa-solid fa-key input-icon"></i>
                        <button type="button" class="pf-toggle-password" onclick="togglePasswordVisibility('new_password', this)" aria-label="Toggle new password visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="new_confirm_password" class="form-label">Confirm New Password</label>
                    <div class="input-wrapper">
                        <input id="new_confirm_password" type="password" class="form-control pf-pw-input" name="new_confirm_password" autocomplete="new-password" placeholder="Repeat new password" required>
                        <i class="fa-solid fa-shield-halved input-icon"></i>
                        <button type="button" class="pf-toggle-password" onclick="togglePasswordVisibility('new_confirm_password', this)" aria-label="Toggle confirm password visibility">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="pf-actions">
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-key"></i>
                    <span>Update Password</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function togglePasswordVisibility(fieldId, btn) {
        var input = document.getElementById(fieldId);
        if (!input) return;
        var icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            if (icon) {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        } else {
            input.type = 'password';
            if (icon) {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    }
</script>
@endsection