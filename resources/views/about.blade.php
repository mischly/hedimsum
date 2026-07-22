@extends('layouts.app')

@section('title', 'About Us - He Dimsum')
@section('page-title', 'ABOUT US')

@section('styles')
<style>
    .about-title {
        text-align: center;
        padding: 24px 16px 0;
    }
    .about-title h1 {
        color: #D0021B;
        font-weight: 900;
        font-size: 26px;
        letter-spacing: 1px;
        margin-bottom: 0;
    }
    .about-title .cursive {
        font-family: 'Pacifico', cursive;
        color: #F5A623;
        font-size: 28px;
        display: block;
        margin-top: -4px;
    }

    .timeline-wrapper {
        position: relative;
        padding: 30px 12px;
    }
    .timeline-line {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 50%;
        width: 3px;
        background: #D0021B;
        transform: translateX(-50%);
    }
    .timeline-item {
        position: relative;
        display: flex;
        margin-bottom: 24px;
    }
    .timeline-item.right {
        flex-direction: row-reverse;
    }
    .timeline-side {
        width: 48%;
    }
    .timeline-dot {
        position: absolute;
        top: 10px;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid #D0021B;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        z-index: 2;
    }

    .milestone-card {
        border-radius: 12px;
        padding: 14px;
        font-size: 11.5px;
        color: #fff;
    }
    .milestone-card.yellow { background: #F5A623; }
    .milestone-card.red { background: #D0021B; }
    .milestone-card .year {
        font-weight: 800;
        font-size: 13px;
        margin-bottom: 6px;
        display: block;
    }
    .milestone-card p {
        margin-bottom: 10px;
        line-height: 1.5;
    }
    .milestone-btn {
        background: #fff;
        border: none;
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 10.5px;
        font-weight: 700;
    }
    .milestone-card.yellow .milestone-btn { color: #F5A623; }
    .milestone-card.red .milestone-btn { color: #D0021B; }

    .milestone-image img {
        width: 100%;
        height: 213px;
        object-fit: cover;
        border-radius: 12px;
    }
</style>
@endsection

@section('content')

<div class="about-title">
    <h1>HE! DIMSUM</h1>
    <span class="cursive">Perjalanan Kami</span>
</div>

<div class="timeline-wrapper">
    <div class="timeline-line"></div>

    @foreach ($milestones as $index => $item)
        <div class="timeline-item {{ $index % 2 == 0 ? 'left' : 'right' }}">
            <div class="timeline-side">
                @if ($item['type'] === 'text')
                    <div class="milestone-card {{ $item['color'] }}">
                        <span class="year">{{ $item['year'] }} — {{ $item['title'] }}</span>
                        <p>{{ $item['description'] }}</p>
                        @if (!empty($item['button']))
                            <button class="milestone-btn">{{ $item['button'] }}</button>
                        @endif
                    </div>
                @else
                    <div class="milestone-image">
                        <img src="{{ asset('images/'.$item['image']) }}" alt="{{ $item['title'] }}">
                    </div>
                @endif
            </div>
            <div class="timeline-dot">🥟</div>
            <div class="timeline-side"></div>
        </div>
    @endforeach
</div>

@endsection