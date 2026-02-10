<template>
  <div class="search-bar">
    <div class="links-list">
      <ul>
         <a  v-if="$i18n.locale === 'ru'" href="#" @click.prevent="isSearchBarVisible = !isSearchBarVisible" class="mobile-toggle-searchbar"><li>
        <span class="search__text">{{$t('HEADER_SEARCH_PLACEHOLDER')}}</span>
        <!--img src="../../assets/images/search.svg" alt="search-icon" class="mobile-double-icon"/-->
        <div class="img-icon"></div>
        </li>
        </a>
        <nuxt-link :to="this.localePath({ name: 'company-page', params: { page: 'technical-center' }})"><li> {{$t('HEADER_LINK_USL_TEH')}}</li></nuxt-link>
        <nuxt-link v-if="visnocat()" :to="this.localePath('catalog')"> <li>{{$t('HEADER_LINK_CATALOG2')}}</li></nuxt-link>
        <a v-if="viscat()" href="#" @click="toogleMenu2()"> <li>{{$t('HEADER_LINK_CATALOG2')}}</li></a>
        <!--nuxt-link v-if="$i18n.locale === 'ru'" :to="this.localePath({ name: 'all-products-letter', params: { letter: 'all' } })"> <li>{{$t('HEADER_LINK_ALL_PRODUCTS')}}</li></nuxt-link-->
<!--        <nuxt-link v-if="$i18n.locale === 'ru'" :to="this.localePath({ name: 'all-spheres-letter', params: { letter: 'all' } })"> <li>{{$t('HEADER_LINK_ALL_SPHERES')}}</li></nuxt-link>-->
        <nuxt-link :to="this.localePath('news')"><li> {{$t('HEADER_LINK_NEWS')}}</li></nuxt-link>
        <nuxt-link :to="this.localePath({ name: 'company-page', params: { page: 'about-us' }})" ><li> {{$t('HEADER_LINK_COMPANY')}}</li></nuxt-link>
        <nuxt-link :to="this.localePath('contacts')"><li> {{$t('HEADER_LINK_CONTACTS')}}</li></nuxt-link>

      </ul>
    </div>
    <div  v-if="$i18n.locale === 'ru'"
      class="search"
      :class="{'focus-search':focusSearchFlag, 'visibility': isSearchBarVisible }"
      v-click-outside="closeSearchBar">
      <div class="search-icon">
        <img src="../../assets/images/search.svg" alt="search-icon">
      </div>
      <input
        ref="searchInput"
        type="text"
        @focus="focusSearch"
        @blur="blurSearch"
        @input="debounceInput"
        v-model="searchInput"
        @keypress.enter="selectSearch(searchInput)"
        :placeholder="`${$t('HEADER_SEARCH_PLACEHOLDER')}...`"
      >
      <div class="close-icon" @click.prevent="isSearchBarVisible = !isSearchBarVisible"><!--@click="closeSearchBar"-->
        <img src="../../assets/images/close.svg" alt="close-icon">
      </div>
      <drop-down
        :dataType="'searchPreview'"
        :open="focusSearchFlag"
        :options="tempPreview"
        :filter="''"
        @optionSelected="selectSearch($event)"/>
    </div>
  </div>
</template>

<script src="./search-bar.js" scoped></script>
<style src="./search-bar.scss" lang="scss" scoped></style>
