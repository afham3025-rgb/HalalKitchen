@extends('layouts.app')
@section('title', 'Halal Guidelines')
@section('content')
<div class="container" style="max-width:820px;">
    <h2 class="section-title">Halal Guidelines</h2>
    <p>HalalKitchen only publishes recipes that follow Shariah requirements. Every author must tick a halal declaration, and every recipe is reviewed by an admin before it appears publicly.</p>

    <div class="row g-4 my-2">
        <div class="col-md-6">
            <div class="card info-card"><div class="card-header"><i class="bi bi-check-circle"></i> Allowed</div>
                <div class="card-body"><ul class="mb-0">
                    <li>Halal-certified meat and poultry</li>
                    <li>Seafood, vegetables, fruit, grains and dairy</li>
                    <li>Halal-certified sauces, gelatine, food colouring and flavourings</li>
                    <li>Non-alcoholic alternatives (for example vinegar made for cooking)</li>
                </ul></div></div>
        </div>
        <div class="col-md-6">
            <div class="card info-card"><div class="card-header"><i class="bi bi-x-circle"></i> Not allowed</div>
                <div class="card-body"><ul class="mb-0">
                    <li>Pork and any pork-derived ingredient (lard, non-halal gelatine)</li>
                    <li>Alcohol, wine, beer or cooking wine</li>
                    <li>Meat that is not slaughtered according to Islamic rules</li>
                    <li>Any ingredient or method that is clearly haram</li>
                </ul></div></div>
        </div>
    </div>

    <h5 class="mt-4">How approval works</h5>
    <ol>
        <li>A member submits a recipe and ticks the halal declaration.</li>
        <li>The recipe is saved as <strong>pending</strong> and is only visible to its author and admins.</li>
        <li>An admin checks the ingredients and either <strong>approves</strong> or <strong>rejects</strong> it.</li>
        <li>If a member edits an approved recipe, it goes back to pending for another check.</li>
    </ol>
    <p class="meta">Reference: Department of Standards Malaysia, MS 1500:2019 Halal food - General requirements, and the JAKIM Malaysia Halal Portal.</p>
</div>
@endsection
