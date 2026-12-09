@extends('layouts.app')

@section('title', 'Документы — Ледовый дворец «Ижсталь»')

@section('content')
<section class="documents-section">
    <div class="container">
        <div class="section-heading doc-heading">
            <div>
                <div class="eyebrow"><span class="eyebrow-line"></span> ОФИЦИАЛЬНАЯ ИНФОРМАЦИЯ</div>
                <h2>Документы</h2>
            </div>
        </div>

        <div class="documents-grid">
            @php
                $docs = [
                    ['title' => 'Положение о порядке предоставления платных услуг с 07.09.2026 г.', 'file' => 'paid-services-regulation.pdf'],
                    ['title' => 'Перечень платных услуг с 07.09.2026 г.', 'file' => 'paid-services-list.pdf'],
                    ['title' => 'Политика в отношении обработки персональных данных', 'file' => 'personal-data-policy.pdf'],
                    ['title' => 'Устав автономного учреждения Удмуртской Республики "Ледовый дворец "Ижсталь"', 'file' => 'charter.pdf'],
                    ['title' => 'Изменения в Устав', 'file' => 'charter-amendments.pdf'],
                    ['title' => 'Положение о Комиссии по против коррупции', 'file' => 'anti-corruption-commission.pdf'],
                    ['title' => 'Антикоррупционная политика', 'file' => 'anti-corruption-policy.pdf'],
                    ['title' => 'Кодекс этики и служебного поведения работников', 'file' => 'employee-ethics-code.pdf'],
                    ['title' => 'Правила нахождения на спортивных объектах АУ УР ЛД Ижсталь', 'file' => 'sports-facility-rules.pdf'],
                    ['title' => 'Правила поведения зрителей при проведении массовых мероприятий', 'file' => 'spectator-rules.pdf'],
                    ['title' => 'Порядок бесплатного посещения участниками СВО и членами семьи', 'file' => null],
                ];
            @endphp

            @foreach($docs as $doc)
                @if($doc['file'])
                    <a href="{{ asset('documents/' . $doc['file']) }}" class="doc-card" target="_blank" rel="noopener noreferrer">
                @else
                    <div class="doc-card" aria-disabled="true" title="PDF-файл отсутствует">
                @endif
                    <div class="doc-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </div>
                    <span>{{ $doc['title'] }}</span>
                @if($doc['file'])
                    </a>
                @else
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endsection
