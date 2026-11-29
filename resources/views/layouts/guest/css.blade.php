<link rel="shortcut icon" type="image/png" href="{{ asset('assets-guest') }}/images/logos/favicon.svg" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets-guest') }}/libs/owl.carousel/dist/assets/owl.carousel.min.css">
<link rel="stylesheet" href="{{ asset('assets-guest') }}/libs/aos-master/dist/aos.css">
<link rel="stylesheet" href="{{ asset('assets-guest') }}/css/styles.css" />

{{-- Custom Plum Aesthetic & Poppins Theme Overrides --}}
<style>
    :root {
        --bs-font-sans-serif: 'Poppins', sans-serif;
        --bs-body-font-family: 'Poppins', sans-serif;
        font-family: 'Poppins', sans-serif;

        --color-plum-darkest: #190F1D;
        --color-plum-deep:    #301B35;
        --color-plum-rich:    #713C75;
        --color-plum-primary: #C77DCE;
        --color-plum-soft:    #E7A9E8;
        --color-plum-mist:    #F9EFFA;

        --bs-primary: #C77DCE;
        --bs-primary-rgb: 199, 125, 206;
        --bs-secondary: #301B35;
        --bs-secondary-rgb: 48, 27, 53;
        --bs-dark: #190F1D;
        --bs-dark-rgb: 25, 15, 29;
        --bs-light-gray: #F9EFFA;
        --bs-light-gray-rgb: 249, 239, 250;
        --bs-link-hover-color: #C77DCE;
    }

    body, button, input, select, textarea, h1, h2, h3, h4, h5, h6, .btn, .navbar, .header {
        font-family: 'Poppins', sans-serif !important;
    }

    body {
        color: #301B35;
    }

    .bg-primary {
        background-color: #C77DCE !important;
    }

    .text-primary {
        color: #C77DCE !important;
    }

    .border-primary {
        border-color: #C77DCE !important;
    }

    .bg-light-gray {
        background-color: #F9EFFA !important;
    }

    .bg-dark {
        background-color: #190F1D !important;
    }

    /* Primary buttons */
    .btn-primary, .btn[style*="--bs-primary"] {
        background-color: #C77DCE !important;
        border-color: #C77DCE !important;
        color: #ffffff !important;
    }

    .btn-primary:hover, .btn[style*="--bs-primary"]:hover {
        background-color: #713C75 !important;
        border-color: #713C75 !important;
        color: #ffffff !important;
    }

    .btn-dark {
        background-color: #301B35 !important;
        border-color: #301B35 !important;
        color: #ffffff !important;
    }

    .btn-dark:hover {
        background-color: #713C75 !important;
        border-color: #713C75 !important;
        color: #ffffff !important;
    }

    .badge.text-bg-dark {
        background-color: #301B35 !important;
        color: #ffffff !important;
    }

    .badge.bg-primary {
        background-color: #C77DCE !important;
        color: #ffffff !important;
    }

    /* Header & Navbar border top */
    .header.border-primary {
        border-top-color: #C77DCE !important;
    }

    /* Links hover */
    a:hover, .header-link:hover {
        color: #C77DCE !important;
    }

    /* Selection highlight */
    ::selection {
        background-color: #C77DCE;
        color: #ffffff;
    }
</style>
