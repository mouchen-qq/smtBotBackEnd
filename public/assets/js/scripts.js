(function () {
    "use strict";
  
    /* page loader */
    // function hideLoader() {
    //   const loader = document.getElementById("loader");
    //   loader.classList.add("loader-disable")
    // }
  
    // window.addEventListener("load", hideLoader);
    /* page loader */
  
  
    /* popover  */
    const popoverTriggerList = document.querySelectorAll(
      '[data-bs-toggle="popover"]'
    );
    const popoverList = [...popoverTriggerList].map(
      (popoverTriggerEl) => new bootstrap.Popover(popoverTriggerEl)
    );
  
    /* breadcrumb date range picker */
    flatpickr("#daterange", {
      mode: "range",
      dateFormat: "Y-m-d",
      defaultDate: ["2024-05-01", "2024-05-30"]
    });
    /* breadcrumb date range picker */
  
    if (document.querySelector("#hs-overlay-switcher")) {
    
      //switcher color pickers
      const pickrContainerPrimary = document.querySelector(
        ".pickr-container-primary"
      );
      const themeContainerPrimary = document.querySelector(
        ".theme-container-primary"
      );
      const pickrContainerBackground = document.querySelector(
        ".pickr-container-background"
      );
      const themeContainerBackground = document.querySelector(
        ".theme-container-background"
      );
  
      /* for theme primary */
      const nanoThemes = [
        [
          "nano",
          {
            defaultRepresentation: "RGB",
            components: {
              preview: true,
              opacity: false,
              hue: true,
  
              interaction: {
                hex: false,
                rgba: true,
                hsva: false,
                input: true,
                clear: false,
                save: false,
              },
            },
          },
        ],
      ];
      const nanoButtons = [];
      let nanoPickr = null;
      for (const [theme, config] of nanoThemes) {
        const button = document.createElement("button");
        button.innerHTML = theme;
        nanoButtons.push(button);
  
        button.addEventListener("click", () => {
          const el = document.createElement("p");
          pickrContainerPrimary.appendChild(el);
  
          /* Delete previous instance */
          if (nanoPickr) {
            nanoPickr.destroyAndRemove();
          }
  
          /* Apply active class */
          for (const btn of nanoButtons) {
            btn.classList[btn === button ? "add" : "remove"]("active");
          }
  
          /* Create fresh instance */
          nanoPickr = new Pickr(
            Object.assign(
              {
                el,
                theme,
                default: "#5c67f7",
              },
              config
            )
          );
  
          /* Set events */
          nanoPickr.on("changestop", (source, instance) => {
            let color = instance.getColor().toRGBA();
            let html = document.querySelector("html");
            html.style.setProperty(
              "--primary",
              `${Math.floor(color[0])} ${Math.floor(color[1])} ${Math.floor(
                color[2]
              )}`
            );
            html.style.setProperty(
              "--primary-rgb",
              `${Math.floor(color[0])} ,${Math.floor(color[1])}, ${Math.floor(
                color[2]
              )}`
            );
            /* theme color picker */
            localStorage.setItem(
              "primaryRGB",
              `${Math.floor(color[0])}, ${Math.floor(color[1])}, ${Math.floor(
                color[2]
              )}`
            );
            localStorage.setItem(
              "primaryRGB1",
              `${Math.floor(color[0])} ${Math.floor(color[1])} ${Math.floor(
                color[2]
              )}`
            );
            updateColors();
          });
        });
  
        themeContainerPrimary.appendChild(button);
      }
      nanoButtons[0].click();
      /* for theme primary */
  
      /* for theme background */
      const nanoThemes1 = [
        [
          "nano",
          {
            defaultRepresentation: "RGB",
            components: {
              preview: true,
              opacity: false,
              hue: true,
  
              interaction: {
                hex: false,
                rgba: true,
                hsva: false,
                input: true,
                clear: false,
                save: false,
              },
            },
          },
        ],
      ];
      const nanoButtons1 = [];
      let nanoPickr1 = null;
      for (const [theme, config] of nanoThemes) {
        const button = document.createElement("button");
        button.innerHTML = theme;
        nanoButtons1.push(button);
  
        button.addEventListener("click", () => {
          const el = document.createElement("p");
          pickrContainerBackground.appendChild(el);
  
          /* Delete previous instance */
          if (nanoPickr1) {
            nanoPickr1.destroyAndRemove();
          }
  
          /* Apply active class */
          for (const btn of nanoButtons) {
            btn.classList[btn === button ? "add" : "remove"]("active");
          }
  
          /* Create fresh instance */
          nanoPickr1 = new Pickr(
            Object.assign(
              {
                el,
                theme,
                default: "#5c67f7",
              },
              config
            )
          );
  
          /* Set events */
          nanoPickr1.on("changestop", (source, instance) => {
            let color = instance.getColor().toRGBA();
            let html = document.querySelector("html");
            html.style.setProperty(
              "--body-bg",
              `${Math.floor(color[0] + 14)}
               ${Math.floor(color[1] + 14)}
                ${Math.floor(color[2] + 14)}`
            );
            html.style.setProperty(
              "--dark-bg",
              `
              ${Math.floor(color[0])}
              ${Math.floor(color[1])}
              ${Math.floor(color[2])}
              `
            );
            html.style.setProperty(
              "--light",
              `
              ${Math.floor(color[0] + 5)}
              ${Math.floor(color[1] + 5)}
              ${Math.floor(color[2] + 5)}
              `
            );
            localStorage.removeItem("bgtheme");
            updateColors();
            html.classList.add("dark");
            html.classList.remove("light");
            html.setAttribute("data-menu-styles", "dark");
            html.setAttribute("data-header-styles", "transparent");
            document.querySelector("#switcher-dark-theme").checked = true;
            localStorage.setItem(
              "bodyBgRGB",
              `${Math.floor(color[0] + 14)}
               ${Math.floor(color[1] + 14)}
                ${Math.floor(color[2] + 14)}`
            );
            localStorage.setItem(
              "--light",
              `${Math.floor(color[0] + 5)}
               ${Math.floor(color[1] + 5)}
                ${Math.floor(color[2] + 5)}`
            );
            localStorage.setItem(
              "darkBgRGB",
              `${Math.floor(color[0])} ${Math.floor(color[1])} ${Math.floor(
                color[2]
              )}`
            );
          });
        });
        themeContainerBackground.appendChild(button);
      }
      nanoButtons1[0].click();
      /* for theme background */
    }
  
    /* Choices JS */
    document.addEventListener("DOMContentLoaded", function () {
      var genericExamples = document.querySelectorAll("[data-trigger]");
      for (let i = 0; i < genericExamples.length; ++i) {
        var element = genericExamples[i];
        new Choices(element, {
          allowHTML: true,
          placeholderValue: "This is a placeholder set in the config",
          searchPlaceholderValue: "Search",
        });
      }
    });
    /* Choices JS */
  
    /* footer year */
    document.getElementById("year").innerHTML = new Date().getFullYear();
    /* footer year */
  
    /* node waves */
    // Waves.attach(".btn-wave", ["waves-light"]);
    // Waves.init();
    /* node waves */
  
    /* card with close button */
    let DIV_BOX = ".box";
    let boxRemoveBtn = document.querySelectorAll(
      '[data-bs-toggle="box-remove"]'
    );
    boxRemoveBtn.forEach((ele) => {
      ele.addEventListener("click", function (e) {
        e.preventDefault();
        let $this = this;
        let box = $this.closest(DIV_BOX);
        box.remove();
        return false;
      });
    });
    /* card with close button */
  
    /* card with fullscreen */
    let boxFullscreenBtn = document.querySelectorAll(
      '[data-bs-toggle="box-fullscreen"]'
    );
    boxFullscreenBtn.forEach((ele) => {
      ele.addEventListener("click", function (e) {
        let $this = this;
        let box = $this.closest(DIV_BOX);
        box.classList.toggle("box-fullscreen");
        box.classList.remove("box-collapsed");
        e.preventDefault();
        return false;
      });
    });
    /* card with fullscreen */
  
    /* count-up */
    var i = 1;
    setInterval(() => {
      document.querySelectorAll(".count-up").forEach((ele) => {
        if (ele.getAttribute("data-count") >= i) {
          i = i + 1;
          ele.innerText = i;
        }
      });
    }, 10);
    /* count-up */
  
    /* back to top */
    // const scrollToTop = document.querySelector(".scrollToTop");
    // const $rootElement = document.documentElement;
    // const $body = document.body;
    // window.onscroll = () => {
    //   const scrollTop = window.scrollY || window.pageYOffset;
    //   const clientHt = $rootElement.scrollHeight - $rootElement.clientHeight;
    //   if (window.scrollY > 100) {
    //     scrollToTop.style.display = "flex";
    //   } else {
    //     scrollToTop.style.display = "none";
    //   }
    // };
    // scrollToTop.onclick = () => {
    //   window.scrollTo(0, 0);
    // };
    /* back to top */
  
    /* header dropdowns scroll */
    // var myHeadernotification = document.getElementById("header-notification-scroll");
    // new SimpleBar(myHeadernotification, { autoHide: true });
  
    /* header dropdowns scroll */
  
    
})();
  
  /* full screen */
var elem = document.documentElement;
function openFullscreen() {
if (!document.fullscreenElement && !document.webkitFullscreenElement && !document.msFullscreenElement) {
    requestFullscreen();
} else {
    exitFullscreen();
}
}
function requestFullscreen() {
if (elem.requestFullscreen) {
    elem.requestFullscreen();
} else if (elem.webkitRequestFullscreen) {
    elem.webkitRequestFullscreen();
} else if (elem.msRequestFullscreen) {
    elem.msRequestFullscreen();
}
}
function exitFullscreen() {
if (document.exitFullscreen) {
    document.exitFullscreen();
} else if (document.webkitExitFullscreen) {
    document.webkitExitFullscreen();
} else if (document.msExitFullscreen) {
    document.msExitFullscreen();
}
}
// Listen for fullscreen change event
document.addEventListener("fullscreenchange", handleFullscreenChange);
function handleFullscreenChange() {

let open = document.querySelector(".full-screen-open");
let close = document.querySelector(".full-screen-close");

if (document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement) {
    // Update icon for fullscreen mode
    close.classList.add("block");
    close.classList.remove("hidden");
    open.classList.add("hidden");
} else {
    // Update icon for non-fullscreen mode
    close.classList.remove("block");
    open.classList.remove("hidden");
    close.classList.add("hidden");
    open.classList.add("block");
}
}
/* full screen */

/* toggle switches */
let customSwitch = document.querySelectorAll(".toggle");
customSwitch.forEach((e) =>
e.addEventListener("click", () => {
    e.classList.toggle("on");
})
);
/* toggle switches */

/* header dropdown close button */

/* for cart dropdown */
const headerbtn = document.querySelectorAll(".dropdown-item-close");
headerbtn.forEach((button) => {
button.addEventListener("click", (e) => {
    e.preventDefault();
    e.stopPropagation();
    button.parentNode.parentNode.parentNode.parentNode.parentNode.remove();
    document.getElementById("cart-data").innerText = `${document.querySelectorAll(".dropdown-item-close").length
    } `;
    document.getElementById("cart-icon-badge").innerText = `${document.querySelectorAll(".dropdown-item-close").length
    }`;
    console.log(
    document.getElementById("header-cart-items-scroll").children.length
    );
    if (document.querySelectorAll(".dropdown-item-close").length == 0) {
    let elementHide = document.querySelector(".empty-header-item");
    let elementShow = document.querySelector(".empty-item");
    elementHide.classList.add("hidden");
    elementShow.classList.remove("hidden");
    }
});
});
  /* for cart dropdown */
  
  /* for notifications dropdown */
const headerbtn1 = document.querySelectorAll(".dropdown-item-close1");
headerbtn1.forEach((button) => {
    button.addEventListener("click", (e) => {
        e.preventDefault();
        e.stopPropagation();
        button.parentNode.parentNode.parentNode.parentNode.remove();
        document.getElementById("notifiation-data").innerText = `${document.querySelectorAll(".dropdown-item-close1").length
        } Unread`;
        if (document.querySelectorAll(".dropdown-item-close1").length == 0) {
        let elementHide1 = document.querySelector(".empty-header-item1");
        let elementShow1 = document.querySelector(".empty-item1");
        elementHide1.classList.add("hidden");
        elementShow1.classList.remove("hidden");
        }
    });    
});
  /* for notifications dropdown */

  $('html').on('submit', '#ajax-form', function (e) {
    e.preventDefault();
    
    //$('.ajax-form-btn')
    const $form = $(this);
    const $form_btn = $(this).find('.ajax-form-btn');
    const url = $form.attr('action');
    const method = $form.attr('method');
    const formData = $form.serialize();
    
    //add loading
    const btn_thtml = $form_btn.html();
    $form_btn.html('<span class="btn_form_loader"></span>');

    //remove prev errors
    $form.find('.error_span').remove();
    $form.find('.has-error').removeClass('has-error');

    $.ajax({
        url: url,
        method: method,
        data: formData,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            $form_btn.html(btn_thtml);
            
            if (response.status) {
                Toastify({
                    text: response.message,
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "center",
                    style: {
                        background: "linear-gradient(90deg, rgba(110,218,141,1) 0%, rgba(38,185,67,1) 100%)",
                      },
                    stopOnFocus: true,
                }).showToast();
                setTimeout(() => {
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    }else{
                        location.reload();
                    }
                }, 1500);

            } else {
                if (response.errors && typeof response.errors === 'object') {
                    $.each(response.errors, function (field, messages) {
                        const $input = $form.find(`[name="${field}"]`);
                        const $error = $(`<span class="error_span block">${messages[0]}</span>`);
                        if ($input.attr('type') === 'password') {
                            $input.addClass('has-error').closest('div').after($error);
                        }else{
                            $input.addClass('has-error').after($error);
                        }
                        
                    });
                } else if (response.error) {
                    
                    // Show other errors
                    Toastify({
                        text: response.error,
                        duration: 3000,
                        close: true,
                        gravity: "top",
                        position: "center",
                        style: {
                            background: "linear-gradient(90deg, rgba(223,117,117,1) 0%, rgba(231,22,22,1) 100%)",
                          },
                        stopOnFocus: true,
                    }).showToast();
                }
            }
        },
        error: function (response) {
            $form_btn.html(btn_thtml);
            if (response.responseJSON) {
                Toastify({
                    text: response.responseJSON.message,
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "center",
                    style: {
                        background: "linear-gradient(90deg, rgba(223,117,117,1) 0%, rgba(231,22,22,1) 100%)",
                      },
                    stopOnFocus: true,
                }).showToast();
            }else{
                Toastify({
                    text: 'خطأ فالإتصال',
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "center",
                    style: {
                        background: "linear-gradient(90deg, rgba(223,117,117,1) 0%, rgba(231,22,22,1) 100%)",
                      },
                    stopOnFocus: true,
                }).showToast();
            }
        }
    });
});
