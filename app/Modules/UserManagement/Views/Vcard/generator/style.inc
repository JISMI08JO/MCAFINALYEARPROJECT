@import url("https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@200;300;400;500;600;700;800;900&display=swap");
:root {
    --primary: {{MAIN_COLOR}};
    --secondary: {{SECOND_COLOR}};
    --light: {{THIRD_COLOR}};
    --title: #020177;
    --dark: #000000;
    --white: #ffffff;
    --bodyBg: #d9d9d9;
    --fontFamilyPrimary:"Open Sans", sans-serif !important;
    --fontFamilySecondary:"Poppins", sans-serif !important;
}

body {
    font-family: var(--fontFamilyPrimary);
    font-size: 15px;
    line-height: 150%;
    color: var(--dark);
    background: var(--bodyBg);
    /* background: linear-gradient(to bottom, #fff9c4, #ffe082, #ffc107); */
    background-size: cover;
    background-attachment: fixed;
    box-sizing: border-box;
    margin: auto;
    box-sizing: border-box;
    display: block;
    position: relative;
}

body::before {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    content: "";
    width: 100%;
}

#business-card {
    max-width: 400px;
    padding: 10px 10px 0px 10px;
    margin: auto;
    display: block;
    position: relative;
    margin-bottom: 30px;
}

.main-card-sec {
    position: relative;
    margin-top: 15px;
    overflow: hidden;
}
.primary-background {
    background-color: var(--primary) !important;
}

.secondary-background {
    background-color: var(--secondary) !important;
}

h1 {
    font-size: 24px;
    font-family: var(--fontFamilySecondary);
    font-weight: normal;
    line-height: 25px;
    margin: 0px;
    text-align: left;
    z-index: 999;
    position: relative;
    margin-top: 10px;
    /*text-transform: uppercase;*/
    /* letter-spacing: 0px !important;
    text-shadow: 0 0 12px #ed8728; */
}

h2 {
    font-size: 30px;

}

h3 {
    font-size: 24px;
    font-family: var(--fontFamilySecondary);
}

@media (min-width: 340px) {
    h1 {
        letter-spacing: 1px;
    }
}

/* profile section starts*/
#profile-sec {
    position: relative;
}
.main-content-box {
    position: relative;
    margin-top: 50px;
    z-index: 999;
}

.profile-photo {
    width: 140px;
    background: var(--secondary);
    margin-top: -50px;
    border-radius: 50%;
}
.logo {
    border-radius: 1rem;
    width: auto;
    height: 140px;
    margin-left: 9px;
}
p.subtitle {
    font-family: var(--fontFamilySecondary);
    font-style: normal;
    text-align: left;
    line-height: 150%;
    letter-spacing: 0.05em;
    position: relative;
    font-weight: normal;
    font-size: 15px;
}

.profile-divider {
    background: var(--secondary);
    height: 12px;
    width: 100%;
}
/* #profile-sec h2 {
    font-size: 20px;
    color: var(--primary) !important;
    font-weight: bold;
}

#profile-sec h2 span {
    color: var(--white) !important;
    font-size: 30px;
    font-weight: 700;
    text-transform: uppercase;
    text-shadow: 0 0 2px #353688;
} */
#profile-sec .contact-details-sec h3 {
    color: var(--title) !important;
    font-weight: 600;
    line-height: 150%;
    padding-bottom: 0px;
    margin-bottom: 0;
}
#profile-sec .background-profile {
    position: relative;
    margin-top: -150px;

}

@media (max-width: 340px) {
    #profile-sec .background-profile {
        position: relative;
        margin-top: -150px;
    }

    .profile-photo {
        width: 130px;        
    }

    .logo {
        height: 120px;
    }
}
#profile-sec .container {
    position: relative;
    z-index: 999;
}

#profile-sec .contact-details-sec {
    position: relative;
}

#icon-bg {
    border-radius: 20px;
    background: var(--primary);
    width: 28px;
    height: 138px;
    position: absolute;
    top: -15px;
    left: 15px;
    z-index: -1;
}
#profile-sec .contact-details-sec .contact-details-with-icon {
    color: var(--dark);
    display: flex;
    padding-bottom: 15px;
    margin-left: 5px;
    position: relative;
    align-items: center;
}
/* #profile-sec .contact-details-sec .contact-details-with-icon:last-child {
    align-items: start;
} */
#profile-sec .contact-details-sec .contact-details-with-icon::after {
    content: '';
    display: block;
    width: 90%;
    height: 10px;
    background-image: url('../images/profile-line.svg');
    background-repeat: no-repeat;
    background-size: contain;
    background-position: center;
    margin-top: 10px;
    position: absolute;
    top: 75%;
    left: 0;
}

#profile-sec .contact-details-sec .contact-details-with-icon:last-child:after {
    content: '';
    display: none;
}

#profile-sec .contact-details-sec .contact-details-with-icon .icon {
    display: flex;
    align-items: center;
    float: left;
    margin-right: 5px;
    border-radius: 50px;
}
#profile-sec .contact-details-sec .contact-details-with-icon .icon img {
    margin: auto;
    display: block;
    width: 16px
}

#profile-sec .contact-details-sec .contact-details-with-icon .icon a {
    margin: auto;
    display: block;
    margin-right: 10px;
    margin: auto;
    background: var(--secondary);
    width: 32px;
    height: 32px;
    border-radius: 5px;
    padding: 5px;
    display: flex;
}
#profile-sec .contact-details-sec .contact-details-with-icon .content {
    margin-left: 10px;
    font-family: var(--fontFamilyPrimary);
}

#profile-sec .contact-details-sec hr:not([size]) {
    height: 1px !important;
    margin: 5px 5px 15px 5px !important;
    color: var(--light);
}

#profile-sec .contact-details-sec .contact-details-with-icon .content a {
    color: var(--dark);
    text-decoration: none;
    word-break: break-word;
    font-weight: 400;
    margin-bottom: 0;
    line-height: 160%;
}

@media (min-width: 568px) {
    #profile-sec .contact-details-sec .contact-details-with-icon .content a {
        font-size: 15px;
    }
}

.content.address-content {
    overflow: hidden;
}
/* profile section ends*/
/* connect now section start */
section#link-sec {
    padding: 15px;
    z-index: 999;
    -webkit-backdrop-filter: blur(50px);
    backdrop-filter: blur(50px);
    position: relative;
}

section#link-sec h3 {
    color: var(--title) !important;
    font-weight: 600;    
    line-height: 150%;
    padding-bottom: 0px;
    margin-bottom: 0;
}

section#link-sec #other-links {
    position: relative;
    padding: 20px 0 10px;
    right: 0px;
    width: 100%;
} 
 
section#link-sec #other-links ul li {
    display: block;
    padding: 8px 10px 8px 36px;
    margin: 5px;
    border: 1px solid var(--primary);
    border-radius: 5px;
    color: var(--white);
    list-style: none;
    width: 100%;
    margin: 10px 0;
}


@media (max-width: 358px) {
    section#link-sec #other-links ul li {
        width: 100%;
    }
}

section#link-sec #other-links ul li a img {
    display: block;
    display: inline-block;
    width: auto;
    height: 21px;
    font-size: 15px;
    border-radius: 50%;
    box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.25);
}
section#link-sec #other-links ul li:last-child {
    width: 100%;
}
section#link-sec #other-links ul li a {
    text-decoration: none;
    color: var(--dark);
    font-weight: 500;
}
ol, ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
/* connect now section end */
/*social-link section starts*/
#social-link {
    padding: 12px 0;
    background: var(--light);
}

.social-link-sec {
    display: flex;
    align-items: center;
    position: relative;
    z-index: 999;

}

.social-link-sec div {
    margin-top: 10px;
    width: 70px;
    /* height: 70px; */
    margin: 15px auto;
    display: block;
    border-radius: 50px;
    display: flex;
    align-items: center;
}
.social-link-sec a {
    color: #070707;
    margin: auto;
    display: block;
}

.social-link-sec img {
    width: 45px !important;
    position: relative;
    z-index: 10;
    border-radius: 50%;
    box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.25);
}
/*social-link section ends*/
/*by ezycrd.com starts */
.btn-sec {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: end;
}
a {
    text-decoration: none;
}
.btn-sec .transprent-btns {
    padding: 3px 20px;
    font-size: 12px;
    font-weight: 500;
    background: transparent;
    border: 0;
    color: var(--dark) !important;
    outline: 0;
    transition: all ease-in-out;
}
/* by ezycrd.com ends */
/*CN footer Starts*/
.navbar-box-sec {
    background-color: var(--primary);
    width: 100%;
    position: fixed;
    bottom: 0;
    z-index: 9999;
    margin-top: 10px;
}

.navbar-box-sec #business-card {
    padding: 0;
    position: relative;
    margin-bottom: 0px;
}

@media (min-width: 600px) {
    .navbar-box-sec #business-card {
        max-width: 600px !important;
        overflow: hidden;
    }
}


.navbar-box-sec .main-card-sec {
    position: relative;
    background: var(--primary) !important;
    padding: 0;
    margin-top: 0px;
    overflow: hidden;
}
 
@media (min-width: 331px) and (max-width: 400px) {
    .navbar-box-sec .main-card-sec .nav {
        margin: 0px 10px;
    }
}

.navbar-box-sec .main-card-sec .nav {
    display: flex;
    align-items: end;
    margin: 0px auto !important;
    display: flex;
    align-items: end;
    max-width: 400px;
    justify-content: center;
}

@media (min-width: 600px) {
    .navbar-box-sec .nav {
        flex-wrap: nowrap !important;
        overflow-x: hidden;
        overflow-y: hidden;
    }
}

.navbar-box-sec .main-card-sec .nav li a {
    color: var(--dark) !important;
    font-size: 13px;
    width: -moz-max-content;
    width: fit-content;
    font-weight: 400;
    padding: 0.5rem 15px;
    margin: 10px 6px;
    background: #fff;
}

.navbar-box-sec .main-card-sec .nav li a img {
    margin: auto;
    height: auto;
    width: 22px;
    -o-object-fit: contain;
    object-fit: contain;
}
  /*CN footer ends*/
  /* share section starts*/
  .share {
    max-width: 45px;
    width: 100%;
    overflow: hidden;
    position: fixed;
    bottom: 15%;
    right: 4%;
    background: #f9f9f9;
    border-radius: 20px;
    box-shadow: 0px 0px 16px 7px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    height: 47px;
    z-index: 999;
}
.share .share__header {
    padding: 10px 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.share .share__content {
    padding: 0px 5px;
}

.share .share__content .item {
    opacity: 1;
    display: flex;
    align-items: center;
    margin: 15px 0;
    transform: translateX(-150%);
}

.share .share__content .item.reveal {
    transition-delay: 0.5s;
    transition: transform 0.3s ease;
    transform: translateX(0);
}
  /* share section end*/
/* About us section Start */

#about-sec {
    padding: 20px 0;
    background: var(--primary);
}

#about-sec .title-box h3 {
    color: var(--secondary) !important;
    font-weight: 600;
    line-height: 150%;
    padding-bottom: 0px;
    margin-bottom: 0;
}

#about-sec p {
    color: var(--white) !important;
    font-size: 15px;
    text-align: center;
    font-weight: 300;
}
/*About us ends here*/
/* products and services section start */

#service-sec {
    padding: 20px 0;
    background-color: var(--white);
}

#service-sec .title-box h3 {
    color: var(--title) !important;
    font-weight: 600;
    line-height: 150%;
    padding-bottom: 0px;
    margin-bottom: 0;
}

#service-sec ul.service-icon li {
    margin: 15px 0px;
    text-align: left;
    font-size: 14px;
    line-height: 20px;
    display: block;
    padding-left: 20px;
    border-bottom: 1px solid var(--headline);
    color: var(--dark);
}

#service-sec ul.service-icon li h6 {
    font-size: 16px;
    line-height: 20px;
    font-weight: normal;
}

#service-sec ul.service-icon li h6 img {
    width: 50px;
    border: 2px solid var(--primary);
    padding: 5px;
    border-radius: 5px;
}

#service-sec ul.service-icon li:last-child {
    border-bottom: 0px solid var(--headline);
}
#service-sec-2 {
    padding: 20px 0;
}

.bb-line {
    border-bottom: 1.5px solid var(--primary);
    margin: 15px 0 0;
}

.b-top-bottom {
    border-top: 1.5px solid var(--primary);
    border-bottom: 1.5px solid var(--primary);
    margin: 0 0;
}

#service-sec ul.org-icon li::before {
    content: url('../images/services-icon.svg');
    font-size: 16px;
    position: absolute;
    text-align: center;
    border-radius: 15px;
    line-height: 30px;
    margin: auto;
    left: 12px;
    top:-3px;
}

#service-sec ul.org-icon li {
    margin: 15px;
    text-align: left;
    font-weight: 500;
    font-size: 15px;
    line-height: 25px;
    display: block;
    padding-left: 49px;
    color: var(--dark);
    border-width: 100%;
}

.org-icon li {
    padding-left: 20px;
    position: relative;
}

.org-icon li p {
    margin-bottom: 0;
    line-height: 30px;
    font-weight: 400;
}

#service-sec .image-overlap {
    width: 70px;
    height: 70px;
    margin-left: 15px;
    position: relative;
    z-index: 1;
    object-fit: cover;
}

#service-sec .text-box {
    background-color: var(--white);
    padding: 8px 15px;
    border-top-right-radius: 20px;
    border-bottom-right-radius: 20px;
    position: relative;
    z-index: 0;
    margin-left: -30px;
    padding-left: 40px;
    margin-right: 25px;
}

#service-sec .text-box h5 {
    margin: 0;
    font-size: 14px !important;
    line-height: 1.4;
}

#service-sec .text-box p {
    margin: 0;
    font-size: 14px;
}

#service-sec .row.align-items-center {
    align-items: center;
    margin-bottom: 1rem;
}

@media (max-width: 768px) {
    #service-sec .col-6 {
        flex: 0 0 100%;
        max-width: 100%;
    }

    #service-sec .row.align-items-center {
        display: flex;
        justify-content: space-between;
    }

    #service-sec .col-6:nth-child(1) .image-overlap {
        order: 1;
        margin-left: 0;
    }

    #service-sec .col-6:nth-child(2) .image-overlap {
        order: 2;
        margin-right: 15px;
        margin-left: 0;
    }

    #service-sec .col-6:nth-child(2) .text-box {
        margin-left: 0;
        padding-left: 0;
        padding-right: 40px;
        text-align: right;
    }
}
/* products and services section end */
