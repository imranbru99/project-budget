@extends('layouts.app')

@section('title', 'Jobcost')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Jobcost</h1>
        <p>Jobcost sets a project budget, the spent amount, and the line that caused the overrun.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Budget</a>
        </div>
        <ul><li><strong>Project</strong> — stored on each Project Budget record.</li><li><strong>Budget</strong> — stored on each Project Budget record.</li><li><strong>Spent</strong> — stored on each Project Budget record.</li><li><strong>Overrun line</strong> — stored on each Project Budget record.</li></ul>
    </div>
</section>
@endsection
