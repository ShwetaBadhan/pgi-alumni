@extends('frontend.layout.master')
@section('title', 'Find Your Member ID | PGI Alumni')
@section('content')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap');

        .pgi-find {
            --ink: #14263a;
            --teal: #1b1973;
            --gold: #c8963e;
            --paper: #f4f6f8;
            --line: #dde3ea;
            --muted: #64748b;
            font-family: 'DM Sans', sans-serif;
            background: var(--paper);
            padding: 48px 0 64px;
            color: var(--ink);
        }

        .pgi-find .shell {
            max-width: 860px;
            margin: 0 auto;
        }

        .pgi-find h4 {
            font-family: 'Fraunces', serif;
            font-size: 30px;
            font-weight: 700;
        }

        .pgi-find .sub {
            color: var(--muted);
            margin-bottom: 28px;
        }

        .find-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 1px 2px rgba(20, 38, 58, .04);
        }

        .find-input {
            width: 100%;
            height: 52px;
            padding: 0 16px;
            font-size: 16px;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            outline: 0;
        }

        .find-input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 4px rgba(27, 25, 115, .12);
        }

        .btn-find {
            width: 100%;
            padding: 15px;
            background: var(--teal);
            color: #fff;
            border: 0;
            border-radius: 10px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 14px;
        }

        .btn-find:hover {
            background: #4a478f;
        }

        .member-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 12px;
            background: #fff;
        }

        .member-row .mid {
            font-weight: 700;
            color: var(--teal);
        }

        .member-row .meta {
            color: var(--muted);
            font-size: 14px;
        }

        .btn-claim {
            padding: 10px 22px;
            background: var(--gold);
            color: #fff;
            border: 0;
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-claim:hover {
            color: #fff;
            background: #a87c2f;
        }

        .notfound {
            text-align: center;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 34px;
        }

        .btn-new {
            display: inline-block;
            margin-top: 14px;
            padding: 13px 28px;
            background: var(--teal);
            color: #fff;
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none;
        }

        .empty-note {
            color: var(--muted);
            text-align: center;
            padding: 20px 0;
        }

        @media(max-width:575px) {
            .member-row {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="pgi-find">
        <div class="container">
            <div class="shell">
                <div class="text-center mb-4">
                    <h4>Find Your Member ID</h4>
                    <p class="sub">If you were already registered on the old PCAAS website, search your details below and
                        reactivate your account instantly — no payment needed.</p>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="find-card mb-4">
                    <form method="POST" action="{{ route('alumni.membership.search') }}">
                        @csrf
                        <label class="fl mb-2" style="font-weight:600;">Enter your Member ID, Name, Email or Phone</label>
                        <input class="find-input" type="text" name="search_term" value="{{ $searchTerm ?? '' }}"
                            placeholder="e.g. PCAAS1434 / Dr. Sharma / email@example.com / 9876543210" required
                            minlength="3">
                        <button type="submit" class="btn-find">Search My Record</button>
                    </form>
                </div>

                @if ($results !== null)
                    @if ($results->count())
                        <h5 style="font-weight:700; margin-bottom:14px;">{{ $results->count() }} record(s) found — click "Claim" on
                            yours:</h5>
                        @foreach ($results as $r)
                            <div class="member-row">
                                <div>
                                    <div class="mid">{{ $r->old_member_id ?: 'No ID' }}</div>
                                    <div style="font-weight:600;">
                                        {{ trim($r->title . ' ' . $r->first_name . ' ' . $r->middle_name . ' ' . $r->last_name) }}</div>
                                    <div class="meta">{{ $r->department }} {{ $r->email ? ' • ' . $r->email : '' }}
                                        {{ $r->phone ? ' • ' . $r->phone : '' }}</div>
                                </div>
                                <a href="{{ route('alumni.membership.claim.form', $r->id) }}" class="btn-claim">Claim Membership</a>
                            </div>
                        @endforeach
                        <p class="empty-note">Can't find your record?
                            <a href="{{ route('alumni.register.create', ['senior' => 1]) }}">Register as New Senior Member</a>
                            | <a href="{{ route('alumni.register.create') }}">New Student Registration</a>
                        </p>
                    @else
                        <div class="notfound">
    <h5 style="font-weight:700;">No record found for "{{ $searchTerm }}"</h5>
    <p class="sub mb-0">You may be registering on the new platform for the first time.</p>
    <a href="{{ route('alumni.register.create', ['senior' => 1]) }}" class="btn-new">Register as New Senior Member</a>
    <p class="empty-note">Or <a href="{{ route('alumni.member-portal') }}">choose a different registration path</a></p>
</div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection