<div class="modal modal-med show modal_open_top_header" style="display: none;" id="myModal" tabindex="-1" role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered " role="document">
        <div class="modal-content location-popup">

            <div class="modal-header">
                <button type="button" class="btn btn-light btn-sm close_modal_header_top" data-dismiss="modal">X
                </button>
            </div>
            <div class="modal-body text-align-center">
                <h4> На данный момент магазин "Медовик" действует только в г. Москва </h4>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn-var--1 text-uppercase" data-dismiss="modal">OK
                </button>
            </div>
        </div>
    </div>
</div>
<div class="top-header-bar">
    <div class=" top-header-bar_first_row ">

        <div class="container flex-row_space-between">
            <div class="for-mobile d-none">
                <div class="d-flex align-items-center">
                    <a href="tel:{{ $ps->phone }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 20 20" fill="none">
                            <path d="M19.4503 14.678L16.6592 11.8869C15.6624 10.8901 13.9678 11.2889 13.5691 12.5847C13.2701 13.4819 12.2733 13.9803 11.3761 13.7809C9.38253 13.2825 6.69115 10.6908 6.19274 8.59746C5.8937 7.7003 6.49179 6.70349 7.38891 6.40448C8.68476 6.00576 9.08349 4.31119 8.08668 3.31438L5.29562 0.523324C4.49817 -0.174441 3.30201 -0.174441 2.60424 0.523324L0.710307 2.41726C-1.18363 4.41087 0.909668 9.69395 5.59466 14.3789C10.2797 19.0639 15.5627 21.2569 17.5563 19.2633L19.4503 17.3694C20.1481 16.5719 20.1481 15.3757 19.4503 14.678Z" fill="white"/>
                        </svg>
                    </a>
                    <svg class="open_header_location_modal " id="location_modal" data-toggle="modal" data-target="#myModal" xmlns="http://www.w3.org/2000/svg" width="13" height="18" viewBox="0 0 18 24" fill="none">
                        <path d="M9 0.75C6.81196 0.75 4.71354 1.61919 3.16637 3.16637C1.61919 4.71354 0.75 6.81196 0.75 9C0.75 13.3575 8.1 22.575 8.415 22.9725C8.48528 23.0601 8.57433 23.1308 8.67558 23.1794C8.77683 23.2279 8.8877 23.2532 9 23.2532C9.1123 23.2532 9.22317 23.2279 9.32442 23.1794C9.42567 23.1308 9.51472 23.0601 9.585 22.9725C9.9 22.575 17.25 13.3575 17.25 9C17.25 6.81196 16.3808 4.71354 14.8336 3.16637C13.2865 1.61919 11.188 0.75 9 0.75ZM9 11.25C8.40666 11.25 7.82664 11.0741 7.33329 10.7444C6.83994 10.4148 6.45542 9.94623 6.22836 9.39805C6.0013 8.84987 5.94189 8.24667 6.05764 7.66473C6.1734 7.08279 6.45912 6.54824 6.87868 6.12868C7.29824 5.70912 7.83279 5.4234 8.41473 5.30764C8.99667 5.19189 9.59987 5.2513 10.1481 5.47836C10.6962 5.70542 11.1648 6.08994 11.4944 6.58329C11.8241 7.07664 12 7.65666 12 8.25C12 9.04565 11.6839 9.80871 11.1213 10.3713C10.5587 10.9339 9.79565 11.25 9 11.25Z" fill="white"/>
                    </svg>
                </div>
            </div>
            <div class="phone-block d-flex align-items-center" style="gap: 10px">
                <a href="tel:{{ $ps->phone }}"> <i class="ico-phone ico"></i>{{ $ps->phone }}</a>
                <a href="" target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
                        <path style="fill: white" d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                    </svg>
                </a>
                <a href="" target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16">
                        <path style="fill: white" d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                    </svg>
                </a>
            </div>

            <div class="top-header-bar__right flex-row_space-between">
                <button class="open_header_location_modal flex-row_space-between" id="location_modal"
                        data-toggle="modal" data-target="#myModal" role="button">
                    <i class="ico ico-map-pin"></i> Москва
                </button>
            </div>
        </div>
    </div>
</div>
<!-- <script src="//code.jivosite.com/widget/Z0NOEs5Xmq" async></script> -->
 
<!--Start of Tawk.to Script-->
<script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/68515283b671a7190e272f78/1ituqkl2b';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
    })();
</script>
<!--End of Tawk.to Script-->

