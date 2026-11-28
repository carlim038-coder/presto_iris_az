<x-layout>
    @if (session()->has('errorMessage'))
        <div class="alert alert-danger text-center shadow rounded w-50 mx-auto">
            {{ session('errorMessage') }}
        </div>
    @endif

    @if (session()->has('message'))
        <div class="alert alert-success text-center shadow rounded w-50 mx-auto">
            {{ session('message') }}
        </div>
    @endif

    <div class="container-fluid">
        <div class="row height-custom justify-content-center align-items-center text-center">
            <div class="col-12 pt-5">
                <h1 class="display-1 fw-bold">Presto.it</h1>
                @auth
                    <a href="{{ route('create.article') }}" class="btn btn-dark my-3">
                        {{ __('ui.createArticle') }}
                    </a>
                @endauth
            </div>
        </div>

        <div class="row height-custom justify-content-center align-items-center py-5">
            @forelse ($articles as $article)
                <div class="col-12 col-md-3 mb-4">
                    <x-card :article="$article" />
                </div>
            @empty
                <div class="col-12">
                    <h3 class="text-center">
                        {{ __('ui.noArticles') }}
                    </h3>
                </div>
            @endforelse
        </div>
    </div>
</x-layout>