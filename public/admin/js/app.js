!function ($) {
    "use strict";

    function resetTopnavDropdowns() {
        var topnav = document.getElementById("topnav-menu-content");

        if (!topnav) {
            return;
        }

        var links = topnav.getElementsByTagName("a");

        for (var i = 0; i < links.length; i++) {
            if ("nav-item dropdown active" === links[i].parentElement.getAttribute("class")) {
                links[i].parentElement.classList.remove("active");
                links[i].nextElementSibling.classList.remove("show");
            }
        }
    }

    var defaultSidebarSize = document.body.getAttribute("data-sidebar-size");

    $("#side-menu").metisMenu();

    $(window).on("load", function () {
        $(".switch").on("switch-change", function () {
            toggleWeather();
        });

        if (window.innerWidth >= 1024 && window.innerWidth <= 1366) {
            document.body.setAttribute("data-sidebar-size", "sm");
        }
    });

    $(".vertical-menu-btn").on("click", function (event) {
        event.preventDefault();
        $("body").toggleClass("sidebar-enable");

        if ($(window).width() < 992) {
            return;
        }

        if (defaultSidebarSize == null) {
            var currentSize = document.body.getAttribute("data-sidebar-size");
            document.body.setAttribute("data-sidebar-size", currentSize == null || currentSize === "lg" ? "sm" : "lg");
            return;
        }

        if (defaultSidebarSize === "md") {
            document.body.setAttribute(
                "data-sidebar-size",
                document.body.getAttribute("data-sidebar-size") === "md" ? "sm" : "md"
            );
            return;
        }

        document.body.setAttribute(
            "data-sidebar-size",
            document.body.getAttribute("data-sidebar-size") === "sm" ? "lg" : "sm"
        );
    });

    $("#sidebar-menu a").each(function () {
        var currentUrl = window.location.href.split(/[?#]/)[0];

        if (this.href === currentUrl) {
            $(this).addClass("active");
            $(this).parent().addClass("mm-active");
            $(this).parent().parent().addClass("mm-show");
            $(this).parent().parent().prev().addClass("mm-active");
            $(this).parent().parent().parent().addClass("mm-active");
            $(this).parent().parent().parent().parent().addClass("mm-show");
            $(this).parent().parent().parent().parent().parent().addClass("mm-active");
        }
    });

    $(document).ready(function () {
        if ($("#sidebar-menu").length > 0 && $("#sidebar-menu .mm-active .active").length > 0) {
            var offset = $("#sidebar-menu .mm-active .active").offset().top;

            if (offset > 300) {
                offset -= 300;
                $(".vertical-menu .simplebar-content-wrapper").animate({ scrollTop: offset }, "slow");
            }
        }
    });

    $(".navbar-nav a").each(function () {
        var currentUrl = window.location.href.split(/[?#]/)[0];

        if (this.href === currentUrl) {
            $(this).addClass("active");
            $(this).parent().addClass("active");
            $(this).parent().parent().addClass("active");
            $(this).parent().parent().parent().addClass("active");
            $(this).parent().parent().parent().parent().addClass("active");
            $(this).parent().parent().parent().parent().parent().addClass("active");
        }
    });

    (function () {
        var topnav = document.getElementById("topnav-menu-content");

        if (!topnav) {
            return;
        }

        var links = topnav.getElementsByTagName("a");

        for (var i = 0; i < links.length; i++) {
            links[i].onclick = function (event) {
                if (event.target.getAttribute("href") === "#") {
                    event.target.parentElement.classList.toggle("active");
                    event.target.nextElementSibling.classList.toggle("show");
                }
            };
        }

        window.addEventListener("resize", resetTopnavDropdowns);
    })();

    (function () {
        [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]')).map(function (trigger) {
            return new bootstrap.Tooltip(trigger);
        });

        [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]')).map(function (trigger) {
            return new bootstrap.Popover(trigger);
        });

        var delay = $(this).attr("data-delay") ? $(this).attr("data-delay") : 100;
        var time = $(this).attr("data-time") ? $(this).attr("data-time") : 1200;

        $('[data-plugin="counterup"]').each(function () {
            $(this).counterUp({ delay: delay, time: time });
        });
    })();

    $(window).on("load", function () {
        $("#status").fadeOut();
        $("#preloader").delay(350).fadeOut("slow");
    });

    Waves.init();
}(jQuery);
