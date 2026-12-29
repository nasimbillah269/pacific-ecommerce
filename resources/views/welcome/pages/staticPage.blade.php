{{-- Shared layout of the static pages (About Us, Our Mission). The text is in the page files, not in the database. --}}
@extends(welcomeTheme().'layouts.app') @section('title')
<title>{{websiteTitle($__env->yieldContent('pageName'))}}</title>
@endsection @section('SEO')
<meta name="title" property="og:title" content="{{websiteTitle($__env->yieldContent('pageName'))}}" />
<meta name="description" property="og:description" content="{!!general()->meta_description!!}" />
<meta name="keywords" content="{{general()->meta_keyword}}" />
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

<div class="page-header">
    <div class="overlayPageHeaderNew">
        <div class="container">
            <h1 class="page-title mb-0">@yield('pageName')</h1>
        </div>
    </div>
</div>

<div class="staticPage">
    <div class="container">
        @yield('pageText')
    </div>
</div>

@endsection
