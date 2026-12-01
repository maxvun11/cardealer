<div class="col-md-6 margin_bottom">
    <a href="{{ route('carDetailPage', $category) }}">
        <div class="parallax">
            <div class="parallax-image" style="background-image: url('{{ $brand->brandImageURL }}'), url('{{ asset('images/banner.jpg') }}');">
                <div class="work_text" style="background-image: url('{{ $category->imageURL }}'), url('{{ asset('images/banner.jpg') }}'); background-position: center; background-size: cover; background-blend-mode: multiply;">
                    <h3>{{ $brand->brandName }}<br><span class="blu">{{ $category->categoryName }}</span></h3>
                </div>
            </div>
        </div>
    </a>
</div>
