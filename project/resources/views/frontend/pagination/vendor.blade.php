
{{--@if($vprods->currentPage() != $vprods->lastPage())--}}
<div class="d-flex justify-content-center align-items-center vendor-pagination" id="custom-pagination">
    <div class="pagination-style-one">
        <nav aria-label="Page navigation example">
            <ul class="pagination pagination-list">
                {{ $vprods->links() }}
            </ul>
        </nav>
    </div>
</div>
{{--@endif--}}
