@php
    $cardKind = \App\Support\ProductPresentation::kind($cardProduct);
    $cardType = \App\Support\ProductPresentation::label($cardKind);
@endphp
@if($cardType)
    <div class="product-card-type">{{ $cardType }}</div>
@endif
@if($cardKind === \App\Support\ProductPresentation::ENTRY)
    <div class="product-card-badges">
        <span>ДСТУ</span>
        <span>Гарантія</span>
        <span>Покриття</span>
    </div>
@endif
