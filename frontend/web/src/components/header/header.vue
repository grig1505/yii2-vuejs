<template>
  <header :class="{'registration-page':registrationPage}">
    <div class="flex-container-fluid">
    <div :class="{'registration-page':registrationPage}" class="main-container">
      <div class="logo">
        <nuxt-link :to="localePath('index')">
          <img v-show="lang==='ru'" src="../../assets/images/logo_ru.svg" alt="logotype" />
          <img
            v-show="lang==='en' || lang==='cn' || lang==='tr'"
            src="../../assets/images/logo_en.svg"
            alt="logotype"
          />
        </nuxt-link>
      </div>

    <div class="bg-fon">
      <search-bar
        :class="{'registration-page':registrationPage}"
        :isSearchBarVisible.sync="isSearchBarVisible"
      />
      <a  v-if="$i18n.locale === 'ru'" href="#" @click.prevent="isSearchBarVisible = !isSearchBarVisible" class="mobile-toggle-searchbar hides">
        <span class="search__text">{{$t('HEADER_SEARCH_PLACEHOLDER')}}</span>
        <!--img src="../../assets/images/i/lupa.svg" alt="search-icon" class="mobile-double-icon"/-->
        <div class="mobile-double-icon"></div>
      </a>
      <div class="mobile-language-dropdown">
        <language-dropdown />
      </div>
      <!--  Mobile section-->
      <div  v-if="$i18n.locale === 'ru'" class="basket-block mobile">
        <nuxt-link class="basket-link" to="/basket">
          <!--img :src="require('@/assets/images/i/corz.svg')"-->
          <div class="corz"></div>
        </nuxt-link>
        <div v-if="this.$store.state.basket.basket.length" class="basket-count">
          <p>{{ this.$store.state.basket.basket.length }}</p>
        </div>
      </div>


      <client-only>
        <div  v-if="$i18n.locale === 'ru'" :class="{'registration-page':registrationPage}" class="login-mobile mobile mbls1">
          <!--<div class="login-button">-->
          <!--<img src="../../assets/images/profile-mobile.svg" alt="profile-mobile">-->
          <!--</div>-->
          <!--<client-only>-->
      <!-- 1    <nuxt-link v-if="!loginFlag" :to="localePath('registration')">
            <div class="sign">
              <div class="zamok"><span>{{ $t('HEADER_BUTTON_SIGN') }}</span></div>
            </div>
          </nuxt-link>
          <nuxt-link v-if="loginFlag" :to="this.localePath('account')">
            <div class="login-button">
              <img alt="profile-mobile" src="../../assets/images/user.svg">
            </div>
          </nuxt-link> -->
          <!--</client-only>-->
        </div>
      </client-only>
      <mobile-menu :open="toogleMenuFlag" @routeGo="toogleMenuFlag=false" />
      <!--  Mobile section-->
      <div :class="{'close':toogleMenuFlag,'registration-page':registrationPage}"
        class="toogle-menu mobile"
        @click="toogleMenu()">
        <span class="item-icon"></span>
        <span class="item-icon"></span>
        <span class="item-icon"></span>
      </div>

      </div>
    </div>

    <div :class="[{'registration-page':registrationPage}, ($i18n.locale === 'ru')?'otstup':'']" class="dop-container desktop">
      <div  v-if="$i18n.locale === 'ru'" class="basket-block">
        <nuxt-link class="basket-link" to="/basket">
          <!--img :src="require('@/assets/images/i/corz.svg')"-->
                  <div class="corz"></div>
        </nuxt-link>
        <div v-if="this.$store.state.basket.basket.length" class="basket-count">
          <p>{{ this.$store.state.basket.basket.length }}</p>
        </div>
      </div>
      <language-dropdown class="desktop" />
<!--  2     <div  v-if="$i18n.locale === 'ru'" class="login">
        <client-only>
          <nuxt-link v-if="!loginFlag" :to="localePath('registration')">
            <div class="sign">
            <!img alt="login" class="zamok" src="../../assets/images/i/login.svg">
            <div class="zamok"><span>{{ $t('HEADER_BUTTON_SIGN') }}</span></div>
            </div>
          </nuxt-link>
          <nuxt-link v-if="loginFlag" :to="localePath('account')">
            <div class="login-button">
              <img alt="profile-mobile" src="../../assets/images/user.svg">
            </div>
          </nuxt-link>
        </client-only>
      </div> -->
    </div>
    <div
      class="back-in-registration-page"
      @click="$router.go(-1)"
      :class="{'registration-page':registrationPage}"
    >
      <img src="../../assets/images/close.svg" alt="close" />
    </div>
    </div>
    <!--div style="color: yellow; font-size: 20px;  position: relative;text-align: center;border-top: 1px solid aliceblue;padding: 4px 5px;background: rgba(0, 93, 163, 0.5);font-weight: bold;">Уважаемые партнеры, 27.04 у нашего оператора телефонной связи произошел сбой. Общий телефон ГК временно недоступен.</div-->
  </header>
</template>

<script scoped src="./header.js"></script>
<style lang="scss" scoped src="./header.scss"></style>
