<div class="d-flex justify-content-between align-items-center vendors-pagination" id="custom-pagination">
    <div class="pagination-style-one">
        <nav aria-label="Page navigation example">
            <ul class="pagination">

{{--                {{ $arr->links() }}--}}
                {{ $arr->withQueryString()->links('vendor.pagination.custom')}}


            </ul>
        </nav>
    </div>
</div>
