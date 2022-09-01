jQuery(function(e) {
    "use strict";
    e(".loader").delay(1e3).fadeOut("slow"),
    e("#overlayer").delay(1e3).fadeOut("slow");
    e(".js-clone-nav").each(function() {
        e(this).clone().attr("class", "site-nav-wrap").appendTo(".site-mobile-menu-body")
    }),
    setTimeout(function() {
        var o = 0;
        e(".site-mobile-menu .has-children").each(function() {
            var t = e(this);
            t.prepend('<span class="arrow-collapse collapsed">'),
            t.find(".arrow-collapse").attr({
                "data-toggle": "collapse",
                "data-target": "#collapseItem" + o
            }),
            t.find("> ul").attr({
                class: "collapse",
                id: "collapseItem" + o
            }),
            o++
        })
    }, 1e3),
    e("body").on("click", ".arrow-collapse", function(o) {
        var t = e(this);
        t.closest("li").find(".collapse").hasClass("show") ? t.removeClass("active") : t.addClass("active"),
        o.preventDefault()
    }),
    e(window).resize(function() {
        e(this).width() > 768 && e("body").hasClass("offcanvas-menu") && e("body").removeClass("offcanvas-menu")
    }),
    e("body").on("click", ".js-menu-toggle", function(o) {
        var t = e(this);
        o.preventDefault(),
        e("body").hasClass("offcanvas-menu") ? (e("body").removeClass("offcanvas-menu"),
        t.removeClass("active")) : (e("body").addClass("offcanvas-menu"),
        t.addClass("active"))
    }),
    e(document).mouseup(function(o) {
        var t = e(".site-mobile-menu");
        t.is(o.target) || 0 !== t.has(o.target).length || e("body").hasClass("offcanvas-menu") && e("body").removeClass("offcanvas-menu")
    });
    var o;
    o = e("#posts").isotope({
        itemSelector: ".item",
        isFitWidth: !0
    }),
    e(window).resize(function() {
        o.isotope({
            columnWidth: ".col-sm-3"
        })
    }),
    o.isotope({
        filter: "*"
    }),
    e("#filters").on("click", "button", function(t) {
        t.preventDefault();
        var a = e(this).attr("data-filter");
        o.isotope({
            filter: a
        }),
        e("#filters button").removeClass("active"),
        e(this).addClass("active")
    });
    e(".fancybox").on("click", function() {
        var o = e(".fancybox");
        return e.fancybox.open(o, {}, o.index(this)),
        !1
    });
    !function() {
        e(window).on("resize orientationchange", function() {
            !function() {
                if (e(".jm-sticky-top").length > 0) {
                    var o = e(".jm-sticky-top");
                    Stickyfill.add(o)
                }
            }()
        }).resize()
    }();
    /*
    !function() {
        e(".site-menu-toggle");
        e("body").on("click", ".main-menu li a[href^='#'], .smoothscroll[href^='#'], .site-mobile-menu .site-nav-wrap li a", function(o) {
            o.preventDefault();
            var t = this.hash;
            e("html, body").animate({
                scrollTop: e(t).offset().top
            }, 600, "easeInOutCirc", function() {
                window.location.hash = t
            })
        })
    }();
    */
    e(".section-counter").length > 0 && e(".section-counter").waypoint(function(o) {
        if ("down" === o && !e(this.element).hasClass("ftco-animated")) {
            var t = e.animateNumber.numberStepFactories.separator(",");
            e(".number").each(function() {
                var o = e(this)
                  , a = o.data("number");
                console.log(a),
                o.animateNumber({
                    number: a,
                    numberStep: t
                }, 7e3)
            })
        }
    }, {
        offset: "95%"
    });
    //e(".selectpicker").selectpicker();
    /*e(".single-carousel").owlCarousel({
        loop: !0,
        margin: 0,
        nav: !0,
        autoplay: !0,
        items: 1,
        nav: !1,
        smartSpeed: 1e3
    });*/
    var t;
    t = [["bold", "italic", "underline", "strike"], ["blockquote", "code-block"], [{
        header: 1
    }, {
        header: 2
    }], [{
        list: "ordered"
    }, {
        list: "bullet"
    }], [{
        script: "sub"
    }, {
        script: "super"
    }], [{
        indent: "-1"
    }, {
        indent: "+1"
    }], [{
        direction: "rtl"
    }], [{
        size: ["small", !1, "large", "huge"]
    }], [{
        header: [1, 2, 3, 4, 5, 6, !1]
    }], [{
        color: []
    }, {
        background: []
    }], [{
        font: []
    }], [{
        align: []
    }], ["clean"]],
    e(".editor").length > 0 && (new Quill("#editor-1",{
        modules: {
            toolbar: t
        },
        placeholder: "Compose an epic...",
        theme: "snow"
    }),
    new Quill("#editor-2",{
        modules: {
            toolbar: t
        },
        placeholder: "Compose an epic...",
        theme: "snow"
    }))
});
