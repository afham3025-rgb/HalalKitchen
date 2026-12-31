@extends('layouts.app')
@section('title', 'About')
@section('content')
<div class="container" style="max-width:820px;">
    <h2 class="section-title">About HalalKitchen</h2>
    <p>HalalKitchen is a recipe sharing web application built with Laravel for the <strong>BIIT 2305 Web Application Development</strong> group project at the International Islamic University Malaysia (IIUM).</p>
    <p>Our goal is simple: give students and families one organised place to discover and share halal recipes, with every recipe reviewed by an administrator before it is published.</p>
    <h5 class="mt-4">What you can do</h5>
    <ul>
        <li>Browse, search and filter recipes by category.</li>
        <li>Share your own recipes with a photo and a YouTube video.</li>
        <li>Rate and review recipes, and save your favourites.</li>
        <li>Admins approve recipes, manage categories and manage users.</li>
    </ul>
    <h5 class="mt-4">Built with</h5>
    <p>Laravel (MVC, routes, Eloquent, Blade), MySQL, Bootstrap 5 and JavaScript.</p>
</div>
@endsection
