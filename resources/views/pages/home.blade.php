@extends('layouts.app')

@section('title', 'Milemark Motors')
@section('meta_description', 'Phoenix used cars with multipoint inspections, trade appraisals, and finance desks — every VIN, recon job, and sale tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Milemark<br>Motors</h1>
        <p>Phoenix used cars with multipoint inspections, trade appraisals, and finance desks — every VIN, recon job, and sale tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a test drive</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See dealership services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Milemark handles used vehicle retail, multipoint inspections, trade-ins, recon packages, finance desks, and delivery appointments across the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['used-vehicle-sale','Used Vehicle Sale','Inspected inventory with deal notes.','https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80'],
                ['trade-in-appraisal','Trade-In Appraisal','Photo comps on the customer file.','https://images.unsplash.com/photo-1485291571150-772bcfc10da5?auto=format&fit=crop&w=1600&q=80'],
                ['finance-desk','Finance Desk','Lender routing with deal status.','https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Phoenix buys Milemark</h2>
        <p class="lede">A lot that publishes inspection notes and recon status before you sit in the finance office.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Inspection-first inventory</h3>
                <p>Each unit lists what passed and what was repaired.</p>
            </div>
            <div class="panel">
                <h3>Trade desks that document</h3>
                <p>Appraisals attach photos and market comps to the deal.</p>
            </div>
            <div class="panel">
                <h3>ERP-run sales floor</h3>
                <p>Recon, holds, and invoices stay on one VIN record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Milemark ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>68</strong> Units on lot</div>
                    <div class="metric"><strong>$412k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Recon open</div>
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
