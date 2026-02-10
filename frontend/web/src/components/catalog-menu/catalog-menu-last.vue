<template>
  <span>
    <div class="catalog-menu"  :class="{'open':openMenuFlag || openMenuMobileFlag }">
    <div class="mobile-button2" @click="userchange()" :class="{'open':openMenuMobileFlag}" >
      <img class="close-img" src="../../assets/images/close-gray.svg" alt="">
    </div>
    <!--div class="head-catalog-menu" :class="{'open':openMenuFlag}">
      <div class="title" @click="openMenuFlag = !openMenuFlag">
        <span>{{currentDepartament.title}}</span>
        <img src="../../assets/images/arrow-dropdown-white.svg" alt="">
      </div>
      <ul>
        <nuxt-link v-for="departamentItem in departaments"
                     v-if="departamentItem.id !== currentDepartament.id"
                     :key="departamentItem.id"
                     :to="localePath( { name: 'catalog-categoryName', params: { categoryName: $urlRusLat(departamentItem.url) + '-' + departamentItem.id }})">
          <li>{{departamentItem.title}}</li>
        </nuxt-link>
      </ul>
    </div-->
    <!--<div class="search-catalog-menu">
      <img src="../../assets/images/mobile-search.svg" alt="" @click="search(searchQuery)">
      <input type="text" :placeholder="$t('CATALOG_MENU_SEARCH_PRODUCTS')" v-model.trim="searchQuery" @keypress.enter="search(searchQuery)">
    </div> -->
    <div class="content-catalog-menu">
      <categories-list />
    </div>

  </div>
    <div class="mobile-button" @click="userchange()" :class="{'open':openMenuMobileFlag}" >
      КАТАЛОГ
      <!--div class="gamburger-menu">
        <span class="itm-icon"></span>
        <span class="itm-icon"></span> 
        <span class="itm-icon"></span>
      </div-->
      <!--span class="zgmenu-button">
        <span class="nm1 nm">К</span>
        <span class="nm nm2">А</span>
        <span class="nm3 nm">Т</span>
        <span class="nm4 nm">А</span>
        <span class="nm5 nm">Л</span>
        <span class="nm6 nm">О</span>
        <span class="nm7 nm">Г</span>
        </span-->
      <!--img class="open-img" src="../../assets/images/catalog-mobile-button.svg" alt=""-->
      <img class="close-img" src="../../assets/images/close-gray.svg" alt="">
    </div>
  </span>
</template>

<script src="./catalog-menu.js"></script>
<style src="./catalog-menu.scss" lang="scss" scoped></style>
