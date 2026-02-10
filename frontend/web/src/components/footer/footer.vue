<template>
    <footer :class="{'registration-page':registrationPage, 'mainfooter':mainPage}">
      <div class="footer__wrapper">
        <div class="footer__bottom2">
          <div class="logo">
            <img v-show="lang==='ru'" src="../../assets/images/logo_ru_footer.svg" alt="logo">
            <img  v-show="lang==='en' || lang==='cn' || lang==='tr'" src="../../assets/images/logo_en_footer.svg" alt="logo">
            <div class="social-links mobile">
            <!--a href="https://www.facebook.com/ETC.UTS.group" target="_blank">
              <img src="../../assets/images/i/FB-icon-footer1.svg" alt="facebook" >
            </a-->
            <a href="https://www.linkedin.com/company/uts-group" target="_blank">
              <img src="../../assets/images/i/IN-icon-footer3.svg" alt="in">
            </a>
            <a href="https://www.youtube.com/channel/UCS9oyiwPEvdPWLTG9us8DHQ" target="_blank">
              <img src="../../assets/images/i/YOU-icon-footer2.svg" alt="youtube">
            </a>
          </div>
          </div>
          <div class="logo-text"><p>
            {{$t('FOOTER_TEXT_COMPANY')}}
            </p></div>
           <div class="conts">
                        <h3 v-html="this.$t('FOOTER_CONTACTS_H3')"></h3>
              <ul class="cul">
                <li v-html="this.$t('FOOTER_CONTACTS_LI1')"></li>
                <li v-html="this.$t('FOOTER_CONTACTS_LI2')"></li>
                <li>
                  <a @click="telephone()" class="tel" :href="`tel:${phone}`">{{phone}}</a>
                </li>
              </ul>   
              <p><a class="lnkcont" target="_blank" href="https://yandex.ru/maps/-/CCUqyMEIsA"><img src="../../assets/images/i/pin.png" alt="geo">&nbsp;  {{$t('FTLNK')}}</a></p>
              <p><a class="lnkcont2" href="/contacts">{{$t('FTLNK2')}} &nbsp; <img src="../../assets/images/i/strs.svg"></a></p> 
          </div>

        </div>

        <div class="footer__menu">
          <div class="footer__column">
            <h3>{{$t('FOOTER_LINK_COMPANY')}}</h3>
            <ul>
               <li v-for="(link, index) in menuft_1" :key="index">
                <nuxt-link  :to="localePath({name: link.name, params:{page:link.id}})" >{{link.title}}</nuxt-link>
              </li>
             </ul>
          </div>
          
          <div class="footer__column">
            <h3>{{ $t('FOOTER_LINK_PARTNERS') }}</h3>
            <ul>
               <li v-for="(link, index) in menuft_2" :key="index">
                <nuxt-link  :to="localePath({name:'company-page',params:{page:link.id}})" >{{link.title}}</nuxt-link>
              </li>
             </ul>
          </div>

          <div class="footer__column">
            <h3>{{ $t('FOOTER_LINK_SOB') }}</h3>
            <ul>
               <li v-for="(link, index) in menuft_3" :key="index">
                <nuxt-link  :to="localePath({name: link.name, params:{page:link.id}})" >{{link.title}}</nuxt-link>
              </li>
             </ul>
          </div>
          
          <div class="footer__column">
            <h3>{{$t('FOOTER_LINK_CAREERS')}}</h3>
            <ul>
               <li v-for="(link, index) in menuft_4" :key="index">
                <nuxt-link  :to="localePath({name:'company-page',params:{page:link.id}})" >{{link.title}}</nuxt-link>
              </li>
             </ul>
          </div>
        </div>

         <div class="footer__bottom">
           <div>
           <a href="#" @click.prevent="openModal('support')" class="footer__support-link">
            <img src="../../assets/images/suppor-icon.svg" alt="suppor-icon">
            {{$t('FOOTER_LINK_SUPPORT')}}
          </a>
          </div>
          <div>
          <nuxt-link class="footer__privacy-policy" :to="this.$t('FOOTER_LINK_PPOLICE')">{{$t('FOOTER_TITLE_PPOLICE')}}</nuxt-link>
          <nuxt-link class="footer__privacy-policy" :to="this.$t('FOOTER_LINK_POPD')">{{$t('FOOTER_TITLE_POPD')}}</nuxt-link>
          </div>
          <div>&copy;{{getYear()}} {{ $t('FOOTER_RIGHTS') }}</div>
        </div>

        <div class="footer_pdd_text">
            <p>{{$t('FOOTER_LINK_PPOLICETEXT')}}</p>
        </div>
      </div>
    </footer>
</template>


<script src="./footer.js"></script>
<style lang="scss" src="./footer.scss"></style>
