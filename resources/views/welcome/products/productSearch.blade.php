@extends(general()->theme.'.layouts.app') @section('title')
<title>Search Product - {{general()->title}}</title>
@endsection @section('SEO')
<meta name="description" content="{!!general()->meta_description!!}" />
<meta name="keywords" content="{{general()->meta_keyword}}" />
<meta property="og:title" content="{{general()->meta_title}}" />
<meta property="og:description" content="{!!general()->meta_description!!}" />
<meta property="og:image" content="{assetUrl(general()->logo())}" />
<meta property="og:url" content="{{route('productSearch')}}" />
@endsection @push('css')
<style>
    .searchResultPage > .container-fluid { max-width: 1800px; }
    .searchResultPage .product-grid-item { padding: 4px; }
</style>
@endpush 

@section('contents')

<!-- Start of Page Header -->
<div class="page-header">
    <div class="overlayPageHeaderNew">
        <div class="container">
            <h1 class="page-title mb-0">Search Result</h1>
        </div>
    </div>
</div>
<!-- End of Page Header -->

<div class="categoryPage searchResultPage">
    <div class="container-fluid">
        <div class="products-section">
            <div class="featured-products">
                <div class="product-grids categoryProductGrid">
                    @if($products->count() > 0)
                    <div class="row">
                        @foreach($products as $product)
                        <div class="product-grid-item">
                            @include(general()->theme.'.products.includes.productCard')
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-4 mb-4">
                        {{$products->links('pagination::bootstrap-5')}}
                    </div>
                    @else
                    <div class="">
                        <h3 style="color:white;">No Result Found</h3>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection 

@push('js') 

@endpush