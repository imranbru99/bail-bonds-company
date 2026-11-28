@extends('layouts.app')

@section('title', 'Bondhaven Bail Bonds')
@section('meta_description', 'Houston bail bonds with transparent premiums, collateral checklists, and ERP-tracked court dates — so families are not guessing at midnight intake.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Bondhaven<br>Bail Bonds</h1>
        <p>Houston bail bonds with transparent premiums, collateral checklists, and ERP-tracked court dates — so families are not guessing at midnight intake.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a bond intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View bond services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bondhaven posts felony and misdemeanor bonds, accepts collateral, coordinates surety paperwork, and schedules court-date check-ins across Harris County.</p>
        <div class="grid-3">
            @foreach([
                ['felony-bond','Felony Bond','Premium clarity and collateral options.','https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1600&q=80'],
                ['collateral-intake','Collateral Intake','Photo-logged property custody.','https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80'],
                ['court-date-check-in','Court Date Check-In','Reminders before appearance day.','https://images.unsplash.com/photo-1505664194779-8beaceb93744?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Houston calls Bondhaven</h2>
        <p class="lede">A bonds office that treats premiums, collateral photos, and court reminders as one case file — not sticky notes beside a fax machine.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>24/7 licensed intake</h3>
                <p>Night desks walk families through premiums and collateral without jargon.</p>
            </div>
            <div class="panel">
                <h3>Court-date discipline</h3>
                <p>Reminders and appearance notes live on the same bond record.</p>
            </div>
            <div class="panel">
                <h3>ERP-run cases</h3>
                <p>Clients, collateral inventory, invoices, and appointments share one stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Bondhaven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Open bonds</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>42</strong> Court flags</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
