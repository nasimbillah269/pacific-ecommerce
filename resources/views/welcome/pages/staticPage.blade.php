{{-- About Us and Our Mission. The text is edited in admin > Pages; pages/defaults holds the starting text. --}}
@extends(welcomeTheme().'layouts.app') @section('title')
<title>{{$page->seo_title?:websiteTitle($page->name)}}</title>
@endsection @section('SEO')
<meta name="title" property="og:title" content="{{$page->seo_title?:websiteTitle($page->name)}}" />
<meta name="description" property="og:description" content="{{$page->seo_description?:general()->meta_description}}" />
<meta name="keywords" content="{{$page->seo_keyword?:general()->meta_keyword}}" />
<meta name="image" property="og:image" content="{{assetUrl(general()->logo())}}" />
<meta name="url" property="og:url" content="{{url()->current()}}" />
<link rel="canonical" href="{{url()->current()}}">
@endsection
@push('css')
<style>
.staticPage { padding: 10px 0 40px; }
.staticPage h3 { margin: 28px 0 12px; font-size: 22px; font-weight: 700; color: #083c93; }
.staticPage h4 { margin: 18px 0 10px; font-size: 17px; font-weight: 700; }
.staticPage ul { margin: 0 0 12px; padding-left: 18px; list-style: disc; columns: 3 280px; column-gap: 36px; }
.staticPage li { margin-bottom: 6px; font-size: 15px; line-height: 1.5; list-style: disc; break-inside: avoid; }
</style>
@endpush

@section('contents')

<div class="page-header" @if($page->imageFile) style="background-image: url({{assetUrl($page->image())}}); background-position: center; background-size: cover; background-repeat: no-repeat;" @endif>
    <div class="overlayPageHeaderNew">
        <div class="container">
            <h1 class="page-title mb-0">{{$page->name}}</h1>
        </div>
    </div>
</div>

<div class="staticPage">
    <div class="container">
        @if($page->short_description)
        <p><b>{{$page->short_description}}</b></p>
        @endif
        {!!$page->fixedPageText()!!}
    </div>
</div>

@endsection
