@extends('layouts.app')

@section('title', 'Cardwall')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Colombo</p>
        <h1>Cardwall</h1>
        <p>Cardwall is a card on a column: todo, doing, or done, with an owner.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Board</a>
        </div>
        <ul><li><strong>Card</strong> — stored on each Task Board record.</li><li><strong>Column</strong> — stored on each Task Board record.</li><li><strong>Owner</strong> — stored on each Task Board record.</li><li><strong>Note</strong> — stored on each Task Board record.</li></ul>
    </div>
</section>
@endsection
