jQuery(function ($) {

    /* ---------------------------
      FIX: COUNTDOWN FUNCTIONS
    ---------------------------- */

    function formatDateForClock(val) {
        return val.replace(/-/g, "/"); // 2026-02-14 → 2026/02/14
    }

    function initClock(dateStr) {

        // REPLACE THE CLOCK COMPLETELY (FORCE RESET)
        let newClock = $('<div id="clock" data-date="' + dateStr + '"></div>');
        $("#clock").replaceWith(newClock);

        // REINIT COUNTDOWN
        newClock.countdown(dateStr, function (event) {
            $(this).html(event.strftime(''
                + '<div class="box"><div><div class="time">%D</div> <span>Days</span></div></div>'
                + '<div class="box"><div><div class="time">%H</div> <span>Hours</span></div></div>'
                + '<div class="box"><div><div class="time">%M</div> <span>Mins</span></div></div>'
                + '<div class="box"><div><div class="time">%S</div> <span>Secs</span></div></div>'
            ));
        });
    }


    // INITIALIZE COUNTDOWN ON PAGE LOAD
    if ($("#clock").length) {
        let initial = $("#clock").data("date").toString();
        initClock(initial);
    }

    /* ---------------------------
       FLOATING FORM
    ---------------------------- */

    function applyDefaultIfEmpty(input, selector, type = "text") {
        let val = input.val().trim();
        let def = input.data("default");

        if (val === "") {
            input.val(def);
            if (type === "text") $(selector).text(def);
            if (type === "date") $("#clock").attr("data-date", def);
            if (type === "image") $(".static-hero-img-inner img").attr("src", def);
        }
    }

    /* ---------------------------
       LIVE TEXT + TITLE UPDATE
    ---------------------------- */

    $("[name='wedding_title']").on("input blur", function () {
        applyDefaultIfEmpty($(this), ".slide-title h2", "text");
        $(".slide-title h2").text($(this).val());
    });

    $("[name='wedding_text']").on("input blur", function () {
        applyDefaultIfEmpty($(this), ".slide-text p", "text");
        $(".slide-text p").text($(this).val());
    });

    /* ---------------------------
       LIVE DATE UPDATE (FIXED)
    ---------------------------- */

    $(document).on("input change blur", "input[name='wedding_date']", function () {
        let val = $(this).val().trim();
        let def = $(this).data("default");

        if (val === "") val = def;

        let formatted = val.replace(/-/g, "/"); // correct format

        initClock(formatted); // FULL RESTART
    });


    /* ---------------------------
       LIVE IMAGE URL UPDATE
    ---------------------------- */

    $("[name='wedding_image']").on("input blur", function () {
        applyDefaultIfEmpty($(this), null, "image");
        $(".static-hero-img-inner img").attr("src", $(this).val());
    });

    /* ---------------------------
       LIVE FILE UPLOAD PREVIEW
    ---------------------------- */

    $("input[name='wedding_image_file']").on("change", function () {
        let file = this.files[0];
        if (!file) return;

        let reader = new FileReader();
        reader.onload = function (e) {
            $(".static-hero-img-inner img").attr("src", e.target.result);
        };
        reader.readAsDataURL(file);
    });

    /* ---------------------------
       SAVE BUTTON (AJAX + FILES)
    ---------------------------- */

    $("#wb-form").on("submit", function (e) {
        e.preventDefault();

        let formData = new FormData(this);
        formData.append("action", "save_wedding_data");
        formData.append("nonce", weddingAjax.nonce);

        $.ajax({
            url: weddingAjax.ajax_url,
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                alert("Saved!");
            }
        });
    });


});
