@extends('dashboard.layout')
@push('css')
    <link rel="stylesheet" href={{ asset('css/categories.css') }}>
    <link rel="stylesheet" href={{ asset('css/paginate.css') }}>
    <link rel="stylesheet" href={{ asset('css/succesMessage.css') }}>
@endpush
@section('body')
    <div class="categories">
        @if (session('success'))
            <div class="successDiv">
                <div class="success">{{ session('success') }}</div>
                <div class="opacity"></div>
            </div>
        @endif
        <header>
            <h2>Categories</h2>
            <button class="add">add new category <span>+</span></button>
            <div class="addCategory">
                <button class="close">X</button>
                <form action={{ url('dashboard/category/add') }} method="POST" enctype="multipart/form-data">
                    @csrf
                    <label for="name">choose name *</label>
                    <input type="text" required name="name" placeholder="name">
                    <p>choose image *</p>
                    <label for="image">add +</label>
                    <input type="file" required id="image" name="image" accept=".jpeg, .png, .jpg, .gif, .svg">
                    <img src="" alt="choosen img" class="imgView">
                    <label for="parent_id">choose section</label>
                    <select name="parent_id">
                        <option value="" class="main">- main section</option>
                        @foreach ($parents as $parent)
                            <option value={{ $parent->id }}>- {{ $parent->name }}</option>
                        @endforeach
                    </select>
                    <input type="submit" value="Save" class="save">
                </form>
            </div>
        </header>
        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="content">
            <div class="categoryHead">
                <h3>name</h3>
                <h3>image</h3>
                <h3></h3>
            </div>
            @foreach ($all as $category)
                <div class="category">
                    <h3>{{ $category->name }}</h3>
                    <img src={{ asset('storage/images/' . $category->image) }} />
                    <div class="buttons">
                        <button class="delete" id={{ $category->id }}>Delete</button>
                        <div class="deleteForm">
                            <form method="post" action={{ Route('admin.category.delete') }}>
                                @method('delete')
                                @csrf
                                <input type="hidden" required name="id" value={{ $category->id }}>
                                <p class="deletePara">are you sure for delete <span>{{ $category->name }}</span> this will delete all related categories and products</p>
                                <button class="cancel" id={{ $category->id }}>Cancel</button>
                                <input type="submit" value="Yes">
                            </form>
                        </div>
                        <a class="edit" href={{ Route('admin.category.edit.index', ['id' => $category->id]) }}>Edit</a>
                    </div>
                </div>
            @endforeach
        </div>
        @if ($all->lastPage() !== 1)
        <div class="paginate">
            @if (!$all->onFirstPage())
                <a href={{ $all->previousPageUrl() }} class="previous">Previous</a>
            @endif
            <div class="pages">
                @foreach ($all->getUrlRange(1, $all->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="{{ $page == $all->currentPage() ? 'active' : '' }}">
                        {{ $page }}
                    </a>
                @endforeach
            </div>
            @if ($all->hasMorePages())
                <a href={{ $all->nextPageUrl() }} class="previous">next</a>
            @endif
        </div>
        @endif
    </div>
    <script src={{ asset('js/category.js') }}></script>
    <script src={{ asset('js/image.js') }}></script>
    <script src={{ asset('js/sessionStorage.js') }}></script>
    <script src={{ asset('js/succesMessage.js') }}></script>
@endsection
