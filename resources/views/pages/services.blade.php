@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bondhaven posts felony and misdemeanor bonds, accepts collateral, coordinates surety paperwork, and schedules court-date check-ins across Harris County.</p>
        <div class="grid-3">
            @foreach([
                ['felony-bond','Felony Bond','https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1600&q=80'],
                ['misdemeanor-bond','Misdemeanor Bond','https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80'],
                ['collateral-intake','Collateral Intake','https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=1600&q=80'],
                ['immigration-bond-assist','Immigration Bond Assist','https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=1600&q=80'],
                ['payment-plan-bond','Payment Plan Bond','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['court-date-check-in','Court Date Check-In','https://images.unsplash.com/photo-1436450412740-6b98866ca484?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
