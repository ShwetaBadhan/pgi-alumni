@extends('frontend.layout.master')
@section('title', 'Membership Portal | PGI Alumni')
@section('content')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap');

        .pgi-portal {
            --ink: #14263a;
            --teal: #1b1973;
            --teal-soft: #e4f1f0;
            --gold: #c8963e;
            --gold-soft: #fbf3e2;
            --paper: #f4f6f8;
            --line: #dde3ea;
            --muted: #64748b;
            --green: #17693a;
            font-family: 'DM Sans', sans-serif;
            background: var(--paper);
            padding: 48px 0 64px;
            color: var(--ink);
        }

        .pgi-portal .shell {
            max-width: 1080px;
            margin: 0 auto;
        }

        .portal-intro {
            text-align: center;
            margin-bottom: 36px;
        }

        .portal-intro h4 {
            font-family: 'Fraunces', serif;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .portal-intro p {
            color: var(--muted);
            font-size: 16px;
            max-width: 640px;
            margin: 0 auto;
            line-height: 1.55;
        }

        .path-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 36px;
        }

        .path-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 28px 24px;
            display: flex;
            flex-direction: column;
            position: relative;
            box-shadow: 0 1px 2px rgba(20, 38, 58, .04);
            transition: border-color .15s, box-shadow .15s, transform .15s;
        }

        .path-card:hover {
            border-color: var(--teal);
            box-shadow: 0 10px 28px rgba(20, 38, 58, .10);
            transform: translateY(-3px);
        }

        .path-card.featured {
            border: 1.5px solid var(--gold);
            background: var(--gold-soft);
        }

        .path-ico {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: var(--teal);
            color: #fff;
            display: grid;
            place-items: center;
            margin-bottom: 16px;
        }

        .path-card.featured .path-ico {
            background: var(--gold);
        }

        .path-ico svg {
            width: 24px;
            height: 24px;
        }

        .path-tag {
            display: inline-block;
            align-self: flex-start;
            font-size: 12.5px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: var(--teal);
            background: var(--teal-soft);
            border-radius: 20px;
            padding: 4px 12px;
            margin-bottom: 12px;
        }

        .path-card.featured .path-tag {
            color: #7a5a1e;
            background: #f6e7c6;
        }

        .path-card h5 {
            font-family: 'Fraunces', serif;
            font-size: 20px;
            font-weight: 700;
            margin: 0 0 8px;
            line-height: 1.3;
        }

        .path-card .desc {
            font-size: 14.5px;
            color: var(--muted);
            line-height: 1.55;
            margin: 0 0 14px;
        }

        .path-id {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: var(--ink);
            background: var(--paper);
            border: 1px dashed var(--line);
            border-radius: 10px;
            padding: 9px 12px;
            margin-bottom: 18px;
        }

        .path-id b {
            font-family: 'Fraunces', serif;
            color: var(--teal);
        }

        .path-list {
            list-style: none;
            padding: 0;
            margin: 0 0 18px;
        }

        .path-list li {
            display: flex;
            gap: 8px;
            align-items: flex-start;
            font-size: 14px;
            color: var(--ink);
            margin-bottom: 7px;
        }

        .path-list li svg {
            flex: none;
            width: 16px;
            height: 16px;
            color: var(--green);
            margin-top: 2px;
        }

        .path-btn {
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 18px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            background: var(--teal);
            color: #fff;
            border: 0;
            cursor: pointer;
            transition: background .15s;
        }

        .path-btn:hover {
            background: #4a478f;
            color: #fff;
        }

        .path-card.featured .path-btn {
            background: var(--gold);
        }

        .path-card.featured .path-btn:hover {
            background: #a87c2f;
            color: #fff;
        }

        .path-btn svg {
            width: 16px;
            height: 16px;
        }

        .path-alt {
            margin-top: 10px;
            font-size: 13.5px;
            color: var(--muted);
            text-align: center;
        }

        .path-alt a {
            color: var(--teal);
            font-weight: 600;
            text-decoration: none;
        }

        /* ID reference strip */
        .ref-strip {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 20px 24px;
            margin-bottom: 28px;
        }

        .ref-strip h6 {
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 12px;
        }

        .ref-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 26px;
        }

        .ref-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--muted);
        }

        .ref-item code {
            font-family: 'Fraunces', serif;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--teal);
            background: var(--teal-soft);
            border-radius: 6px;
            padding: 3px 8px;
        }

        /* Help */
        .portal-help {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 18px 22px;
            font-size: 15px;
        }

        .portal-help svg {
            flex: none;
            width: 22px;
            height: 22px;
            color: var(--teal);
            margin-top: 2px;
        }

        .portal-help p {
            margin: 0 0 4px;
        }

        .portal-help p:last-child {
            margin: 0;
        }

        .portal-help a {
            color: var(--teal);
            font-weight: 600;
        }

        @media (max-width: 900px) {
            .path-grid {
                grid-template-columns: 1fr;
            }

            .pgi-portal {
                padding: 28px 0 44px;
            }
        }
    </style>

    <!-- Breadcrumb -->
    <div class="rbt-breadcrumb-default ptb--100 ptb_md--50 ptb_sm--30 bg-gradient-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-inner text-center">
                        <h2 class="title">Membership Portal</h2>
                        <ul class="page-list">
                            <li class="rbt-breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li>
                                <div class="icon-right"><i class="feather-chevron-right"></i></div>
                            </li>
                            <li class="rbt-breadcrumb-item active">Membership Portal</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pgi-portal">
        <div class="container">
            <div class="shell">

                <div class="portal-intro">
                    <h4>How would you like to proceed?</h4>
                    <p>Choose the option that describes you best. Each path takes you to the right form — you will not have
                        to fill anything twice.</p>
                </div>

                <div class="path-grid">

                    <!-- PATH 1: Existing PCAAS Member -->
                    <div class="path-card featured">
                        <div class="path-ico">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                        </div>
                        <span class="path-tag">Recommended for old members</span>
                        <h5>I was already a PCAAS member</h5>
                        <p class="desc">You registered on the old PCAAS website and have a Member ID like
                            <strong>PCAAS1434</strong>.</p>
                        
                        <ul class="path-list">
                            <li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>Search by Member ID, name, email or phone</li>
                            <li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>Set a new password — no payment needed</li>
                            <li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>Get logged in instantly with your old ID</li>
                        </ul>
                        <a href="{{ route('alumni.membership') }}" class="path-btn">
                            Find My Member ID
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                        <div class="path-alt">Already reactivated? <a href="{{ route('alumni-login') }}">Login here</a>
                        </div>
                    </div>

                    <!-- PATH 2: New Senior Citizen -->
                    <div class="path-card">
                        <div class="path-ico">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <span class="path-tag">Senior citizen / faculty</span>
                        <h5>I am a new senior member</h5>
                        <p class="desc">You did PGIMER senior residency / faculty work, or you searched but your old record
                            was <strong>not found</strong>.</p>
                        
                        <ul class="path-list">
                            <li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>Fill the registration form once</li>
                          
                            <li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>Complete payment via UPI</li>
                        </ul>
                        <a href="{{ route('registration-new', ['senior' => 1]) }}" class="path-btn">
                            Register as Senior Member
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                        <div class="path-alt">Not sure? <a href="{{ route('alumni.membership') }}">Search your old record
                                first</a></div>
                    </div>

                    <!-- PATH 3: PG Student / Alumni -->
                    <div class="path-card">
                        <div class="path-ico">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                            </svg>
                        </div>
                        <span class="path-tag">MD / MS / DM / PhD students</span>
                        <h5>I am a PG student / alumni</h5>
                        <p class="desc">You completed or are pursuing a postgraduate course (MD, MS, DM, MCh, PhD, MDS) at
                            PGIMER.</p>
                        
                        <ul class="path-list">
                            <li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>Standard alumni registration form</li>
                            <li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>Membership fee + optional summit add-on</li>
                            <li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>Admin approval after payment verification</li>
                        </ul>
                        <a href="{{ route('registration-new') }}" class="path-btn">
                            Register as Student / Alumni
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>

                </div>

               

                <!-- Help -->
                <div class="portal-help">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                        <path
                            d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z">
                        </path>
                    </svg>
                    <div>
                        <p><strong>Still not sure which option is right for you?</strong></p>
                        <p>Try <a href="{{ route('alumni.membership') }}">Find your Member ID</a> first — if your record
                            appears, you are an existing member. If not, register as a new senior member.</p>
                        <p>Call <a href="tel:9463654426">9463654426</a> or WhatsApp <a
                                href="https://wa.me/6280606365">6280606365</a> for help.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection