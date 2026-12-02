@extends('layouts.app')

@section('title', 'Tafsirdesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Tafsirdesk</h1>
        <p>Tafsirdesk stores a note on one ayah, the mufassir you read, and the point you intend to teach from that note.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Tafsir</a></div>
        <ul><li><strong>Ayah</strong> — recorded on each tafsir row.</li><li><strong>Mufassir</strong> — recorded on each tafsir row.</li><li><strong>Read</strong> — recorded on each tafsir row.</li><li><strong>Point to teach</strong> — recorded on each tafsir row.</li><li><strong>Volume</strong> — recorded on each tafsir row.</li><li><strong>Will teach</strong> — recorded on each tafsir row.</li><li><strong>Excerpt</strong> — recorded on each tafsir row.</li></ul>
    </div>
</section>
@endsection
