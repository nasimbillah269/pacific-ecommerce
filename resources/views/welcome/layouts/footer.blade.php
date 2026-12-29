<!-- ===== FOOTER ===== -->
<footer class="site-footer">
  <div class="container">
    <div class="footer-logo mb-2">
        <!--SKY <small style="font-size:.6rem;display:block;font-weight:400;">KNITING THE FUTURE</small>-->
        <img src="{{assetUrl('welcome/images/Sky.png')}}" alt="footer logo" />
    </div>
    <div class="text-center footer-social mb-4">

    @if(!App\Models\General::first()->facebook_link == null)
        <a href="{{ App\Models\General::first()->facebook_link }}"
           target="_blank"
           style="background-color:#1877F2; color:#fff;">
            <i class="fa-brands fa-facebook-f"></i>
        </a>
    @endif


    @if(!App\Models\General::first()->youtube_link == null)
        <a href="{{ App\Models\General::first()->youtube_link }}"
           target="_blank"
           style="background-color:#FF0000; color:#fff;">
            <i class="fa-brands fa-youtube"></i>
        </a>
    @endif


    @if(!App\Models\General::first()->linkedin_link == null)
        <a href="{{ App\Models\General::first()->linkedin_link }}"
           target="_blank"
           style="background-color:#0A66C2; color:#fff;">
            <i class="fa-brands fa-linkedin-in"></i>
        </a>
    @endif


    <!-- WhatsApp -->
    <a href="https://wa.me/8801722955573"
       target="_blank"
       rel="noopener noreferrer"
       style="background-color:#25D366; color:#fff;"
       aria-label="WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>


    <!-- Shopping Bag -->
    <!--<a href="#"-->
    <!--   style="background-color:#333333; color:#fff;"-->
    <!--   aria-label="Shopping Bag">-->
    <!--    <i class="fa-solid fa-bag-shopping"></i>-->
    <!--</a>-->

</div>

    <div class="row justify-content-center text-center text-md-start g-4 footer-contact">
      <div class="col-md-3">
        <h6>Address</h6>
        <p class="mb-0 footer-line"><span class="footer-item">Boardbazar, National University-1704,</span> <span class="footer-item">Gazipur City</span></p>
        <a href="https://maps.app.goo.gl/uSLz2ibZMv5RQRHC8" target="_blank" class="d-inline-block mt-2 small findmap">Find us on map</a>
      </div>
      <div class="col-md-6">
        <div class="row justify-content-center g-4 footer-contact-inner">
          <div class="col-md-6">
            <h6>Phone</h6>
            <p class="mb-0 footer-line footer-sep"><a class="footer-item" href="tel:+8801722955573">+880 1722-955573</a> <a class="footer-item" href="tel:+8801824242129">+880 1824-242129</a></p>
          </div>
          <div class="col-md-6">
            <h6>Email</h6>
            <p class="mb-0 footer-line footer-sep"><a class="footer-item" href="mailto:info@pacificnit.com">info@pacificnit.com</a> <a class="footer-item" href="mailto:pacificnit24@gmail.com">pacificnit24@gmail.com</a></p>
          </div>
          <div class="col-12 d-flex justify-content-center justify-content-md-start gap-2 footer-page-col">
            <a class="footer-page-btn" href="{{route('aboutUs')}}">About Us</a>
            <a class="footer-page-btn" href="{{route('ourMission')}}">Our Mission</a>
          </div>
        </div>
      </div>
    </div>

    {{-- Same four featured categories as the home page, with their sub categories --}}
    @php
        $footerCategories = App\Models\Attribute::latest()
            ->where('type', 0)
            ->where('status', 'active')
            ->where('fetured', true)
            ->with(['subctgs' => function($q){ $q->where('status', 'active')->orderBy('id'); }])
            ->limit(4)
            ->get();
    @endphp
    @if($footerCategories->count() > 0)
    <div class="row footer-categories">
      @foreach($footerCategories as $footerCtg)
      <div class="col-md-3 footer-ctg">
        <div class="footer-ctg-head">
          <h6><a href="{{ route('productCategory', $footerCtg->slug ?: Str::slug($footerCtg->name)) }}">{{ $footerCtg->name }}</a></h6>
          @if($footerCtg->subctgs->count() > 0)
          <button type="button" class="footer-ctg-toggle collapsed d-md-none" data-bs-toggle="collapse" data-bs-target="#footerCtg{{ $footerCtg->id }}" aria-expanded="false" aria-controls="footerCtg{{ $footerCtg->id }}" aria-label="{{ $footerCtg->name }} sub categories"></button>
          @endif
        </div>
        @if($footerCtg->subctgs->count() > 0)
        <ul id="footerCtg{{ $footerCtg->id }}" class="footer-ctg-list collapse d-md-block">
          @foreach($footerCtg->subctgs as $footerSub)
          <li><a href="{{ route('productCategory', $footerSub->slug ?: Str::slug($footerSub->name)) }}">{{ $footerSub->name }}</a></li>
          @endforeach
        </ul>
        @endif
      </div>
      @endforeach
    </div>
    @endif

    <div class="footer-bottom">
      © 2018-2026 Pacific Nit All Rights Reserved. | Design &amp; Developed by <a href="#">Natore-IT</a>
    </div>
  </div>
</footer>
