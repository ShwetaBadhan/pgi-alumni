@extends('frontend.layout.master')
@section('title', 'Registrations Closed | PGI Alumni')
@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap');

    :root {
        --ink: #14263a; --teal: #1b1973; --teal-soft: #e4f1f0;
        --gold: #c8963e; --gold-soft: #fbf3e2;
        --paper: #f4f6f8; --line: #dde3ea; --muted: #64748b; --danger: #b3261e;
    }

    .closed-page {
        font-family: 'DM Sans', sans-serif;
        background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px 20px;
    }

    .closed-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(20, 38, 58, 0.08);
        border: 1px solid var(--line);
        max-width: 560px;
        width: 100%;
        overflow: hidden;
        text-align: center;
    }

    .closed-header {
        background: var(--teal);
        color: #fff;
        padding: 32px 24px;
    }

    .closed-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.15);
        display: grid;
        place-items: center;
        margin: 0 auto 16px;
        font-size: 40px;
    }

    .closed-header h1 {
        font-family: 'Fraunces', serif;
        font-size: 28px;
        margin: 0 0 6px;
        font-weight: 700;
    }

    .closed-header p {
        margin: 0;
        font-size: 15px;
        opacity: 0.9;
    }

    .closed-body {
        padding: 32px 28px;
    }

    .closed-body h5 {
        font-family: 'Fraunces', serif;
        font-size: 20px;
        color: var(--ink);
        margin: 0 0 10px;
    }

    .closed-body p {
        color: var(--muted);
        font-size: 15px;
        line-height: 1.6;
        margin: 0 0 20px;
    }

    .info-box {
        background: var(--gold-soft);
        border: 1px solid #ecd9ab;
        border-left: 4px solid var(--gold);
        border-radius: 12px;
        padding: 16px 18px;
        margin-bottom: 24px;
        text-align: left;
    }

    .info-box h6 {
        font-family: 'Fraunces', serif;
        color: var(--ink);
        margin: 0 0 6px;
        font-size: 16px;
    }

    .info-box p {
        margin: 0;
        font-size: 14px;
        color: #5b4a22;
        line-height: 1.5;
    }

    .contact-row {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .contact-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 22px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 15px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .contact-btn.primary {
        background: var(--teal);
        color: #fff;
    }
    .contact-btn.primary:hover {
        background: #2d2b8a;
        color: #fff;
    }

    .contact-btn.outline {
        background: #fff;
        color: var(--teal);
        border: 1.5px solid var(--teal);
    }
    .contact-btn.outline:hover {
        background: var(--teal-soft);
    }

    @media (max-width: 576px) {
        .closed-header h1 { font-size: 24px; }
        .closed-body { padding: 24px 20px; }
        .contact-row { flex-direction: column; }
    }
</style>

<div class="closed-page">
    <div class="closed-card">
        <div class="closed-header">
            <div class="closed-icon">
                <i class="feather-lock"></i>
            </div>
            <h1 class="text-white">Registrations Closed</h1>
            <p>PGI Alumni Society</p>
        </div>

        <div class="closed-body">
            <h5>Registration window is now closed</h5>
            <p>
                Thank you for your interest in joining the PGI Alumni Society. 
                The registration period for the current cycle has ended.
            </p>

            <div class="info-box">
                <h6><i class="feather-info" style="margin-right: 6px;"></i> What's Next?</h6>
                <p>
                    Please check back later for the next registration cycle, 
                    or contact our support team for any queries regarding your existing membership.
                </p>
            </div>

            <div class="contact-row">
                <a href="tel:9056958409" class="contact-btn primary">
                    <i class="feather-phone"></i> Call Support
                </a>
                <a href="https://wa.me/919056958409" target="_blank" class="contact-btn outline">
                    <i class="feather-message-circle"></i> WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

@endsection