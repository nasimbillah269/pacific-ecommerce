@if($products->count() > 0)
<ul>
    @foreach($products as $product)
    <li>
        <a href="{{route('productView',$product->slug?:Str::slug($product->name))}}" >
        <div class="row">
            <div class="col-2" style="text-align: center;">
                <img src="{{assetUrl($product->image())}}" alt="Search Product" loading="lazy">
            </div>
            <div class="col-8">
                <p>{{Str::limit($product->name,60)}}</p>
            </div>
            <div class="col-2" style="text-align: end;">
                <span>{{priceFullFormat($product->final_price)}}</span>
            </div>
        </div>
        </a>
    </li>
    @endforeach
</ul>
@else
<p class="searchResultEmpty">No product found</p>
@endif
