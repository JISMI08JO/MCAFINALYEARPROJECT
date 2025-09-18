<style>
    @import url('https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,200..1000;1,200..1000&display=swap');
      @import url('https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css');

:root {
  --primary: <?= isset($main_color) ? set_value('main_color', $main_color) : ''; ?>;
--secondary: <?= isset($second_color) ? set_value('second_color', $second_color) : ''; ?>;
--light: <?= isset($third_color) ? set_value('third_color', $third_color) : ''; ?>;
    --dark: #000000;
    --bodybg: #999999;
    --headline:#112d7f;
    --primarybg:#d1d9f2;
    --white:#ffffff;
    --secondarybg: #59151a;
    --lightbg:#d8d8d8;
    --midline:#4062ca;
}
body {
    font-family: "Mulish", sans-serif !important;
    font-size: 15px;
    line-height: 160%;
    color: var(--dark);
    background:var(--primary) !important;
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
    margin-top: 7px;
    overflow: hidden;
}
h1 {
    font-family: "Mulish", sans-serif;
    font-size: 15px;
    font-style: normal;
    font-weight: 700;
    line-height: 25px; /* 166.667% */
    margin: 0px;
    text-align: left;
    z-index: 999;
    position: relative;
    margin-top: 10px;
    text-transform: uppercase;
    letter-spacing: 0px !important;
}
@media (max-width: 340px) {
    h1 {
      font-size: 18px;
    }
}
@media (min-width: 340px) {
    h1 {
      letter-spacing: 1px;
    }
}
/* Profile section Ends */
/* link section start */
#cn-h2 h2 {
  padding-top: 14px;
  font-size: 23px;
  font-weight: 800;
  position: relative;
}
section#link-sec {
    z-index: 999;
    -webkit-backdrop-filter: blur(50px);
    backdrop-filter: blur(50px);
    position: relative;
    background: var(--white);
}
section#link-sec h3 {
    font-family: "Mulish", sans-serif;
    color: var(--primary) !important;
    font-size: 18px;
    font-style: normal;
    font-weight: 600;
    line-height: 25px; /* 166.667% */
}
#other-links{
   padding: 15px !important;
}
section#link-sec #other-links {
    background: var(--white);
    right: 0px;
    width: 100%;
}
section#link-sec #other-links ul li { 
    display: block;
    padding: 8px 10px 8px 36px;
    border: 2px dotted #eb2227;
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
section#link-sec #other-links ul li a span {
    display: inline-block;
    color: var(--dark);
    font-weight: 500;
    font-size: 14px;
}
section#link-sec #other-links ul li:last-child {
    width: 100%;
}
section#link-sec #other-links ul li a {
    text-decoration: none;
    color: var(--dark);
    font-weight: 500;
}
/*link section ends */
/*Download Section*/
section#download-sec {
    padding: 15px;
    z-index: 999;
    -webkit-backdrop-filter: blur(50px);
    backdrop-filter: blur(50px);
    position: relative;
    background: var(--light);
}
section#download-sec h3 {
    font-family: "Mulish", sans-serif;
    color: var(--primary) !important;
    font-size: 18px;
    font-style: normal;
    font-weight: 600;
    line-height: 25px; /* 166.667% */
}
.btn {
    background-color:var(--primary);
    border: none;
    color:var(--white);
    padding: 12px 30px;
    cursor: pointer;
    font-size: 20px;
    width: 100%;
    border-radius: 10px;
}
.btn a{
    color: var(--white);
}
  /* Darker background on mouse-over */
.btn:hover {
    background-color: var(--secondary);
}
/*social-link section starts*/
#social-link {
    padding: 12px 0;
    background: var(--white);
}
.social-link-sec {
    display: flex;
    align-items: center;
    position: relative;
    z-index: 999;
}
.social-link-sec div {
    margin-top: 10px;
    width: 35px;
    height: 35px;
    margin: 15px auto;
    display: block;
    border-radius: 50px;
    display: flex;
    align-items: center;
}
.social-link-sec a{
    color: #070707;
    margin: auto;
    display: block;
}
.social-link-sec  img {
    width: 50px !important; 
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
    justify-content: center;
}
a{
    text-decoration: none;
}
.btn-sec .transprent-btns {
    font-size: 12px;
    font-weight: 500;
    background: transparent;
    border: 0;
    color: var(--dark)!important;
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
.navbar-box-sec #business-card .main-card-sec {
    overflow: hidden !important;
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
.navbar-box-sec .nav {
    flex-wrap: nowrap !important;
    overflow-x: scroll;
    overflow-y: hidden;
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
    background:#fff;
}
.navbar-box-sec .main-card-sec .nav li a img {
    margin: auto;
    height: auto;
    width: 22px;
    -o-object-fit: contain;
    object-fit: contain;
}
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
.share .share__header .plus {
    display: inline-block;
    padding: 0px;
    border-radius: 50%;
    width: 25px;
    height: 25px;
    text-align: center;
    cursor: pointer;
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
/* share section ends */
/*CN  footer ends*/
/*********About-1********************
************************************/
/* About us section Start */ 
#about-sec {
    padding: 20px 0;
    background: var(--white);
}
#about-sec h3 {
    font-family: "Mulish", sans-serif; 
    color: var(--primary)!important;
    font-size: 18px;
    font-style: normal;
    font-weight: 600;
    line-height: 25px; /* 166.667% */
}
#about-sec p {
    color: var(--dark);
    font-size: 15px;
    position: relative;
    z-index: 99;
    font-weight: 400;
    line-height: 160%;
}
#about-sec ul.org-icon li {
    margin: 15px 0;
    text-align: left;
    font-weight: 500;
    font-size: 15px;
    line-height: 25px;
    display: block;
    padding-left: 20px;
}
#about-sec ul.org-icon li::before {
    content: url(../images/icon.svg);
    font-size: 14px;
    position: absolute;
    text-align: center;
    border-radius: 50%;
    line-height: 30px;
    margin: auto;
    left: 12px;
    display: block;
}
@media (min-width: 400px) {
    #mission-vision-sec {
      padding: 30px 30px 30px 30px;
    }
}
#mission-vision-sec {
    background: var(--light);
    padding: 12px 0px;
}
img.missionico {
    width: 50px;
    margin: 0px auto;
    display: block;
}
#mission-vision-sec h3 {
    font-family: "Mulish", sans-serif;
    color: var(--primary) !important;
    font-size:18px;
    font-style: normal;
    font-weight: 600;
    line-height: 36px; /* 180% */
}
#mission-vision-sec p {
    font-size: 15px;
    color: var(--dark);
    font-weight: 400;
    line-height: 150%;
}
@media (min-width: 500px) {
    #mission-vision-sec p {
      margin: auto;
    }
}
.other-links ol,ul{
    list-style: none;
    padding: 0;
    margin: 0;
}
/*About us section Ends */
/*********Product&services-1**********
************************************/
/* products and services section begins */
#service-sec {
    /* padding: 20px 0; */
    background: var(--white);
}
#service-sec .title-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0px 20px;
    margin-bottom: 8px;
    }
#service-sec .title-box h3 {
    font-family: "Mulish", sans-serif;
    color: var(--primary) !important;
    font-weight: 600;
    font-size: 18px;
    line-height: 150%;
    padding-bottom: 0px;
    margin-bottom: 0;
}   
#service-sec ul.service-icon li {
    margin: 15px 0;
    text-align: left;
    font-weight: 500;
    font-size: 15px;
    line-height: 25px;
    color: #363636;
    display: block;
    padding-left: 40px;
    border-bottom: 1px dashed #eb2227;        
}
#service-sec ul.service-icon li:last-child {
    border-bottom: 0px dashed var(--secondary);
}
/*#service-sec ul.org-icon li::before {*/
/* content: "\f054"; */
/* color : #eb2227;*/
/* font-family: "Font Awesome 5 Free";*/
/* font-weight: 900; */
/* font-size: 14px;*/
/* padding-left: 20px;*/
/* padding-right: 20px;*/
/* }*/
  .orange-icon {
    color: #eb2227;
    font-size: 14px;
    vertical-align: middle;
    font-weight: bold;
  }
#service-sec h4 {
  font-weight: 800;
  font-size: 16px;
  line-height: 150%;
  color: var(--dark);
  margin-left: 6%;
}
#service-sec p {
    font-style: normal;
    font-weight: 400;
    font-size: 14px;
    line-height: 160%;
    color: var(--dark);
    margin-left: 6%;
}
/* products and services section ends */
/*********About-2********************
************************************/
#about-sec-1{ 
    margin-top: 10px;
    background:var(--primarybg);
}
#about-sec-1  h3 {
  font-family: "Mulish", sans-serif;
    color: var(--headline) !important;
    font-weight: 600;
    font-size: 18px;
    line-height: 150%;
    padding-bottom: 0px;
    margin-bottom: 0;
}
.b-line-3{
    background:var(--headline);
    height: 5px;  
}
.b-line-4{
    background:var(--midline);
    height:7px;
}
.listitem {
    margin: 10px;
}
.listitem-icon {
    float: left;
    position: relative;
    z-index: 1;
    margin-right:5px;
    font-size: 20px;
    color: var(--white);
} 
/***About us ends here***/
/*********Product&services2**********
************************************/
/***Products and services starts here***/
#service-sec-1 {
    padding: 20px 0;
    background:var(--primarybg);
}
#service-sec-1 .title-box h3 {
  font-family: "Mulish", sans-serif;
    color: var(--headline) !important;
    font-weight: 600;
    font-size: 18px;
    line-height: 150%;
    padding-bottom: 0px;
    margin-bottom: 0;
}
#service-sec-1 ul.service-icon li {
    margin: 15px 16px;
    text-align: left;
    font-weight: 500;
    font-size: 15px;
    line-height: 25px;
    display: block;
    padding-left:20px;
    border-bottom:1px solid var(--headline);
}
#service-sec-1 ul.service-icon li:last-child {
    border-bottom:0px solid var(--headline);
}  
#service-sec-1 ul.service-icon li::before {
    content: url(../images/services-icon-1.svg);  
    width: 28px;
    height: 28px;  
    text-align: center;
    padding: 0px 0px;
    left: 15px;
    display: block;
    position: absolute;
}
/***Products and services ends here***/
/*********About-3********************
************************************/
/***About us starts here***/
#about-sec-2{ 
    padding: 20px 0;
    background:var(--lightbg);
}
#about-sec-2 .title-box h3 {
  font-family: "Mulish", sans-serif;
    color: var(--dark) !important;
    font-weight: 700;
    font-size: 20px;
    line-height: 150%;
    padding-bottom: 0px;
    margin-bottom: 0;
}
.au-sec .icon {
    display: flex;
    align-items: center;
    margin-right: 5px;
}
.au-sec .icon a {
    margin: auto;
    display:inline-block;
    width: 355px;
    height: fit-content;
    border-radius: 30px;
    display: block;
    background:var(--secondarybg);
}
.au-sec .icon a img {
    width: 50px;
    height: 50px;
    margin: auto;
    margin-top: 5px;
    display: block;
}
.au-sec .icon a h2 {
    color:var(--white) !important;
}
.au-sec .icon a p {
    color:var(--white) !important;
}
/***About us ends here***/
/*********Product&services-3**********
************************************/
/***Services starts here***/
#service-sec-2{ 
    padding: 20px 0;
    background:var(--lightbg);
}
#service-sec-2 .title-box h3 {
  font-family: "Mulish", sans-serif;
    color: black !important;
    font-weight: 700;
    font-size: 20px;
    line-height: 150%;
    padding-bottom: 0px;
    margin-bottom: 0;
}
.ps-part{
    background:var(--secondarybg);
    padding: 20px;
}
.ps-part h6 {
    text-align: center;
    color: var(--white);
}
/***Services ends here***/

/* KVAKA CD CSS STARTS HERE*/
#profile-sec {
  position: relative;
  background: #ffffff;
}
.main-content-box {
  position: relative;
  margin-top: 50px;
}
.profile-photo {
  max-width: 118px;
  background: #eb2227;
}
p.subtitle {
  font-style: normal;
  text-align: left;
  line-height: 150%;
  letter-spacing: 0.05em;
  position: relative;
  font-weight: 400;
  font-size: 14px;
  color:#eb2227;
}
.profile-divider {
  background: var(--primary);
  height: 8px;
  width: 100%;
}
#profile-sec .contact-details-sec .container {
  position: relative;
  z-index: 999;
}
#icon-bg {
  border-radius: 20px;
  /* background: var(--primary); */
  width: 28px;
  height: 138px;
  position: absolute;
  top: -15px;
  left: 15px;
  z-index: -1;
}
#profile-sec .contact-details-sec .contact-details-with-icon {
  color: var(--dark);
  display: block;
  margin-bottom: 10px;
  margin-left: 5px;
  padding-right: 15px;
  overflow: hidden;
  position: relative;
}
#profile-sec .contact-details-sec .contact-details-with-icon .icon {
  display: flex;
  align-items: center;
  float: left;
  margin-right: -37px;
  border-radius: 50px;
}
#profile-sec .contact-details-sec .contact-details-with-icon .icon img {
  margin: auto;
  display: block;
}
#profile-sec .contact-details-sec .contact-details-with-icon .icon a {
  margin: auto;
  margin-right: 10px;
  display: block;
}
#profile-sec .contact-details-sec .contact-details-with-icon .content {
  margin-left: 40px;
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
@media (max-width: 360px) {
  #profile-sec img.c-logo {
      width: 141px;
      height: 70px;
  }
}
.content.address-content {
  overflow: hidden;
}
.top-sec{
  align-items: flex-start;
  border-bottom: 8px solid #036937;
  line-height: 19px;
}
.name{
  font-size: 19px;
  font-weight: 800;
}
/* KVAKA CD CSS ENDS HERE */
.txt-title{
  border-bottom:8px solid var(--primary) ;
 /*border-top: 4px solid #eb2227;*/
}

/* 4 boxes css starts here */
/*.counter-sec{*/
/*  background: url(../images/green-tiles.png) center center no-repeat;*/
/*  width: 100%;*/
/*}*/
#about-us .box {
    margin: 15px auto;
    border-radius: 10px;
}
#about-us .box .counters {
    padding: 8px;
    height: 119%;
    width: 100%;
    /* background: var(--primary) center center no-repeat; */
    border-radius: 15%;
    background-size: cover;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
#about-us img.count-icon {
    width: 45px;
    margin: 15px auto 5px auto;
    color: #000;
    display: block;
    height: 45px;
    -o-object-fit: contain;
    object-fit: contain;
}
#about-us .box .counters p{
  text-align: center;
  line-height: 16px;
}
#about-us .box .counters .mini-text {
    color: #6d887a;
    text-align: center;
    font-size: 15px;
    line-height: 16px;
}
#about-boxes p {
  position: relative;
  padding: 10px;
  margin-bottom: 10px;
  margin-top: -4px;
  border-radius: 10px;
  color: #000000;
  text-align: center;
}
/*.box .col-6 {*/
/*  padding: 0 15px;*/
/*}*/

/*.box .col-6:not(:last-child) {*/
/*  border-right: 1px solid #000;*/
/*}*/

/* 4 boxes css ends here */

/* ongoing project css */
#About-us {
    background: var(--white);
}

#About-us p {
    font-size: 15px;
}
.text-box p{
  background: var(--primary);
  color: var(--white) !important;
}
#About-us .box {
    margin: 15px auto;
    border-radius: 10px
}

/* #About-us .box .counters {
    padding: 8px;
    height: 100%;
    width: 100%;
    background: #0072ac;
    border-radius: 10px
} */

#About-us .box .counters p {
    color: #000000;
    text-align: center;
    font-size: 14px;
    line-height: 24px
}

/* #About-us .box .counters p span {
    color: #fff;
    font-size: 24px;
    font-weight: 700
} */
.card {
    overflow: hidden;
    border-radius: 15px;
    margin-bottom: 15px
}
.org-logo{
  display: flex;
  align-items: center;
  gap: 20px; 
}
.txt{
  margin: 0;
  padding: 0;
}
.text-container {
  display: flex;
  flex-direction: column;
}
.outer-container {
  display: flex;
  align-items: center;
  justify-content: center;
  /*position: relative;*/
  /*top: 23px;*/
  /*left: 17px;*/
}
/* 
.card .card-body {
    flex: 1 1 auto;
    justify-content: space-between;
    position: relative;
    background: #81cc26;
    width: 100%;
    font-weight: 600;
    padding: 10px 10px;
    color: #fff;
    margin-top: -30px;
    text-decoration: none;
    background: #81cc26;
    font-size: 17px;
    width: 100%;
    display: flex;
    align-items: center;
    font-family: "Mulish", sans-serif ;
} */

/* about section css */
#about-sec {
  background-size: cover;
}
#about-sec .about-image {
  max-width: 260px;
  margin: auto;
  display: block;
}
#about-sec img.pattern-left-main-card {
  position: relative;
  left: 15px;
  margin-top: -45px;
}
#about-sec h2 {
  padding-top: 14px;
  padding-bottom: 5px;
  font-size: 23px;
  font-weight: 800;
  position: relative;
}
#about-sec img.arrow-bottom-main-card {
  position: relative;
  float: right;
  margin-top: -5px;
}

/* ongoing slider css */
/* product/services css */
.gallery-carousel p {
  position: relative;
  padding: 10px;
  margin-bottom: 10px;
  margin-top: -4px;
  border-radius: 10px;
  color: #000000;
  text-align: center;
}
.ongoing-text p {
  padding: 0;
}
/* .sec-title{
  background-color: #798d79;
  width: 70%;
  border-top-right-radius: 20px;
  border-bottom-left-radius: 20px;
} */

.owl-theme .owl-nav {
  margin-top: 0px !important;
}

.owl-theme .owl-nav button i {
  background: transparent;
  color: #e71d35;
  width: 40px;
  height: 40px;
  line-height: 30px;
  padding-top: 5px;
  border-radius: 50px;
}

.owl-theme .owl-nav [class*=owl-]:hover {
  background: transparent !important;
  color: #4f624e !important;
  text-decoration: none;
}
.order-sec .bg-box {
  align-items: center;
  display: flex;
  margin: 10px 0;
}
section#gallery-sec a {
  text-decoration: none;
}

section#gallery-sec a p {
  background: rgba(255, 255, 255, 0.8);
  padding: 5px 10px;
  width: -moz-fit-content;
  width: fit-content;
  position: absolute;
  top: 0;
  z-index: 999;
  bottom: 0;
  top: auto;
  border-radius: 0 5px 0 0px;
  font-weight: 800;
}
#gallery-sec .content-box {
  position: relative;
  overflow: hidden;
  background: #fff;
  border-radius: 10px;
}
.
.services-list{
  font-weight: 700;
}
.boxes {
  display: flex;
  justify-content: space-between;
  border-radius: 30px;
  padding: 10px;
  /*width: 352px; */
  box-sizing: border-box;
}

.text-box {
  width: 50%;
  padding: 10px;
  box-sizing: border-box;
}
.divider {
  border-left: 2px solid #eb2227;
  height: auto;
}
.icon-link {
  display: inline-flex;  
  align-items: center; 
  text-decoration: none;
}

.direction-icon {
  width: 20px; 
  height: 20px;
}
.more-details{
   border: 2px solid var(--white); 
  width: fit-content;
  position: absolute;
  bottom: 30px;
  right:5px;
}
.more-details a {
  color: #fff;
  text-shadow: 1px 1px 2px #000;
  padding: 2px;
}
/* ongoing css ends here */

/* youtube ripple css start here */
#about-sec .btn-flex {
  display: flex;
  margin: auto;
  position: absolute;
  bottom: 0px;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
}
#about-sec .ripple-block {
  position: relative;
  margin: auto;
  width: 5rem;
  height: 5rem;
}
#about-sec .fa-play-circle {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-size: 2.5em;
  color: #e71d35;
  z-index: 999;
  transition: color 1500ms ease;
}
#about-sec .ripple {
  position: absolute;
  width: 8em;
  height: 8em;
  background: #E6E6E6;
  border-radius: 50%;
  animation: ripple 5s ease-in-out infinite;
  transition: background 1500ms ease;
  width: 5rem;
  height: 5rem;
}
#about-sec .ripple-block .ripple-1 {
  animation-delay: 0s;
}
#about-sec .ripple-block .ripple-2 {
  animation-delay: 1.6666666667s;
}
#about-sec .ripple-block .ripple-3 {
  animation-delay: 3.3333333333s;
}
@media (prefers-reduced-motion) {
  #about-sec .fa-play-circle {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 5em;
    color: #000000;
  }
  #about-sec .ripple-block .ripple {
    animation: none;
    display: none;
  }
}
@keyframes ripple {
  0% {
    transform: scale(0.2);
    opacity: 0;
  }
  50% {
    opacity: 0.9;
  }
  100% {
    transform: scale(8em);
    opacity: 0;
  }
}
/* youtube ripple css ends here */

/* GALLERY SECTION STARTS HERE */

#gallery-sec {
  background: #ffffff;
}

#gallery-sec .gallery-images {
  border-radius: 5px;
  box-shadow: -1px 2px 16px 0 rgba(255, 255, 255, .031372549)
}

#gallery-sec .content-box {
  position: relative;
  overflow: hidden
}

#gallery-sec .box {
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, .3882352941);
  position: absolute;
  top: 0
}

#gallery-sec .fa-magnifying-glass-plus {
  color: rgba(255, 255, 255, .8196078431);
  font-size: 30px;
  position: absolute;
  left: 0;
  right: 0;
  text-align: center;
  z-index: 999;
  top: 40%;
  margin: auto
}
i.fa-solid.fa-magnifying-glass-plus {
  color: #fff;
  text-align: center;
  margin: auto;
  display: block;
  position: absolute;
  left: 0;
  right: 0;
  opacity: .9;
  font-size: 51px
}
#gallery-sec .content-box {
  position: relative;
  overflow: hidden
}
.title-icon::before {
  content: "";
  background: url(../images/logo-white.png);
  height: 50px;
  width: 50px;
  position: absolute;
  left: 0;
  right: 0;
  top: 12px;
  margin: auto;
  display: block;
  opacity: .9;
  z-index: 99;
  background-size: contain
}

.title-icon-left::before {
  content: "";
  margin-right: auto;
  display: block;
  left: 30px;
  right: 0;
  top: 26px !important;
  margin-right: auto;
  background: url(../images/logo-white.png);
  height: 50px;
  width: 50px;
  position: absolute;
  top: 12px;
  display: block;
  opacity: .9;
  z-index: 99;
  background-size: contain
}
img.img-fluid.main-gallery-image {
  width: 100%;
  height: 190px;
  -o-object-fit: cover;
  object-fit: cover
}
.plus-sign {
  font-size: 2.5em; /* Adjust as needed */
  font-weight: bold; /* Optional: Make it bolder */
}

.area-about {
  font-size: 1.5em; /* Adjust as needed */
  font-weight: bold; /* Optional: Make it bolder */
}
/* GALLERY CSS ENDS HERE */

</style>