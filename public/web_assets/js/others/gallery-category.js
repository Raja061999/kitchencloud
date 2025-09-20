let response_data ;
// let currentURL = window.location.href;
$.ajax({
    url: `${route_path}/api/v1/gallery/withCaption`,
    headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
    method: "GET",
    dataType: "json",
    async: "true",
})
    .then((data) => {
        response_data = data;
        let gallery_category = data
        .map((e, index) => {
            return `<button class="filter btn filter_btn" data-gal-cat-id="gal-cat-${e.id}" data-active-pen='none' data-filter=".cat${e.id}">${capitalizeFirstLetter(e.category)}</button>`;
        })
        .join("");
        $("#gallery_category").append(
            `<button class="filter btn filter_btn " data-gal-cat-id="gal-cat-0" data-active-pen='none' data-filter="all">All</button>` +
                gallery_category
        );
        if($('#gallery_type_id').val() =='0'){
            $('button[data-filter="all"]').addClass('active');
            appendGalleryItems(data);
        }else{
            $(`[data-filter=".cat${$('#gallery_type_id').val()}"]`).addClass('active');
            appendFilterData($('#gallery_type_id').val(),data);
        }
    })
    .fail((jqXHR, textStatus, errorThrown) => {
        console.error("Error: " + textStatus + " - " + errorThrown);
    });

function appendGalleryItems(data) {
    let gallery_sub_category = data
        .map((e, index) => {
            return e.gallery_category
                .map((cat) => {
                    return cat.images
                        .map((catImg) => {
                            return ` <div class="gal_cat cat${e.id} col-md-4 col-6" data-myorder="${cat.id}">
                                    <div class="party_status">
                                    <a href="${s3ImagePath}${catImg}" data-fancybox="images">
                                    <img src="${s3ImagePath}${catImg}" class="img-fluid filter_img_radius" alt="">
                                            <div class="party_details">
                                            <div class="party_name">${capitalizeFirstLetter(cat.caption)}</div>
                                            <div class="party_year">${cat.year}</div>
                                        </div>
                                        </a>
                                    </div>
                                    </div> `;
                        })
                        .join(" ");
                })
                .join(" ");
        })
        .join(" ");
    $("#set_filter_data").empty().append(gallery_sub_category);
    $(".gal_cat").addClass("zoomin-gallery");

    $('[data-fancybox="images"]').fancybox({
        baseClass: "myFancyBox",
        thumbs: {
            autoStart: true,
            axis: "x",
        },
        beforeLoad: addOverflowHidden,
        afterClose: removeOverflowHidden
    });
}

$(document).on("click", ".filter_btn", function (e) {
    let galCatId = e.target.dataset.galCatId;
    const parts = galCatId.split('-');
    const lastPart = parts[parts.length - 1];
    $(".filter_btn").removeClass("active");
    $(this).addClass("active");
    let filterValue = $(this).data("filter");
    if(filterValue == 'all'){
        appendGalleryItems(response_data)
    }else{
        appendFilterData(lastPart, response_data);
    }
    // history.pushState(null, null, currentURL.replace(/(\d+)(?=[^\d]*$)/, lastPart))
    // window.location.href = currentURL.replace(/(\d+)(?=[^\d]*$)/, lastPart);
});

function appendFilterData(catId, data) {
    let gallery_filter_category = data
        .map((e, index) => {
            return e.gallery_category
                .map((cat, index) => {
                    return cat.images
                        .map((catImg, index) => {
                            if( catId == e.id ){
                                let return_data;
                                if( index == 0){
                                    return_data = ` <div class="gal_cat cat${e.id} col-md-4 col-6" data-myorder="${cat.id}">
                                    <div class="party_status">
                                    <a href="${s3ImagePath}${catImg}" data-fancybox="cat${cat.id}" >
                                    <img src="${s3ImagePath}${catImg}" class="img-fluid filter_img_radius" alt="" onClick="return fancyOnClick('cat${cat.id}')">
                                            <div class="party_details">
                                            <div class="party_name">${capitalizeFirstLetter(cat.caption)}</div>
                                            <div class="party_year">${cat.year}</div>
                                        </div>
                                        </a>
                                    </div>
                                    </div> `;
                                }else{
                                    return_data =  ` <div class="gal_cat cat${e.id} col-md-4 col-6" data-myorder="${cat.id}" style="display: none;" >
                                    <div class="party_status">
                                    <a href="${s3ImagePath}${catImg}" data-fancybox="cat${cat.id}" >
                                    <img src="${s3ImagePath}${catImg}" class="img-fluid filter_img_radius" alt="">
                                            <div class="party_details">
                                            <div class="party_name">${capitalizeFirstLetter(cat.caption)}</div>
                                            <div class="party_year">${cat.year}</div>
                                        </div>
                                        </a>
                                    </div>
                                    </div> `;
                                }
                                return return_data;
                            }
                        })
                        .join(" ");
                })
                .join(" ");
        })
        .join(" ");
    $("#set_filter_data").empty().append(gallery_filter_category);
    $(".gal_cat").removeClass("zoomin-gallery");
}
function capitalizeFirstLetter(str) {
    if (!str) {
        return str;
    }
    return str.charAt(0).toUpperCase() + str.slice(1);
}
// Function to add the class when Fancybox is opened
function addOverflowHidden() {
    $('html').css({'overflow': 'hidden'});
}
// Function to remove the class when Fancybox is closed
function removeOverflowHidden() {
    $('html').css({'overflow': 'auto'});
}
// Initialize Fancybox with events
function fancyOnClick(catName) {
    $('html').css({'overflow': 'hidden'});
    $('[data-fancybox="'+catName+'"]').fancybox({
        baseClass: "myFancyBox",
        thumbs: {
            autoStart: true,
            axis: "x",
        },
        beforeLoad: addOverflowHidden,
        afterClose: removeOverflowHidden,
    });
}
