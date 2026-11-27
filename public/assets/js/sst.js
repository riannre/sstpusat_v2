function showLoading(){
    $.blockUI({
        message:
        `<div class="d-flex justify-content-center">
            <p class="mb-0">Loading... </p>&nbsp;
            <div class="sk-wave m-0">
                <div class="sk-rect sk-wave-rect"></div> 
                <div class="sk-rect sk-wave-rect"></div> 
                <div class="sk-rect sk-wave-rect"></div> 
                <div class="sk-rect sk-wave-rect"></div> 
                <div class="sk-rect sk-wave-rect"></div>
            </div> 
        </div>`,
        timeout: 2000,
        css: {
        backgroundColor: 'transparent',
        color: '#fff',
        border: '0'
        },
        overlayCSS: {
        opacity: 0.5
        }
    });
}

function hideLoading(){
    $.unblockUI();
}

function notif(tipe,pesan,_toast = ''){

    if(tipe == 'danger'){
        tipe = 'error'
    }

    if(tipe == 'error'){
        if(typeof pesan == 'object'){
            if (pesan.status === 503) {
                pesan = 'Menu ini sedang maintenance'
            }else if (pesan.status === 404) {
                pesan = 'Routes tidak tersedia'
            }else if (pesan.status === 498) {
                pesan = 'Session Expired'
            }else if (pesan.status === 419) {
                pesan = 'CSRF token mismatch'
            }
        }
        
    }

    if(_toast == 'Y'){
        toastr.options = {
            closeButton: true,
            progressBar: true,
            preventDuplicates:true,
            positionClass: 'toast-top-right',
            timeOut: 3000
        };

        toastr[tipe](pesan);
    }else{

        Swal.fire({
            title: tipe,
            text: pesan,
            icon: tipe,
            customClass: {
              confirmButton: 'btn btn-primary waves-effect waves-light'
            },
            buttonsStyling: false
          });
    }
}

function formatMoney(amount, decimalCount = 2, decimal = ".", thousands = ",") {
    try {
        decimalCount = Math.abs(decimalCount);
        decimalCount = isNaN(decimalCount) ? 2 : decimalCount;

        const negativeSign = amount < 0 ? "-" : "";

        let i = parseInt(amount = Math.abs(Number(amount) || 0).toFixed(decimalCount)).toString();
        let j = (i.length > 3) ? i.length % 3 : 0;

        return negativeSign + (j ? i.substr(0, j) + thousands : '') + i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + thousands) + (decimalCount ? decimal + Math.abs(amount - i).toFixed(decimalCount).slice(2) : "");
    } catch (e) {
        console.log(e)
    }
}

function startTour(){

    const tourVar = new Shepherd.Tour({
    defaultStepOptions: {
        scrollTo: false,
        cancelIcon: {
        enabled: true
        }
    },
    useModalOverlay: true
    });
    
    
    setupTour(tourVar).start();
}

function setupTour(tour) {
    const backBtnClass = 'btn btn-sm btn-label-secondary md-btn-flat waves-effect waves-light',
      nextBtnClass = 'btn btn-sm btn-primary btn-next waves-effect waves-light';
    

    tour.addStep({
      title: 'TOUR',
      text: 'Selamat datang di sstpusat V2',
      attachTo: { element: '.footer-link', on: 'top' },
      buttons: [
         {
          action: tour.cancel,
          classes: backBtnClass,
          text: 'Skip'
        },
        {
          text: 'Next',
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });

    tour.addStep({
      title: 'Search',
      text: 'Ini adalah fitur search, bisa di klik atau tekan ctrl + /',
      attachTo: { element: '#navbar-search', on: 'bottom' },
      buttons: [
        {
          action: tour.cancel,
          classes: backBtnClass,
          text: 'Skip'
        },
        {
          text: 'Back',
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: 'Next',
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });
    
    tour.addStep({
      title: 'Navbar Theme',
      text: 'Ini adalah fitur untuk mengganti tema aplikasi',
      attachTo: { element: '#navbar-theme', on: 'left' },
       when: {
            show() {
                $("#tour-theme").removeClass("show");
                $("#tour-theme-menu")
                    .removeClass("show")
                    .removeAttr("data-bs-popper");
            }
     },
      buttons: [
        {
          action: tour.cancel,
          classes: backBtnClass,
          text: 'Skip'
        },
        {
          text: 'Back',
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: 'Next',
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });
    
    tour.addStep({
      title: 'Theme',
      text: 'ada 2 thema yang bisa di gundakan (Dark / Light)',
      attachTo: { element: '#tour-theme-menu', on: 'left' },
      when: {
            show() {
                $("#tour-user-toggle").removeClass("show");
                $("#tour-user-menu")
                    .removeClass("show")
                    .removeAttr("data-bs-popper");

                $("#tour-theme").addClass("show");
                $("#tour-theme-menu")
                    .addClass("show")
                    .attr("data-bs-popper");
            }
     },
      buttons: [
        {
          action: tour.cancel,
          classes: backBtnClass,
          text: 'Skip'
        },
        {
          text: 'Back',
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: 'Next',
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });

    tour.addStep({
      title: 'Navbar User',
      text: 'Ini adalah navbar user, fitur untuk mengganti posisi menu, pengaturan user, dan logout',
      attachTo: { element: '#navbar-user', on: 'left' },
       when: {
            show() {
                $("#tour-user").removeClass("show");
                $("#tour-user-menu")
                    .removeClass("show")
                    .removeAttr("data-bs-popper");

                $("#tour-theme").removeClass("show");
                $("#tour-theme-menu")
                    .removeClass("show")
                    .removeAttr("data-bs-popper");
            }
     },
      buttons: [
        {
          action: tour.cancel,
          classes: backBtnClass,
          text: 'Skip'
        },
        {
          text: 'Back',
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: 'Next',
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });


    tour.addStep({
      title: 'Posisi',
      text: 'Ini adalah fitur untuk merubah posisi menu, apakah berada diatas (Top Bar) atau berada di samping (Side Bar)',
      attachTo: { element: '#change-navbar', on: 'left' },
      when: {
            show() {
               
                    
                $("#tour-user-toggle").addClass("show");
                $("#tour-user-menu")
                    .addClass("show")
                    .Attr("data-bs-popper");
            }
     },
      buttons: [
        {
          text: 'Skip',
          classes: backBtnClass,
          action: tour.cancel
        },
        {
          text: 'Back',
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: 'Next',
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });  
    
    tour.addStep({
      title: 'Footer',
      text: 'Ini adalah Footer',
      attachTo: { element: '.footer', on: 'top' },
      when: {
            show() {
                $("#tour-user").removeClass("show");
                $("#tour-user-menu")
                    .removeClass("show")
                    .removeAttr("data-bs-popper");

               
            }
     },
      buttons: [
        {
          text: 'Skip',
          classes: backBtnClass,
          action: tour.cancel
        },
        {
          text: 'Back',
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: 'Next',
          classes: nextBtnClass,
          action: tour.next
        }
      ]
    });
    tour.addStep({
      title: 'Finish',
      text: 'Room Tour Selesai',
      attachTo: { element: '.footer-link', on: 'top' },
      buttons: [
        {
          text: 'Back',
          classes: backBtnClass,
          action: tour.back
        },
        {
          text: 'Finish',
          classes: nextBtnClass,
          action: tour.cancel
        }
      ]
    });

    return tour;
}

function validate() {
    let result = true;

    $('.required').each(function () {
        let aa = $(this);

        if (aa.val() == "" || aa.val() == null) {
            aa.addClass('is-invalid');
            result = false;
        } else {
            aa.removeClass('is-invalid');
        }
    });

    if (!result) {
        notif('info','Harap Lengkapi Form');
    }

    return result;
}

function un_validate() {
    $('.required').removeClass('is-invalid');
    return true;
}

$("input.angka").keypress(function(event) {
    return /\d/.test(String.fromCharCode(event.keyCode));
});

$("input.alpha").keypress(function(event) {

    return /[A-Z]/i.test(event.key)
});

$("input.alphanum").keypress(function(event) {

    return /[A-Z0-9]/i.test(event.key)
});

(function () {

            const creditCard = document.querySelector('.credit-card-mask'),
            phoneMask = document.querySelector('.phone-number-mask'),
            dateMask = document.querySelector('.date-mask'),
            timeMask = document.querySelector('.time-mask'),
            numeralMask = document.querySelector('.numeral-mask'),
            blockMask = document.querySelector('.block-mask'),
            delimiterMask = document.querySelector('.delimiter-mask'),
            customDelimiter = document.querySelector('.custom-delimiter-mask'),
            prefixMask = document.querySelector('.prefix-mask');

            // Credit Card
            if (creditCard) {
                new Cleave(creditCard, {
                creditCard: true,
                onCreditCardTypeChanged: function (type) {
                    if (type != '' && type != 'unknown') {
                    document.querySelector('.card-type').innerHTML =
                        '<img src="' + assetsPath + 'img/icons/payments/' + type + '-cc.png" height="28"/>';
                    } else {
                    document.querySelector('.card-type').innerHTML = '';
                    }
                }
                });
            }

            // Phone Number
            if (phoneMask) {
                new Cleave(phoneMask, {
                phone: true,
                phoneRegionCode: 'US'
                });
            }

            // Date
            if (dateMask) {
                new Cleave(dateMask, {
                date: true,
                delimiter: '-',
                datePattern: ['Y', 'm', 'd']
                });
            }

            // Time
            if (timeMask) {
                new Cleave(timeMask, {
                time: true,
                timePattern: ['h', 'm', 's']
                });
            }

            //Numeral
            if (numeralMask) {
                new Cleave(numeralMask, {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
                });
            }

            //Block
            if (blockMask) {
                new Cleave(blockMask, {
                blocks: [4, 3, 3],
                uppercase: true
                });
            }

            // Delimiter
            if (delimiterMask) {
                new Cleave(delimiterMask, {
                delimiter: '·',
                blocks: [3, 3, 3],
                uppercase: true
                });
            }

            // Custom Delimiter
            if (customDelimiter) {
                new Cleave(customDelimiter, {
                delimiters: ['.', '.', '-'],
                blocks: [3, 3, 3, 2],
                uppercase: true
                });
            }

            // Prefix
            if (prefixMask) {
                new Cleave(prefixMask, {
                prefix: '+63',
                blocks: [3, 3, 3, 4],
                uppercase: true
                });
            }
    })();


