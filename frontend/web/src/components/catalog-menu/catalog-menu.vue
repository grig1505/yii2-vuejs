<template>
  <div>
    <div class="catalog-menu"  :class="{'open':openMenuFlag || openMenuMobileFlag }">
    <!--div class="mobile-button2" @click="userchange()" :class="{'open':openMenuMobileFlag}" ><img class="close-img" src="../../assets/images/close-gray.svg" alt=""></div-->
    <div class="content-catalog-menu"><categories-list /></div>
    </div>
    <div class="mobile-button" @click="userchange()" :class="{'open':openMenuMobileFlag}">
      ОТКРЫТЬ
      КАТАЛОГ
      <img class="close-img" src="../../assets/images/close-gray.svg" alt="">
    </div>
  </div>
</template>

<script src="./catalog-menu.js"></script>
<style src="./catalog-menu.scss" lang="scss" scoped></style>
