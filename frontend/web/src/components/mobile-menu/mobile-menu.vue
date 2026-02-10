<template>
    <div class="mobile-menu" :class="{'open':open}">
<!--      <div class="mobile-search">-->
<!--        <div class="mobile-search-icon">-->
<!--          <img src="../../assets/images/mobile-search.svg" alt="search-icon">-->
<!--        </div>-->
<!--        <input-->
<!--          type="text"-->
<!--          @focus="focusSearch"-->
<!--          @blur="blurSearch"-->
<!--          v-model="searchInput"-->
<!--          @input="debounceInput"-->
<!--          @keypress.enter="selectSearch(searchInput)"-->
<!--          :placeholder="$t('HEADER_SEARCH_PLACEHOLDER')"-->
<!--        >-->
<!--        <drop-down-->
<!--          :dataType="'searchPreview'"-->
<!--          :open="focusSearchFlag"-->
<!--          :options="tempPreview"-->
<!--          :filter="''"-->
<!--          @optionSelected="selectSearch($event)"/>-->
<!--      </div>-->
      <div class="mobile-links-list" :class="{'focus-search':focusSearchFlag}">
        <ul>
          <li @click="routeGo()"> <nuxt-link  :to="localePath('catalog')">{{$t('HEADER_LINK_CATALOG')}}</nuxt-link></li>
          <li @click="routeGo()"><nuxt-link v-if="$i18n.locale === 'ru'" :to="this.localePath({ name: 'all-products-letter', params: { letter: 'all' } })"> {{$t('HEADER_LINK_ALL_PRODUCTS')}}</nuxt-link></li>
          <li @click="routeGo()"> <nuxt-link  :to="localePath('news')">{{$t('HEADER_LINK_NEWS')}}</nuxt-link></li>
          <li @click="routeGo()"> <nuxt-link  :to="localePath({ name: 'company-page', params: { page: 'about-us' }})">{{$t('HEADER_LINK_COMPANY')}}</nuxt-link></li>
          <li @click="routeGo()"> <nuxt-link  :to="localePath('contacts')">{{$t('HEADER_LINK_CONTACTS')}}</nuxt-link></li>
        </ul>
      </div>
<!--      <language-dropdown/>-->
      <div class="mobile-autorization">
        <!--<client-only>-->
        <!--client-only>3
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
