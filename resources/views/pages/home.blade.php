@extends('layouts.app')

@section('title', 'Granthashala')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Hinduism</p>
        <h1>Granthashala</h1>
        <p>Granthashala shelves a title, the author, the shelf, and the person who borrowed it from the temple library.</p>
        <p>Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Library</a></div>
        <ul><li><strong>Title</strong> — recorded on each library row.</li><li><strong>Author</strong> — recorded on each library row.</li><li><strong>Shelf</strong> — recorded on each library row.</li><li><strong>Borrowed</strong> — recorded on each library row.</li><li><strong>Borrower</strong> — recorded on each library row.</li><li><strong>Returned</strong> — recorded on each library row.</li><li><strong>Subject</strong> — recorded on each library row.</li></ul>
    </div>
</section>
@endsection
