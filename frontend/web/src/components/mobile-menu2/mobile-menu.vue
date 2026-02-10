<template>
    <div class="mobile-menu" :class="{'open':open}">
      <!--div class="mobile-links-list" :class="{'focus-search':focusSearchFlag}"> </div-->
       
     
       <allmenu />

        <client-only>
        <div  v-if="$i18n.locale === 'ru'"  :class="{'registration-page':registrationPage}" class="login-mobile mobile mbls0">
          <!--<div class="login-button">-->
          <!--<img src="../../assets/images/profile-mobile.svg" alt="profile-mobile">-->
          <!--</div>-->
          <!--<client-only>5-->
          <!--nuxt-link v-if="!loginFlag" :to="localePath('registration')">
            <div class="sign">
              {{ $t('HEADER_BUTTON_SIGN') }}
            </div>
          </nuxt-link>
          <nuxt-link v-if="loginFlag" :to="this.localePath('account')">
            <div class="login-button">
              <img alt="profile-mobile" src="../../assets/images/user.svg">
            </div>
          </nuxt-link-->
          <!--</client-only>-->
        </div>
      </client-only>
      <div class="mobile-autorization"  v-if="$i18n.locale === 'ru'">
        <!--<client-only>-->
        <!--client-only>4
          <div class="mobile-logout" v-if="loginFlag" @click="logOut()">
            <div class="logout-icon">
              <img src="../../assets/images/logout.svg" alt="logout.svg">
            </div>
            <div class="logout-title">
              {{$t('ACCOUNT_PAGE_LOGOUT')}}
            </div>
          </div>
        </client-only-->
        <!--</client-only>-->
      </div>
    </div>
</template>

<script scoped src="./mobile-menu.js"></script>

<style src="./mobile-menu.scss" lang="scss" scoped></style>
