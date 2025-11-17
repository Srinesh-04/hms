"use strict";

var Main = (function () {
  const $html = $("html");
  const $win = $(window);
  const $app = $("#app");
  const $sidebar = $("#sidebar");
  const $aside = $(".app-aside");
  const $navbar = $(".navbar-collapse > .nav");

  const MEDIAQUERY = {
    desktopXL: 1200,
    desktop: 992,
    tablet: 768,
    mobile: 480,
  };

  // ✅ Auto Update Current Year
  $(".current-year").text(new Date().getFullYear());

  // =====================================
  // ✅ SIDEBAR HANDLER
  // =====================================
  function sidebarHandler() {
    $sidebar.on("click", "a", function (e) {
      const $link = $(this);
      const $next = $link.next("ul");

      if ($next.length) {
        e.preventDefault();
        $next.slideToggle(200);
        $link.parent().toggleClass("open").siblings().removeClass("open").children("ul").slideUp(200);
      }
    });

    // Mobile toggler
    $(".sidebar-mobile-toggler").on("click", function () {
      $app.toggleClass("sidebar-open");
    });

    $(document).on("click", function (e) {
      if (!$(e.target).closest("#sidebar, .sidebar-mobile-toggler").length) {
        $app.removeClass("sidebar-open");
      }
    });
  }

  // =====================================
  // ✅ NAVBAR HANDLER
  // =====================================
  function navbarHandler() {
    const collapseButton = $("#menu-toggler");

    function adjustNavbarHeight() {
      const pageHeight = $win.innerHeight() - $("header").outerHeight();
      if (isSmallDevice()) {
        $navbar.css({ height: pageHeight });
      } else {
        $navbar.css({ height: "auto" });
      }
    }

    adjustNavbarHeight();
    $win.on("resize", adjustNavbarHeight);

    // Collapse click outside
    $(document).on("click", function (e) {
      if (!$navbar.is(e.target) && $navbar.has(e.target).length === 0 && $(".navbar-collapse").hasClass("in")) {
        collapseButton.trigger("click");
      }
    });
  }

  // =====================================
  // ✅ TOOLTIP & POPOVER
  // =====================================
  function tooltipAndPopoverHandler() {
    $("[data-toggle='tooltip']").tooltip();
    $("[data-toggle='popover']").popover();
  }

  // =====================================
  // ✅ THEME & SETTINGS
  // =====================================
  function settingsHandler() {
    const defaultSettings = {
      fixedHeader: true,
      fixedSidebar: true,
      closedSidebar: false,
      fixedFooter: false,
      theme: "theme-1",
    };

    let appSettings = { ...defaultSettings };

    if ($.cookie) {
      const saved = $.cookie("clip-setting");
      if (saved) appSettings = JSON.parse(saved);
    }

    applySettings(appSettings);

    $("input[name='setting-theme']").on("change", function () {
      const theme = $(this).val();
      appSettings.theme = theme;
      applySettings(appSettings);
    });

    $("#fixed-header, #fixed-sidebar, #closed-sidebar, #fixed-footer").on("change", function () {
      const id = this.id;
      appSettings[id.replace("fixed-", "")] = $(this).is(":checked");
      applySettings(appSettings);
    });

    function applySettings(settings) {
      $app.toggleClass("app-navbar-fixed", settings.fixedHeader);
      $app.toggleClass("app-sidebar-fixed", settings.fixedSidebar);
      $app.toggleClass("app-sidebar-closed", settings.closedSidebar);
      $app.toggleClass("app-footer-fixed", settings.fixedFooter);
      $("#skin_color").attr("href", `assets/css/themes/${settings.theme}.css`);
      switchLogo(settings.theme);
      $.cookie("clip-setting", JSON.stringify(settings));
    }

    function switchLogo(theme) {
      const darkThemes = ["theme-2", "theme-3", "theme-5", "theme-6"];
      const logo = darkThemes.includes(theme)
        ? "assets/images/logo2.png"
        : "assets/images/logo.png";
      $(".navbar-brand img").attr("src", logo);
    }
  }

  // =====================================
  // ✅ GO TOP BUTTON
  // =====================================
  function goTopHandler() {
    $(".go-top").on("click", function (e) {
      e.preventDefault();
      $("html, body").animate({ scrollTop: 0 }, "slow");
    });
  }

  // =====================================
  // ✅ CUSTOM SELECTS & SCROLL
  // =====================================
  function enhanceUI() {
    if (!isMobile()) {
      $(".perfect-scrollbar").each(function () {
        $(this).perfectScrollbar({ suppressScrollX: true });
      });
    }

    $("select.cs-select").each(function () {
      new SelectFx(this);
    });
  }

  // =====================================
  // ✅ HELPER FUNCTIONS
  // =====================================
  function isMobile() {
    return /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
      navigator.userAgent
    );
  }

  function isSmallDevice() {
    return $win.width() < MEDIAQUERY.desktop;
  }

  // =====================================
  // ✅ INIT FUNCTION
  // =====================================
  return {
    init: function () {
      sidebarHandler();
      navbarHandler();
      tooltipAndPopoverHandler();
      settingsHandler();
      goTopHandler();
      enhanceUI();
    },
  };
})();
