 <div class="d-flex justify-content-center align-items-center" id="custom-pagination">
    <div class="pagination-style-one">
        <nav aria-label="Page navigation example">
            <ul class="pagination ctm-pagination">
                {{ $prods->withQueryString()->links('vendor.pagination.custom')}}
            </ul>
        </nav>
    </div>
</div>
