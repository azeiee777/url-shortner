@extends('layouts.master')

@section('title', 'Link Analytics — TinyUrls.in')
@section('robots', 'noindex, nofollow')

@section('styles')
<style>
    .analytics-page { padding: 42px 0 80px; }
    .analytics-hero { background: linear-gradient(135deg, #07070F 0%, #17103d 58%, #301561 100%); position: relative; overflow: hidden; padding: 54px 0; }
    .analytics-hero::before { content:''; position:absolute; inset:0; background-image: radial-gradient(rgba(129,140,248,.2) 1px, transparent 1px); background-size:26px 26px; }
    .analytics-hero::after { content:''; position:absolute; width:360px; height:360px; right:-80px; top:-180px; border-radius:50%; background:#7C3AED; filter:blur(100px); opacity:.35; }
    .analytics-hero-content { position:relative; z-index:1; }
    .analytics-eyebrow { display:inline-flex; align-items:center; gap:8px; padding:6px 12px; border:1px solid rgba(255,255,255,.14); border-radius:50px; color:#C4B5FD; background:rgba(255,255,255,.06); font-size:.76rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; }
    .analytics-hero h1 { color:#fff; font-size:clamp(1.8rem,4vw,2.65rem); margin:14px 0 7px; font-weight:800; }
    .analytics-hero p { color:rgba(255,255,255,.62); margin:0; font-size:.96rem; }
    .analytics-link-chip { display:inline-flex; max-width:100%; align-items:center; gap:8px; margin-top:18px; padding:8px 12px; border:1px solid rgba(255,255,255,.12); background:rgba(255,255,255,.07); border-radius:10px; color:#EDE9FE; font-size:.82rem; font-weight:600; text-decoration:none; }
    .analytics-link-chip span { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .analytics-page .analytics-back { display:inline-flex; align-items:center; gap:7px; color:#4F46E5; text-decoration:none; font-size:.86rem; font-weight:700; padding:10px 14px; border:1px solid rgba(79,70,229,.16); border-radius:12px; background:#fff; box-shadow:0 5px 16px rgba(79,70,229,.08); transition:.2s ease; }
    .analytics-page .analytics-back:hover { transform:translateY(-2px); color:#4338CA; }
    @media (max-width: 575px) { .analytics-page { padding:26px 0 56px; } .analytics-hero { padding:42px 0; } }
</style>
@endsection

@section('content')
<section class="analytics-hero">
    <div class="container analytics-hero-content">
        <span class="analytics-eyebrow"><i class="fas fa-chart-line"></i> Link performance</span>
        <h1>Link analytics</h1>
        <p>Detailed activity and audience insights for this short link.</p>
        <a class="analytics-link-chip" href="{{ $data['link']->url }}" target="_blank" rel="noopener"><i class="fas fa-link"></i><span>{{ url($data['link']->shortened_url) }}</span><i class="fas fa-arrow-up-right-from-square"></i></a>
    </div>
</section>
<section class="analytics-page">
    <div class="container">
        <div class="mb-4"><a href="{{ route('dashboard') }}" class="analytics-back"><i class="fas fa-arrow-left"></i> Back to dashboard</a></div>
        @include('components.analytics-dashboard', ['data' => $data])
    </div>
</section>

@endsection
