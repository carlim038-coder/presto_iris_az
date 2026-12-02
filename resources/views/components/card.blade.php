<div class="card mx-auto card-w shadow text-center mb-3 h-100">
    <img src="{{ $article->images->isNotEmpty() ? $article->images->first()->getUrl(300, 300) : 'https://picsum.photos/200' }}"
         class="card-img-top card-img-custom"
         alt="Immagine dell'articolo {{ $article->title }}">

    <div class="card-body d-flex flex-column justify-content-between">
        <div>
            <h4 class="card-title">{{ $article->title }}</h4>
            <h5 class="card-subtitle text-body-secondary">{{ $article->price }} €</h5>
        </div>

        <div class="d-flex justify-content-evenly align-items-center mt-4">
            <a href="{{ route('article.show', compact('article')) }}" class="btn btn-primary btn-sm">
                {{ __('ui.details') }}
            </a>
            <a href="{{ route('byCategory', ['category' => $article->category]) }}" class="btn btn-outline-info btn-sm text-capitalize text-nowrap">
                {{ __("ui." . $article->category->name) }}
            </a>
        </div>
    </div>
</div>