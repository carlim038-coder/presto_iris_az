<nav class="navbar navbar-expand-lg bg-body-tertiary shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('homepage') }}">
            <img src="{{ asset('img/logo.jpg') }}" alt="Logo Presto.it" height="30">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('homepage') }}">{{ __('ui.home') }}</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('article.index') }}">{{ __('ui.allArticles') }}</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        {{ __('ui.categories') }}
                    </a>
                    <ul class="dropdown-menu">
                        @foreach ($categories as $category)
                            <li>
                                <a class="dropdown-item text-capitalize"
                                    href="{{ route('byCategory', ['category' => $category]) }}">
                                    {{ __('ui.' . $category->name) }}
                                </a>
                            </li>
                            @if (!$loop->last)
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </li>
            </ul>

            {{-- Selettore lingue --}}
            <div class="d-flex align-items-center gap-2 me-lg-3 mb-2 mb-lg-0">
                <x-_locale lang="it" />
                <x-_locale lang="en" />
                <x-_locale lang="es" />
            </div>

            {{-- Form di ricerca --}}
            <form class="d-flex me-lg-3 mb-2 mb-lg-0" role="search"
                action="{{ route('article.search') }}" method="GET">
                <input class="form-control me-2" type="search" name="query"
                    placeholder="{{ __('ui.searchPlaceholder') }}" aria-label="{{ __('ui.search') }}">
                <button class="btn btn-outline-success" type="submit">{{ __('ui.search') }}</button>
            </form>

            {{-- Zona revisore + Autenticazione a destra --}}
            <ul class="navbar-nav mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                @auth
                    @if (Auth::user()->is_revisor)
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-success btn-sm position-relative w-sm-25"
                                href="{{ route('revisor.index') }}">
                                {{ __('ui.revisorZone') }}
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ \App\Models\Article::toBeRevisedCount() }}
                                </span>
                            </a>
                        </li>
                    @endif

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            {{ __('ui.hello') }}, {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('create.article') }}">
                                    {{ __('ui.createArticle') }}
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="#"
                                    onclick="event.preventDefault(); document.getElementById('form-logout').submit();">
                                    {{ __('ui.logout') }}
                                </a>
                                <form id="form-logout" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            {{ __('ui.helloUser') }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('login') }}">{{ __('ui.login') }}</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('register') }}">{{ __('ui.register') }}</a>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>