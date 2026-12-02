@extends('layouts.app')

@section('title', 'Teamprogress')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Helsinki</p>
        <h1>Teamprogress</h1>
        <p>Teamprogress is a person\'s percent for the week and the sentence they would say in standup.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Progress</a>
        </div>
        <ul><li><strong>Person</strong> — stored on each Team Progress record.</li><li><strong>Week</strong> — stored on each Team Progress record.</li><li><strong>Percent</strong> — stored on each Team Progress record.</li><li><strong>Standup line</strong> — stored on each Team Progress record.</li></ul>
    </div>
</section>
@endsection
